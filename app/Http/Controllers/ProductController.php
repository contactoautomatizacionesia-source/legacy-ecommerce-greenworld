<?php

namespace App\Http\Controllers;

use App\Models\Product;

use App\Http\Controllers\CartController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectException;

class ProductController extends Controller
{
    public $controller = null;
    public $cart = null;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->controller = new Controller($request);
        $this->cart = new CartController($request);

        $this->controller->index($request);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index(Request $request)
    {
        // Configuración inicial
        $name_product = "";
        $data = $this->controller->base;
        $product_id = $request->sku;
        $cacheTime = 3600; // 1 hora de caché (ajustable)

        // Determinar el tipo de consulta y obtener el product_id correcto
        if (!isset($_GET["despublic"])) {
            $url = explode("_", $request->sku);
            $product_id = "";
            foreach ($url as $key => $u) {
                if ($key > 0) {
                    if ($key == 1) $product_id .= "{$u}";
                    if ($key > 1) $product_id .= "_{$u}";
                }
            }

            //Obtener datos del producto con caché
            $cacheKey = "product_data_{$product_id}";
            $products = Cache::remember($cacheKey, $cacheTime, function () use ($data, $product_id) {
                $response = Http::get("{$data['api']}get_data_product_sku/{$product_id}");
                return json_decode($response);
            });
        } else {
            // Obtener datos del producto despublicado con caché
            $cacheKey = "product_despublic_{$product_id}";
            $products = Cache::remember($cacheKey, $cacheTime, function () use ($data, $product_id) {
                $response = Http::get("{$data['api']}get_data_product_despublic/{$product_id}");
                return json_decode($response);
            });
        }

        // Si no hay productos, mostrar error
        if (empty($products) || count($products) === 0) {
            $breadcrumbs = json_encode([
                ["name" => "home", "href" => "/"],
                ["name" => "shop_grid", "href" => "/comprar/*"],
                ["name" => "error", "href" => null]
            ]);

            $data["breadcrumbs"] = json_decode($breadcrumbs, true);
            $data["title"] = "Error";

            $error = [
                "title" => "El producto {$product_id} no se encuentra disponible en la tienda o se encuentra despublicado",
                "url" => "/comprar/*"
            ];

            $data["error"] = $error;

            return view('500', $data);
        }

        $data["dataProducts"] = $products;
        $product = $products[0];
        $data["dataProduct"] = $product;
        $name_product = $product->name;

        // Lógica de tipo de gestión de stock
        $type_management_stock = $data['options']['type_management_stock'];
        if (($product->type_management_stock !== null) && ($product->type_management_stock !== 1)) {
            $type_management_stock = $product->type_management_stock;
        }

        // Determinar si se puede vender según el tipo de gestión de stock
        $data["sell"] = $this->canSellProduct($type_management_stock, $product);

        // Procesamiento de variaciones
        list($variations, $variations_title) = $this->processProductVariations($product, $products);

        $data["variations_title"] = $variations_title;
        $data["variations"] = $variations;

        // Pronóstico de entrega si se conoce el país de envío
        if (count($products) > 1) {
            $df = [];
            foreach ($products as $item) {
                // ✅ CORRECCIÓN: Validar que variations_sku exista
                $sku_to_use = $item->variations_sku ?? $item->sku;
                $df_ = $this->cart->delivery_forecast($request, $data["locale"], $sku_to_use, "short");
                array_push($df, $df_);
            }
            $data["df"] = $df;
        } else {
            $data['delivery_forecast'] = $this->cart->delivery_forecast($request, $data["locale"], $product->sku, "large");
        }
        // Obtener productos tendencia con caché
        $getTopTrendingProducts = Http::get("{$data['api']}get_top_trending_products");
        $data["topTrendingProducts"] = json_decode($getTopTrendingProducts);

        $related_products = Http::get("{$data['api']}get_related_product_sku/{$product_id}");
        $data["related_products"] = json_decode($related_products);

        $related_blogs = Http::get("{$data['api']}get_related_blog_sku/{$product_id}");
        $data["blogs"] = json_decode($related_blogs);

        $item_pos = array_search($data["locale"], array_column($data["languages"], "code"));

        // Obtener información de marcas con caché
        $brand_id = $products[0]->brand_id;
        $cacheKey = "supplier_brand_{$brand_id}";
        $data["suppliersBrands"] = Cache::remember($cacheKey, $cacheTime, function () use ($data, $brand_id) {
            $response = Http::get("{$data['api']}get_supplier_brand/{$brand_id}");
            return json_decode($response, true);
        });

        // Obtener países con caché
        $cacheKey = "countries";
        $data["countries"] = Cache::remember($cacheKey, $cacheTime * 24, function () use ($data) {
            // Caché por 24 horas para datos como países que no cambian frecuentemente
            $response = Http::get("{$data['api']}get_countries");
            return json_decode($response, true);
        });

        // Procesar información de proveedor y marca
        if (count($data["suppliersBrands"]) > 0) {
            $item_coun = array_search(strtoupper($data["languages"][$item_pos]["code"]), array_column($data["countries"], "code"));
            $country_id = $data["countries"][$item_coun]["id"];
            $item_sb = array_search("{$country_id}", array_column($data["suppliersBrands"], "country"));
            $data["supplierBrand"] = $data["suppliersBrands"][$item_sb];
        } else {
            $data["supplierBrand"] = null;
        }

        // Procesar información de categorías
        $this->processCategoryInformation($data, $product, $request);

        // Crear migas de pan (breadcrumbs)
        $breadcrumbs = $this->generateBreadcrumbs($data, $name_product);
        $data["breadcrumbs"] = $breadcrumbs;
        $data["title"] = "";

        return view('details.index', $data);
    }

    /**
     * Procesa la información de categorías
     */
    private function processCategoryInformation(&$data, $product, $request)
    {
        if (empty($product->categories_id)) {
            return;
        }

        $category_id = json_decode($product->categories_id)[0];
        $cacheKey = "category_{$category_id}";

        $category = Cache::remember($cacheKey, 3600, function () use ($data, $category_id) {
            $response = Http::get("{$data['api']}get_categories/{$category_id}");
            return json_decode($response);
        });

        if (empty($category)) {
            return;
        }

        $category_name = $category[0]->name;
        $data["keywords"] = isset($category[0]->keywords) ? $category[0]->keywords : "";

        if ($request->category_id == "*") {
            return;
        }

        // Buscar la categoría en la estructura de categorías
        $this->findCategoryInStructure($data, $category_name);

        // Si se encontró una categoría padre, buscar sus detalles
        if (isset($data["category_parent_old_id"])) {
            $parentCacheKey = "parent_category_{$data["category_parent_old_id"]}";
            $get_categories = Cache::remember($parentCacheKey, 3600, function () use ($data) {
                $response = Http::get("{$data['api']}get_categories/{$data["category_parent_old_id"]}");
                return json_decode($response);
            });

            if (!empty($get_categories)) {
                $data["parent_category_name"] = $get_categories[0]->name;
                $data["keywords"] .= isset($get_categories[0]->keywords) ? $get_categories[0]->keywords : "";
            }
        }
    }

    /**
     * Busca una categoría en la estructura de categorías
     */
    private function findCategoryInStructure(&$data, $category_name)
    {
        // Buscar en el primer nivel
        $found_key = array_search($category_name, array_column($data["categories"], "name"));

        if ($found_key !== false) {
            $data["category_parent_old_id"] = $data["categories"][$found_key]["id"];
            $data["category_parent_id"] = $data["categories"][$found_key]["id"];
            $data["category_parent_name"] = $data["categories"][$found_key]["name"];
            return true;
        }

        // Buscar en el segundo nivel
        foreach ($data["categories"] as $row) {
            if (!isset($row["children"])) continue;

            $found_key = array_search($category_name, array_column($row["children"], "name"));

            if ($found_key !== false) {
                $data["category_parent_old_id"] = isset($row["parent_id"]) ? $row["parent_id"] : $row["id"];
                $data["category_parent_id"] = $row["id"];
                $data["category_parent_name"] = $row["name"];
                $data["category_id"] = $row["children"][$found_key]["id"];
                $data["category_name"] = $row["children"][$found_key]["name"];
                return true;
            }

            // Buscar en el tercer nivel
            foreach ($row["children"] as $subrow) {
                if (!isset($subrow["children"])) continue;

                $found_key = array_search($category_name, array_column($subrow["children"], "name"));

                if ($found_key !== false) {
                    $data["category_parent_old_id"] = isset($subrow["parent_id"]) ? $subrow["parent_id"] : $subrow["id"];
                    $data["category_parent_id"] = $subrow["id"];
                    $data["category_parent_name"] = $subrow["name"];
                    $data["category_id"] = $subrow["children"][$found_key]["id"];
                    $data["category_name"] = $subrow["children"][$found_key]["name"];
                    return true;
                }
            }
        }

        return false;
    }



    public function indexTT(Request $request)
    {
        $name_product = "";
        $data = $this->controller->base;

        if (!isset($_GET["despublic"])) {
            $url = explode("_", $request->sku);
            $product_id = "";
            foreach ($url as $key => $u) {
                if ($key > 0) {
                    if ($key == 1) $product_id .= "{$u}";
                    if ($key > 1) $product_id .= "_{$u}";
                }
            }

            $getDataProduct = Http::get("{$data['api']}get_data_product_sku/{$product_id}");
        }

        if (isset($_GET["despublic"])) {
            $product_id = $request->sku;
            $getDataProduct = Http::get("{$data['api']}get_data_product_despublic/{$product_id}");
        }

        $products = json_decode($getDataProduct);

        if (count($products) === 0) {
            $breadcrumbs = json_encode([
                ["name" => "home", "href" => "/"],
                ["name" => "shop_grid", "href" => "/comprar/*"],
                ["name" => "error", "href" => null]
            ]);

            $data["breadcrumbs"] = json_decode($breadcrumbs);
            $data["title"] = "Error";

            $error = [
                "title" => "El producto {$product_id} no se encuentra disponible en la tienda o se encuentra despublicado",
                "url" => "/comprar/*"
            ];

            $data["error"] = $error;

            return view('500', $data);
        }

        $data["dataProducts"] = $products;

        if (count($products) > 0) {
            $product = $products[0];
            $data["dataProduct"] = $products[0];

            $name_product = $product->name;

            $type_management_stock = $data['options']['type_management_stock'];
            if (($product->type_management_stock !== null) && ($product->type_management_stock !== 1)) {
                $type_management_stock = $product->type_management_stock;
            }

            switch ($type_management_stock) {
                case 2: //No usar gestión de stock
                    $data["sell"] = true;
                    break;
                case 3: //No vender si no hay stock (Propio o del proveedor)
                    $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                    $supplier_stock = is_null($product->supplier_stock) ? 0 : $product->supplier_stock;
                    if (($supplier_stock + $stock_local) > 0) $data["sell"] = true;
                    if (($supplier_stock + $stock_local) === 0) $data["sell"] = false;
                    break;
                case 4: //No vender si no hay stock (Propio)
                    $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                    if ($stock_local > 0) $data["sell"] = true;
                    if ($stock_local === 0) $data["sell"] = false;
                    break;
                case 5: //El pedido se puede atrasar
                    $data["sell"] = true;
                    break;
            }
        }

        $variations = [];
        $variations_title = "";

        if ($product->product_type === "variable") {
            foreach ($products as $item) {
                $precio = (!isset($item->sale_price) ? $item->regular_price : $item->sale_price);
                $variations_id = $item->variations_id;

                if (!is_null($item->variations_attr) && is_null($item->variations_variat)) {
                    $variations_attr = json_decode($item->variations_attr);
                    $variations_desc = "";
                    $variation = [];

                    foreach ($variations_attr as $row_attr) {
                        $value = "";
                        $variations_title = "";

                        $variations_desc = strval($item->variations_name);
                        $variations_title = strval($row_attr->name);

                        foreach ($row_attr->value as $val) {
                            foreach ($val as $key_ => $v) {
                                if ($key_ == 0) $value .= $v;
                                if ($key_ > 0) $value .= ", " . $v;
                            }
                        }

                        $variations_desc .= strval($value);

                        array_push($variation, [
                            "name" => $row_attr->name,
                            "value" => $value
                        ]);
                    }

                    array_push($variations, $variation);
                } else {
                    $variations_variat = json_decode($item->variations_variat);
                    $variations_desc = "";

                    $variation = json_decode($item->variations_variat, true);
                    array_push($variations, $variation[0]["variation"]);

                    foreach ($variations_variat as $row_var) {
                        $value = "";
                        $variations_title = "";

                        if ($item->variations_name !== null) $variations_title = strval($item->variations_name) . " ";

                        foreach ($row_var->variation as $val) {
                            $variations_title = strval($val->name);
                            $value .= trim(strval($val->name)) . ": " . trim(strval($val->value)) . " ";
                        }

                        $variations_desc .= strval($value);
                    }
                }
            }
        }

        $data["variations_title"] = $variations_title;
        $data["variations"] = $variations;

        $getTopTrendingProducts = Http::get("{$data['api']}get_top_trending_products");
        $data["topTrendingProducts"] = json_decode($getTopTrendingProducts);

        $item_pos = array_search($data["locale"], array_column($data["languages"], "code"));

        $brand_id = $products[0]->brand_id;
        $getSuppliersBrands = Http::get("{$data['api']}get_supplier_brand/{$brand_id}");
        $data["suppliersBrands"] = json_decode($getSuppliersBrands, true);
        $getCountries = Http::get("{$data['api']}get_countries");
        $data["countries"] = json_decode($getCountries, true);

        if (count($data["suppliersBrands"]) > 0) {
            $item_coun = array_search(strtoupper($data["languages"][$item_pos]["code"]), array_column($data["countries"], "code"));
            $country_id = $data["countries"][$item_coun]["id"];
            $item_sb = array_search("{$country_id}", array_column($data["suppliersBrands"], "country"));
            $data["supplierBrand"] = $data["suppliersBrands"][$item_sb];
        } else {
            $data["supplierBrand"] = null;
        }

        $category_id = json_decode($product->categories_id)[0];
        $category = json_decode(Http::get("{$data['api']}get_categories/{$category_id}"));
        if (isset($category)) {
            $category_id = $category[0]->name;

            if ($request->category_id != "*") {
                $found_key = array_search($category_id, array_column($data["categories"], "name"));
                if ($found_key === FALSE) {
                    foreach ($data["categories"] as $row) {
                        $found_key = array_search($category_id, array_column($row["children"], "name"));
                        if ($found_key !== FALSE) {
                            if (isset($row["parent_id"])) {
                                $data["category_parent_old_id"] = strval($row["parent_id"]);
                            } else {
                                $data["category_parent_old_id"] = strval($row["id"]);
                            }
                            $data["category_parent_id"] = strval($row["id"]);
                            $data["category_parent_name"] = strval($row["name"]);
                            $data["category_id"] = strval($row["children"][$found_key]["id"]);
                            $data["category_name"] = strval($row["children"][$found_key]["name"]);

                            break;
                        } else {
                            foreach ($row["children"] as $row) {
                                $found_key = array_search($category_id, array_column($row["children"], "name"));
                                if ($found_key !== FALSE) {
                                    if (isset($row["parent_id"])) {
                                        $data["category_parent_old_id"] = strval($row["parent_id"]);
                                    } else {
                                        $data["category_parent_old_id"] = strval($row["id"]);
                                    }
                                    $data["category_parent_id"] = strval($row["id"]);
                                    $data["category_parent_name"] = strval($row["name"]);
                                    $data["category_id"] = strval($row["children"][$found_key]["id"]);
                                    $data["category_name"] = strval($row["children"][$found_key]["name"]);

                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        $home = config('config_page.app_name');
        $keywords = "";
        $breadcrumbs = [];
        array_push($breadcrumbs, ["name" => "{$home}", "href" => "/"]);

        if (isset($data["category_parent_old_id"]))
            $categoryName = "";

        $get_categories = json_decode(Http::get("{$data['api']}get_categories/{$data["category_parent_old_id"]}"));
        if (isset($get_categories)) {
            $categoryName = $get_categories[0]->name;
            $keywords .= isset($get_categories[0]->keywords) ? $get_categories[0]->keywords : "";
        }

        array_push(
            $breadcrumbs,
            [
                "name" => "{$categoryName}",
                "href" => route("shop_grid.index", ["category_id" => $categoryName])
            ]
        );
        if (isset($data["category_parent_id"]))
            array_push(
                $breadcrumbs,
                [
                    "name" => "{$data["category_parent_name"]}",
                    "href" => route("shop_grid.index", ["category_id" => $data["category_parent_name"]])
                ]
            );
        if (isset($data["category_id"]))
            array_push(
                $breadcrumbs,
                [
                    "name" => "{$data["category_name"]}",
                    "href" => route("shop_grid.index", ["category_id" => $data["category_name"]])
                ]
            );

        $data["keywords"] = $keywords;

        array_push($breadcrumbs, ["name" => $name_product, "href" => null]);

        $breadcrumbs = $breadcrumbs;
        $data["breadcrumbs"] = $breadcrumbs;
        $data["title"] = "";

        return view('details.index', $data);
    }


    public function indexss(Request $request)
    {
        $name_product = "";
        $data = $this->controller->base;
        $cacheTime = 3600; // 1 hora de caché, ajusta según necesidad

        // Determinar el ID del producto y el tipo de consulta
        $product_id = $request->sku;
        $isPublic = !isset($_GET["despublic"]);

        if ($isPublic) {
            $url = explode("_", $request->sku);
            $product_id = "";
            foreach ($url as $key => $u) {
                if ($key > 0) {
                    if ($key == 1) $product_id .= "{$u}";
                    if ($key > 1) $product_id .= "_{$u}";
                }
            }
        }

        // Cachear los datos del producto
        $cacheKey = "product_data_{$product_id}_" . ($isPublic ? 'public' : 'despublic');
        $products = Cache::remember($cacheKey, $cacheTime, function () use ($data, $product_id, $isPublic) {
            $endpoint = $isPublic ?
                "{$data['api']}get_data_product_sku/{$product_id}" :
                "{$data['api']}get_data_product_despublic/{$product_id}";

            $response = Http::get($endpoint);
            return json_decode($response);
        });

        // Si no hay productos, retornar vista de error
        if (empty($products) || count($products) === 0) {
            $breadcrumbs = json_encode([
                ["name" => "home", "href" => "/"],
                ["name" => "shop_grid", "href" => "/comprar/*"],
                ["name" => "error", "href" => null]
            ]);

            $data["breadcrumbs"] = json_decode($breadcrumbs);
            $data["title"] = "Error";

            $error = [
                "title" => "El producto {$product_id} no se encuentra disponible en la tienda o se encuentra despublicado",
                "url" => "/comprar/*"
            ];

            $data["error"] = $error;

            return view('500', $data);
        }

        $data["dataProducts"] = $products;
        $product = $products[0];
        $data["dataProduct"] = $product;
        $name_product = $product->name;

        // Lógica para determinar si se puede vender
        $type_management_stock = $data['options']['type_management_stock'];
        if (($product->type_management_stock !== null) && ($product->type_management_stock !== 1)) {
            $type_management_stock = $product->type_management_stock;
        }

        // Determinar si se puede vender según la gestión de stock
        $data["sell"] = $this->canSellProduct($type_management_stock, $product);

        // Procesar variaciones de producto
        list($variations, $variations_title) = $this->processProductVariations($product, $products);

        $data["variations_title"] = $variations_title;
        $data["variations"] = $variations;

        // Cachear productos trending
        $cacheKeyTrending = "top_trending_products";
        $data["topTrendingProducts"] = Cache::remember($cacheKeyTrending, $cacheTime, function () use ($data) {
            $response = Http::get("{$data['api']}get_top_trending_products");
            return json_decode($response);
        });

        $item_pos = array_search($data["locale"], array_column($data["languages"], "code"));

        // Cachear información de marca/proveedor
        $brand_id = $products[0]->brand_id;
        $cacheKeyBrand = "supplier_brand_{$brand_id}";
        $data["suppliersBrands"] = Cache::remember($cacheKeyBrand, $cacheTime, function () use ($data, $brand_id) {
            $response = Http::get("{$data['api']}get_supplier_brand/{$brand_id}");
            return json_decode($response, true);
        });

        // Cachear países
        $cacheKeyCountries = "countries";
        $data["countries"] = Cache::remember($cacheKeyCountries, $cacheTime * 24, function () use ($data) { // Cachear por más tiempo
            $response = Http::get("{$data['api']}get_countries");
            return json_decode($response, true);
        });

        // Procesar información de proveedor
        if (!empty($data["suppliersBrands"])) {
            $item_coun = array_search(strtoupper($data["languages"][$item_pos]["code"]), array_column($data["countries"], "code"));
            if ($item_coun !== false) {
                $country_id = $data["countries"][$item_coun]["id"];
                $item_sb = array_search("{$country_id}", array_column($data["suppliersBrands"], "country"));
                $data["supplierBrand"] = $item_sb !== false ? $data["suppliersBrands"][$item_sb] : null;
            } else {
                $data["supplierBrand"] = null;
            }
        } else {
            $data["supplierBrand"] = null;
        }

        // Cachear datos de categoría
        $category_id = json_decode($product->categories_id)[0];
        $cacheKeyCategory = "category_{$category_id}";
        $category = Cache::remember($cacheKeyCategory, $cacheTime, function () use ($data, $category_id) {
            $response = Http::get("{$data['api']}get_categories/{$category_id}");
            return json_decode($response);
        });

        // Procesar información de categoría
        $this->processCategoryData($data, $category, $request->category_id);

        // Generar breadcrumbs
        $breadcrumbs = $this->generateBreadcrumbs($data, $name_product);
        $data["breadcrumbs"] = $breadcrumbs;
        $data["title"] = "";

        return view('details.index', $data);
    }

    /**
     * Determina si un producto se puede vender según su tipo de gestión de stock
     */
    private function canSellProduct($type_management_stock, $product)
    {
        switch ($type_management_stock) {
            case 2: // No usar gestión de stock
                return true;
            case 3: // No vender si no hay stock (Propio o del proveedor)
                $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                $supplier_stock = is_null($product->supplier_stock) ? 0 : $product->supplier_stock;
                return ($supplier_stock + $stock_local) > 0;
            case 4: // No vender si no hay stock (Propio)
                $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                return $stock_local > 0;
            case 5: // El pedido se puede atrasar
                return true;
            default:
                return false;
        }
    }

    /**
     * Procesa las variaciones de producto
     */
    private function processProductVariations($product, $products)
    {
        $variations = [];
        $variations_title = "";

        if ($product->product_type !== "variable") {
            return [$variations, $variations_title];
        }

        foreach ($products as $item) {
            if (is_null($item->variations_attr) && is_null($item->variations_variat)) {
                continue;
            }

            if (!is_null($item->variations_attr) && is_null($item->variations_variat)) {
                $this->processVariationAttributes($item, $variations, $variations_title);
            } else {
                $this->processVariationVariat($item, $variations, $variations_title);
            }
        }

        return [$variations, $variations_title];
    }

    /**
     * Procesa atributos de variación
     */
    private function processVariationAttributes($item, &$variations, &$variations_title)
    {
        $variations_attr = json_decode($item->variations_attr);
        $variation = [];

        foreach ($variations_attr as $row_attr) {
            $value = "";
            $variations_title = "";

            $variations_desc = strval($item->variations_name);
            $variations_title = strval($row_attr->name);

            foreach ($row_attr->value as $val) {
                foreach ($val as $key_ => $v) {
                    if ($key_ == 0) $value .= $v;
                    if ($key_ > 0) $value .= ", " . $v;
                }
            }

            array_push($variation, [
                "name" => $row_attr->name,
                "value" => $value
            ]);
        }

        array_push($variations, $variation);
    }

    /**
     * Procesa variación variat
     */
    private function processVariationVariat($item, &$variations, &$variations_title)
    {
        $variations_variat = json_decode($item->variations_variat);
        $variation = json_decode($item->variations_variat, true);

        if (isset($variation[0]["variation"])) {
            array_push($variations, $variation[0]["variation"]);
        }

        foreach ($variations_variat as $row_var) {
            $value = "";

            if ($item->variations_name !== null) {
                $variations_title = strval($item->variations_name) . " ";
            }

            foreach ($row_var->variation as $val) {
                $variations_title = strval($val->name);
            }
        }
    }

    /**
     * Procesa datos de categoría
     */
    private function processCategoryData(&$data, $category, $request_category_id)
    {
        if (!isset($category) || empty($category)) {
            return;
        }

        $category_id = $category[0]->name;

        if ($request_category_id != "*") {
            $found_key = array_search($category_id, array_column($data["categories"], "name"));

            if ($found_key === false) {
                $this->findCategoryInNestedArray($data, $category_id);
            }
        }
    }

    /**
     * Busca una categoría en un array anidado
     */
    private function findCategoryInNestedArray(&$data, $category_id)
    {
        foreach ($data["categories"] as $row) {
            $found_key = array_search($category_id, array_column($row["children"], "name"));

            if ($found_key !== false) {
                $this->setCategoryData($data, $row, $row["children"][$found_key]);
                return true;
            } else {
                foreach ($row["children"] as $childRow) {
                    if (!isset($childRow["children"])) {
                        continue;
                    }

                    $found_key = array_search($category_id, array_column($childRow["children"], "name"));

                    if ($found_key !== false) {
                        $this->setCategoryData($data, $childRow, $childRow["children"][$found_key]);
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Establece datos de categoría
     */
    private function setCategoryData(&$data, $parent, $category)
    {
        $data["category_parent_old_id"] = isset($parent["parent_id"]) ? strval($parent["parent_id"]) : strval($parent["id"]);
        $data["category_parent_id"] = strval($parent["id"]);
        $data["category_parent_name"] = strval($parent["name"]);
        $data["category_id"] = strval($category["id"]);
        $data["category_name"] = strval($category["name"]);
    }

    /**
     * Genera breadcrumbs
     */
    private function generateBreadcrumbs($data, $name_product)
    {
        $home = config('config_page.app_name');
        $keywords = "";
        $breadcrumbs = [];
        array_push($breadcrumbs, ["name" => "{$home}", "href" => "/"]);

        if (isset($data["category_parent_old_id"])) {
            $categoryName = "";
            $cacheKey = "category_{$data["category_parent_old_id"]}";

            $get_categories = Cache::remember($cacheKey, 3600, function () use ($data) {
                $response = Http::get("{$data['api']}get_categories/{$data["category_parent_old_id"]}");
                return json_decode($response);
            });

            if (isset($get_categories)) {
                $categoryName = $get_categories[0]->name;
                $keywords .= isset($get_categories[0]->keywords) ? $get_categories[0]->keywords : "";
            }

            array_push($breadcrumbs, [
                "name" => "{$categoryName}",
                "href" => route("shop_grid.index", ["category_id" => $categoryName])
            ]);
        }

        if (isset($data["category_parent_id"])) {
            array_push($breadcrumbs, [
                "name" => "{$data["category_parent_name"]}",
                "href" => route("shop_grid.index", ["category_id" => $data["category_parent_name"]])
            ]);
        }

        if (isset($data["category_id"])) {
            array_push($breadcrumbs, [
                "name" => "{$data["category_name"]}",
                "href" => route("shop_grid.index", ["category_id" => $data["category_name"]])
            ]);
        }

        $data["keywords"] = $keywords;
        array_push($breadcrumbs, ["name" => $name_product, "href" => null]);

        return $breadcrumbs;
    }



    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index_crm(Request $request)
    {
        $data = $this->controller->base;

        $product_id = urldecode($request->product_id);
        $variations_id = urldecode($request->variations_id);

        $getDataProduct = Http::get("{$data['api']}get_data_product_crm/{$product_id}/{$variations_id}");
        $data["dataProduct"] = json_decode($getDataProduct);
        $product = json_decode($getDataProduct);

        $data["sell"] = false;
        if (is_null($product->type_management_stock)) {
            $data["sell"] = false;
        } else {
            switch ($product->type_management_stock) {
                case 1: //Gestión por defecto de la empresa
                    $data["sell"] = true;
                    break;
                case 2: //No usar gestión de stock
                    $data["sell"] = true;
                    break;
                case 3: //No vender si no hay stock (Propio o del proveedor)
                    $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                    $supplier_stock = is_null($product->supplier_stock) ? 0 : $product->supplier_stock;
                    if (($supplier_stock + $stock_local) > 0) $data["sell"] = true;
                    if (($supplier_stock + $stock_local) === 0) $data["sell"] = false;
                    break;
                case 4: //No vender si no hay stock (Propio)
                    $stock_local = is_null($product->stock_local) ? 0 : $product->stock_local;
                    if ($stock_local > 0) $data["sell"] = true;
                    if ($stock_local === 0) $data["sell"] = false;
                    break;
                case 5: //El pedido se puede atrasar
                    $data["sell"] = true;
                    break;
            }
        }

        $variations = "";
        $variations_title = "";

        if ($variations_id !== "0") {
            if (count((array)$product) > 0) {
                $checked = "checked";
                $precio = (is_null($product->sale_price) ? $product->regular_price : $product->sale_price);

                if (!is_null($product->variations_attr)) {
                    $variations_attr = json_decode($product->variations_attr);
                    foreach ($variations_attr as $row_attr) {
                        $variations_title = strval($row_attr->name);
                        $value = "";
                        foreach ($row_attr->value as $val) {
                            foreach ($val as $key_ => $v) {
                                if ($key_ == 0) $value .= $v;
                                if ($key_ > 0) $value .= ", " . $v;
                            }
                        }
                        $variations .= '
                     <li class="col font-variations">
                        <input type="radio" name="' . $variations_title . '" value="' . strval($value) . '" ' . $checked . ' onclick="details_add_cart(\'' . config('menv.url') . '\',' . $variations_id . ', ' . $product_id . ')">
                        <label>' . strval($value) . ' (' . $precio . '€' . ')</label>
                     </li>';
                    }
                } else {
                    $variations_variat = json_decode($product->variations_variat);
                    foreach ($variations_variat as $row_var) {
                        $value = "";
                        foreach ($row_var->variation as $val) {
                            $variations_title = strval($val->name);
                            $value .= strval($val->value);
                        }
                        $variations .= '
                     <li class="col">
                        <input type="radio" name="' . $variations_title . '" value="' . strval($value) . '" ' . $checked . ' onclick="details_add_cart(\'' . config('menv.url') . '\',' . $variations_id . ', ' . $product_id . ')">
                        <label>' . strval($value) . ' (' . $precio . '€' . ')</label>
                     </li>';
                    }
                }
            }
        }
        $data["variations_title"] = $variations_title;
        $data["variations"] = $variations;

        $getFeaturedProducts = Http::get("{$data['api']}get_featured_products", ["offset" => 200]);
        $data["featuredProducts"] = json_decode($getFeaturedProducts);
        $getTopTrendingProducts = Http::get("{$data['api']}get_top_trending_products");
        $data["topTrendingProducts"] = json_decode($getTopTrendingProducts);

        $breadcrumbs = json_encode([
            ["name" => "home", "href" => "/"],
            ["name" => "product details", "href" => null]
        ]);
        $data["breadcrumbs"] = json_decode($breadcrumbs);
        $data["title"] = "Product Details";

        return view('details.indexCrm', $data);
    }

    /**
     * Show the application dashboard.
     *
     */
    public function favorite(Request $request)
    {
        $response = false;

        $product_id = $request->product_id;
        $variations_id = $request->variations_id;

        return $response;
    }

    public function search(Request $request)
    {
        $term = $request->input('q');
        if (strlen($term) < 2) {
            return redirect()->route('home')->with('alert', 'Ingresa al menos 2 caracteres para buscar.');
        }

        $data = $this->controller->base; // Base data (categories, user, cart, etc.)
        $products = Product::search($term)->paginate(20); // Paginado para grid

        // Breadcrumbs y title (como en index())
        $breadcrumbs = [
            ["name" => config('app.name'), "href" => "/"],
            ["name" => "Búsqueda: " . $term, "href" => null]
        ];
        $data["breadcrumbs"] = $breadcrumbs;
        $data["title"] = "Resultados de búsqueda para: " . $term;
        $data["products"] = $products;
        $data["search_term"] = $term;

        return view('search.results', $data); // Vista con grid
    }

    public function autocomplete(Request $request)
    {
        $term = trim($request->get('q', ''));

        if (strlen($term) < 2) {
            Log::info('[AUTOCOMPLETE] Término muy corto:', ['term' => $term]);
            return response()->json([]);
        }

        $data = $this->controller->base;
        $cacheKey = 'autocomplete_' . md5($term);

        try {
            // ✅ MEJORA: Primero intentar obtener del cache
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                Log::info('[AUTOCOMPLETE] Retornando desde cache:', ['term' => $term]);
                return response()->json($cached);
            }

            // ✅ MEJORA: No cachear la operación, cachear el resultado
            $suggestions = $this->searchProducts($data, $term);

            // ✅ MEJORA: Cachear el resultado exitoso
            Cache::put($cacheKey, $suggestions, 600);

            return response()->json($suggestions);
        } catch (\Exception $e) {
            Log::error('[AUTOCOMPLETE] Exception principal', [
                'message' => $e->getMessage(),
                'term' => $term
            ]);

            // ✅ Retornar array vacío en lugar de 500
            return response()->json([], 200);
        }
    }

    /**
     * Busca productos en la API externa
     */
    private function searchProducts($data, $term)
    {
        try {
            Log::info('[AUTOCOMPLETE] Iniciando búsqueda:', ['term' => $term]);

            // ✅ MEJORA: Timeout de 15 segundos (antes era 5)
            $response = Http::timeout(15)
                ->connectTimeout(10)
                ->get("{$data['api']}products", ['q' => $term]);

            if (!$response->successful()) {
                Log::error('[AUTOCOMPLETE] API no exitosa', [
                    'status' => $response->status(),
                    'term' => $term
                ]);
                return [];
            }

            $responseData = $response->json();

            if (!is_array($responseData)) {
                Log::error('[AUTOCOMPLETE] Respuesta no es array', [
                    'type' => gettype($responseData),
                    'term' => $term
                ]);
                return [];
            }

            $products = collect($responseData ?? []);
            Log::info('[AUTOCOMPLETE] Productos obtenidos', [
                'count' => $products->count(),
                'term' => $term
            ]);

            // ✅ Filtrar productos
            $filtered = $products->filter(function ($product) use ($term) {
                if (!is_array($product) && !($product instanceof \stdClass)) {
                    return false;
                }

                $name = is_array($product) ? ($product['name'] ?? '') : ($product->name ?? '');
                $sku = is_array($product) ? ($product['sku'] ?? '') : ($product->sku ?? '');

                $searchable = strtolower($name . ' ' . $sku);
                $lowerTerm = strtolower($term);

                return strpos($searchable, $lowerTerm) !== false;
            })->take(8);

            Log::info('[AUTOCOMPLETE] Productos filtrados', [
                'count' => $filtered->count(),
                'term' => $term
            ]);

            // ✅ Mapear a resultado final
            return $filtered->map(function ($product) use ($data) {
                try {
                    $name = is_array($product) ? ($product['name'] ?? '') : ($product->name ?? '');
                    $sku = is_array($product) ? ($product['sku'] ?? '') : ($product->sku ?? '');
                    $id = is_array($product) ? ($product['id'] ?? '') : ($product->id ?? '');
                    $images = is_array($product) ? ($product['images'] ?? '') : ($product->images ?? '');

                    $firstImage = explode(',', $images ?? '')[0] ?? '';
                    $fullImage = $firstImage ? 'https://crmmundoenverde.com' . $firstImage : null;

                    $slug = Str::slug($name, '-');
                    $urlSku = "{$slug}_{$sku}";

                    return [
                        'id' => $id,
                        'name' => $name,
                        'sku' => $sku,
                        'image' => $fullImage,
                        'url' => route('product.index', $urlSku)
                    ];
                } catch (\Exception $e) {
                    Log::error('[AUTOCOMPLETE] Error mapeando producto', [
                        'error' => $e->getMessage()
                    ]);
                    return null;
                }
            })->filter(function ($item) {
                return $item !== null;
            })->values()->toArray();
        } catch (\Illuminate\Http\Client\ConnectException $e) {
            Log::error('[AUTOCOMPLETE] Timeout o error de conexión', [
                'message' => $e->getMessage(),
                'term' => $term
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error('[AUTOCOMPLETE] Exception en searchProducts', [
                'message' => $e->getMessage(),
                'term' => $term,
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }
}
