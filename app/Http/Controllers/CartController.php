<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class CartController extends Controller
{
    public $controller = null;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->controller = new Controller($request);
        $this->controller->index($request);
    }

    /**
     * Destruct class
     */
    public function __destruct()
    {
        $this->controller = null;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // dd($request->all());
        $data = $this->controller->base;

        // Obtener lista de países (caché 24 horas)
        $data['countries'] = Cache::remember('countries_list', 86400, function () use ($data) {
            return json_decode(Http::get("{$data['api']}get_countries"), true);
        });

        // Determinar país de envío y obtener provincias (caché 12 horas)
        $shippingCountry = $data['cart']->shipping->shipping_country ?? 'ES';
        $data['provinces'] = Cache::remember("provinces_{$shippingCountry}", 43200, function () use ($data, $shippingCountry) {
            return json_decode(Http::get("{$data['api']}get_provinces_zone/{$shippingCountry}"));
        });

        // Reglas de venta (caché 6 horas ya que pueden cambiar con cierta frecuencia)
        $data['sales_rules'] = Cache::remember('sales_rules', 21600, function () use ($data) {
            return json_decode($data['options']['sales_rules']);
        });

        // Recolectar IDs y mínimos por producto
        $ids = [];
        $mins_amount = [];

        foreach ($data['cart']->data as $prod) {
            $ids[] = $prod->id;

            // Caché para validación de producto (30 minutos)
            $validationKey = "product_validation_{$prod->id}_{$prod->variations_id}";
            $min_amount = Cache::remember($validationKey, 1800, function () use ($data, $prod) {
                return json_decode(Http::post("{$data['api']}data_to_validate_product", [
                    'product_id' => $prod->id,
                    'variations_id' => $prod->variations_id,
                ]), true);
            });

            $mins_amount[] = $min_amount;
        }

        $data['data_to_validate_product'] = $mins_amount;

        // Obtener marcas de productos (caché 2 horas)
        if (!empty($ids)) {
            $idList = implode(',', $ids);
            $brandCacheKey = "product_brands_" . md5($idList);

            $data['products_bcs'] = Cache::remember($brandCacheKey, 7200, function () use ($data, $idList) {
                return json_decode(Http::get("{$data['api']}get_brand/{$idList}"), true);
            });
        } else {
            $data['products_bcs'] = [];
        }

        // Calcular costos de envío
        $this->shipping_costs($request);

        // Breadcrumbs construidos correctamente como array
        $firstProduct = $data['cart']->data[0] ?? null;
        $categoryId = $firstProduct->cat_name ?? 'default-category';

        array_multisort(array_column($data['cart']->data, 'logistics_group_id'), SORT_ASC, $data['cart']->data);

        $group = [];
        $newg = 0;
        $newb = 0;

        foreach ($data['cart']->data as $itema) {
            if ($newg !== $itema->logistics_group_id) { //|| $newb !== $itema->brand_id) {
                $newg = $itema->logistics_group_id;
                $newb = $itema->brand_id;
                $cont = 0;
                $delivery_forecast = null;
                $list = [];

                foreach ($data['cart']->data as $itemb) {
                    if ($itemb->logistics_group_id == $newg) { //&& $itemb->brand_id == $newb) {
                        array_push($list, $itemb->delivery_forecast);
                        $cont++;
                    }
                }

                if (count($list) > 0) {
                    sort($list);
                    $delivery_forecast = $list[count($list) - 1];
                }

                array_push($group, [
                    "logistics_group_id" => $itema->logistics_group_id,
                    "logistics_group_name" => $itema->logistics_group_name,
                    "brand_id" => $itema->brand_id,
                    "brand_name" => $itema->brand_name,
                    "count" => $cont,
                    "delivery_forecast" => $delivery_forecast,
                ]);
            }
        }

        $data['cart_groups'] = $group;

        $data['breadcrumbs'] = [
            ['name' => config('config_page.app_name'), 'href' => '/'],
            ['name' => 'Shop Grid', 'href' => route('shop_grid.index', ['category_id' => $categoryId])],
            ['name' => 'Cart Page', 'href' => null],
        ];

        $data['title'] = 'Shopping Cart';

        return view('cart.cart', $data);
    }

    /**
     * The process cart.
     *
     */
    public function cart(Request $request, $product = null)
    {
        $data = $this->controller->base;
        $cart = $data["cart"];

        // Buscar por id y variations_id para distinguir variaciones del mismo producto
        $index = false;
        foreach ($cart->data as $key => $item) {
            if (
                $item->id == $product["product"]->id &&
                (
                    // Si es variable, comparar variations_id
                    (isset($item->variations_id) && isset($product["product"]->variations_id) && $item->variations_id == $product["product"]->variations_id)
                    // Si es simple, ambos variations_id deben ser null
                    || (!isset($item->variations_id) && !isset($product["product"]->variations_id))
                )
            ) {
                $index = $key;
                break;
            }
        }

        // Pronóstico de entrega si se conoce el país de envío
        $delivery_forecast = null;
        $shippingCountry = $cart->shipping->shipping_country ?? 'ES';
        $delivery_forecast = $this->delivery_forecast($request, $shippingCountry, $product["product"]->sku, "large");

        if ($index === false) {
            if ($product["product"]->product_type === "simple") {
                $prod = array(
                    "id" => $product["product"]->id,
                    "variations_id" => null,
                    "sku" => $product["product"]->sku,
                    "images" => $product["product"]->images,
                    "name" => $product["product"]->name,
                    "quality" => intval($product["quantity"]),
                    "precio" => number_format(
                        floatval(str_replace(',', '.', is_null($product["product"]->sale_price) ? $product["product"]->regular_price : $product["product"]->sale_price)),
                        2,
                        '.',
                        ''
                    ),
                    "brand_id" => $product["product"]->brand_id,
                    "brand_name" => $product["product"]->brand_name,
                    "logistics_group_id" => $product["product"]->logistics_group_id,
                    "logistics_group_name" => $product["product"]->logistics_group_name,
                    "delivery_forecast" => $delivery_forecast,
                );
            }
            if ($product["product"]->product_type === "variable") {
                $images = isset($product["product"]->variations_images)
                    ? $product["product"]->variations_images
                    : $product["product"]->images;

                $prod = array(
                    "id" => $product["product"]->id,
                    "variations_id" => $product["product"]->variations_id,
                    "sku" => $product["product"]->sku,
                    "images" => $images,
                    "name" => $product["product"]->variations_name,
                    "quality" => intval($product["quantity"]),
                    "precio" => number_format(
                        floatval(str_replace(',', '.', is_null($product["product"]->sale_price) ? $product["product"]->regular_price : $product["product"]->sale_price)),
                        2,
                        '.',
                        ''
                    ),
                    "brand_id" => $product["product"]->brand_id,
                    "brand_name" => $product["product"]->brand_name,
                    "logistics_group_id" => $product["product"]->logistics_group_id,
                    "logistics_group_name" => $product["product"]->logistics_group_name,
                    "delivery_forecast" => $delivery_forecast,
                );
            }
            array_push($cart->data, (object)$prod);
        } else {
            $cart->data[$index]->quality = $cart->data[$index]->quality + intval($product["quantity"]);
        }

        $this->shipping_costs($request);

        $user = json_decode($request->user());
        if ($user !== null) $data["cart"]->account = $user;

        $this->controller->set_session_var('CART', json_encode($cart));
        $cart = $this->controller->get_session_var("CART");

        return $cart;
    }

  

/**
 * Add product in cart - GTM optimized
 */
public function add(Request $request)
{
    try {
        $data = $this->controller->base;

        $product_id = $request->product_id;
        $variations_id = $request->variations_id;
        $quantity = $request->quantity;

        // Get product data with cache
        $product_data = Cache::remember("product_data_for_cart_{$product_id}", 900, function () use ($data, $product_id) {
            $product = Http::get("{$data['api']}get_product_data/{$product_id}");
            return json_decode($product);
        });

        // Find specific variation
        $key = is_array($product_data) ? array_search($variations_id, array_column($product_data, "variations_id")) : 0;
        $selected_product = $product_data[$key] ?? $product_data[0];

        $data["product"] = $selected_product;
        $data["quantity"] = $quantity;

        // Handle AJAX requests (GTM compatible)
        if ($request->ajax() || $request->wantsJson()) {
            // Stock validation
            if (isset($selected_product->stock_local) && $selected_product->stock_local < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuficiente. Stock disponible: ' . $selected_product->stock_local
                ], 400);
            }

            // Process cart
            $cart_result = json_decode($this->cart($request, $data));
            
            // Calculate total items
            $totalItems = 0;
            if (isset($cart_result->data)) {
                foreach ($cart_result->data as $item) {
                    $totalItems += $item->quality;
                }
            }

            // Prepare product data for GTM DataLayer
            $productInfo = [
                // Standard fields
                'id' => $selected_product->id,
                'sku' => $selected_product->sku ?? '',
                'name' => $selected_product->name ?? $selected_product->variations_name ?? '',
                'price' => floatval($selected_product->sale_price ?? $selected_product->regular_price ?? 0),
                'quantity' => intval($quantity),
                'variations_id' => $variations_id,
                'brand_id' => $selected_product->brand_id ?? null,
                'brand_name' => $selected_product->brand_name ?? '',
                'logistics_group_id' => $selected_product->logistics_group_id ?? '',
                'logistics_group_name' => $selected_product->logistics_group_name ?? '',

                // GTM GA4 standard fields
                'item_id' => $selected_product->sku ?? $selected_product->id,
                'item_name' => $selected_product->name ?? $selected_product->variations_name ?? '',
                'item_category' => $selected_product->category_name ?? 'General',
                'item_category2' => $selected_product->subcategory_name ?? '',
                'item_brand' => $selected_product->brand_name ?? '',
                'item_variant' => $selected_product->variations_name ?? '',
                'currency' => $data['coin'] ?? 'EUR'
            ];

            return response()->json([
                'success' => true,
                'message' => 'Producto agregado al carrito exitosamente',
                'cart_count' => $totalItems,
                'product_info' => $productInfo
            ]);

        } else {
            // Non-AJAX fallback - redirect back to avoid losing page context
            $cart_result = $this->cart($request, $data);
            $redirect_url = $request->header('referer') ?? url()->previous() ?? route('product.show', $product_id);
            
            return redirect($redirect_url)->with('success', 'Producto agregado al carrito exitosamente');
        }

    } catch (\Exception $e) {
        \Log::error('Cart add error: ' . $e->getMessage(), [
            'product_id' => $product_id ?? null,
            'variations_id' => $variations_id ?? null,
            'quantity' => $quantity ?? null
        ]);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor'
            ], 500);
        } else {
            $redirect_url = $request->header('referer') ?? url()->previous();
            return redirect($redirect_url)->with('error', 'Error al agregar producto al carrito');
        }
    }
}

  
    /**
     * Delete product from cart.
     *
     */
    public function delete(Request $request)
    {
        $data = $this->controller->base;
        $index = false;

        if (is_null($data["cart"])) {
            $cart = $this->controller->init_cart($request);
        } else {
            $cart = $data["cart"];
            $cartDataArray = is_array($cart->data) ? $cart->data : (array)$cart->data;
            $index = array_search($request->product_id, array_column($cartDataArray, 'id'));
            if ($index !== false) {
                unset($cart->data[$index]);
                $this->controller->set_session_var('CART', json_encode($cart));
            }
        }

        return redirect()->route('cart.cart');
    }

    /**
     * Post update product from cart.
     *
     */
    public function update(Request $request)
    {
        $data = $this->controller->base;

        $update = false;
        $index = false;
        $product_id = $request->product_id;
        $quantity = $request->quantity;

        $index = array_search($product_id, array_column($data["cart"]->data, 'id'));
        if ($index !== false) {
            $data["cart"]->data[$index]->quality = $quantity;
            $this->controller->set_session_var('CART', json_encode($data["cart"]));
            $update = true;
        }

        $cart = $data["cart"];

        $categoria_name = "";
        $sales_rules = json_decode($data["options"]["sales_rules"]);

        $ids = "";
        $mins_amount = [];
        foreach ($cart->data as $key => $prod) {
            if ($key == 0) {
                $ids .= $prod->id;
            } else {
                $ids .= ("," . $prod->id);
            }

            $min_amount = json_decode(Http::post("{$data['api']}data_to_validate_product", [
                "product_id" => $prod->id,
                "variations_id" => $prod->variations_id
            ]), true);

            array_push($mins_amount, $min_amount);
            $data["data_to_validate_product"] = $mins_amount;
        }

        $products_bcs = json_decode(Http::get("{$data['api']}get_brand/{$ids}"), true);

        if (isset($sales_rules->categories->list)) {
            foreach ($sales_rules->categories->list as $cat) {
                $categoria_name = '';
                $monto_categoria = 0;

                foreach ($cart->data as $key => $prod) {
                    $index = array_search($prod->id, array_column($products_bcs, 'products_id'));

                    if (($products_bcs[$index]["categories_id"] == $cat) || ($products_bcs[$index]["cat2_id"] == $cat) || ($products_bcs[$index]["cat1_id"] == $cat)) {

                        if ($products_bcs[$index]["categories_id"] == $cat) $categoria_name = $products_bcs[$index]["categories_name"];
                        if ($products_bcs[$index]["cat2_id"] == $cat) $categoria_name = $products_bcs[$index]["cat2_name"];
                        if ($products_bcs[$index]["cat1_id"] == $cat) $categoria_name = $products_bcs[$index]["cat1_name"];

                        $minimum_sale = $sales_rules->categories->minimum_spending;
                        $price = floatval($prod->precio) * floatval($prod->quality);
                        $monto_categoria += $price;

                        // Productos excluidos en la categoria
                        if (isset($sales_rules->categories->products_rules)) {
                            if (in_array($products_bcs[$index]["products_id"], $sales_rules->categories->products_rules)) {
                                $monto_categoria -= $price;
                            }
                        }

                        // Proveedores excluidos en la categoria
                        if (isset($sales_rules->categories->supplires_rules)) {
                            if (in_array($products_bcs[$index]["suppliers_id"], $sales_rules->categories->supplires_rules)) {
                                $monto_categoria -= $price;
                            }
                        }
                    }
                }
            }

            if ($monto_categoria < floatval($sales_rules->categories->minimum_spending) && $monto_categoria > 0) {
                $sales = false;

                $html_category = '<div class="alert alert-danger py-2 px-3" role="alert">'
                    . $request->span_minimum_sale . '
                                 <strong>' . $categoria_name . '</strong>
                                 ' . $request->span_is_from . ' ' . number_format($minimum_sale, 2) . ' €
                              </div>';
            } else {
                $sales = true;
            }
        }

        if (isset($sales_rules->brands->list)) {
            foreach ($sales_rules->brands->list as $bran) {
                $brand_name = "";
                $monto_brand = 0;

                foreach ($cart->data as $key => $prod) {
                    $index = array_search($prod->id, array_column($products_bcs, 'products_id'));

                    if ($products_bcs[$index]["brands_id"] == $bran) {
                        if (($prod->precio * $prod->quality) < floatval($sales_rules->brands->minimum_spending)) {
                            $brand_name = $products_bcs[$index]["brands_name"];
                            $minimum_sale = $sales_rules->brands->minimum_spending;
                            $price = floatval($prod->precio) * floatval($prod->quality);
                            $monto_brand += $price;
                        }

                        // Productos excluidos en la marca
                        if (isset($sales_rules->brands->products_rules)) {
                            if (in_array($products_bcs[$index]["products_id"], $sales_rules->brands->products_rules)) {
                                $monto_brand -= $price;
                            }
                        }

                        // Proveedores excluidos en la marca
                        if (isset($sales_rules->brands->supplires_rules)) {
                            if (in_array($products_bcs[$index]["suppliers_id"], $sales_rules->brands->supplires_rules)) {
                                $monto_brand -= $price;
                            }
                        }
                    }
                }
            }

            if ($monto_brand < floatval($sales_rules->brands->minimum_spending) && $monto_brand > 0) {
                $sales = false;

                $html_category = '<div class="alert alert-danger py-2 px-3" role="alert">'
                    . $request->span_minimum_sale . '
                                 <strong>' . $brand_name . '</strong>
                                 ' . $request->span_is_from . ' ' . number_format($minimum_sale, 2) . ' €
                              </div>';
            } else {
                $sales = true;
            }
        }

        $response = [
            "update" => $update,
            "sales" => $sales,
            "html_category" => isset($html_category) ? $html_category : null,
            "html_brand" => isset($html_brand) ? $html_brand : null,
        ];

        return response()->json($response);
    }

    /**
     * Clear cart.
     *
     */
    public function forget(Request $request)
    {
        $cart = $this->controller->init_cart($request);
        return redirect()->route('cart.cart');
    }

    /**
     * Confirm order
     *
     */
    public function checkout(Request $request)
    {
        $data = $this->controller->base;

        // Establecer datos de envío si existen
        if (isset($data["cart"]->shipping)) {
            if (isset($request->billing_country)) {
                $data["cart"]->shipping->shipping_country = $request->billing_country;
                $data["cart"]->shipping->shipping_state = $request->billing_state;
            }
        } else {
            $data["cart"]->shipping = (object)[
                "shipping_country" => $request->billing_country,
                "shipping_state" => $request->billing_state
            ];
        }

        // Establecer datos de facturación si existen
        if (isset($data["cart"]->billing)) {
            if (isset($request->billing_country)) {
                $data["cart"]->billing->billing_country = $request->billing_country;
                $data["cart"]->billing->billing_state = $request->billing_state;
            }
        } else {
            $data["cart"]->billing = (object)[
                "billing_country" => $request->billing_country,
                "billing_state" => $request->billing_state
            ];
        }

        // Total del carrito
        $data["cart"]->total = isset($request->total) ? floatval($request->total) : 0;

        // Lógica extra del checkout
        $data = $this->data_checkout($request);

        // Usuario autenticado
        $user = json_decode($request->user());
        if ($user !== null) {
            $data["cart"]->client = (object)[
                "billing_email" => $user->email,
            ];

            $userController = new UserController($request);
            $uc = $userController->user_confirmation($request);

            if (isset($uc["customer"])) {
                $customer = $uc["customer"];

                $data["cart"]->shipping = (object)[
                    "shipping_first_name" => $customer->billing_first_name,
                    "shipping_last_name" => $customer->billing_last_name,
                    "shipping_phone" => $customer->billing_phone,
                    "shipping_address_1" => $customer->billing_address_1,
                    "shipping_postcode" => $customer->billing_postcode,
                    "shipping_country" => $customer->billing_country,
                    "shipping_state" => $customer->billing_state,
                    "shipping_city" => $customer->billing_city,
                    "shipping_nif" => $customer->billing_nif,
                    "shipping_company" => $customer->billing_company,
                    "shipping_observations" => $customer->billing_observations,
                ];

                $data["cart"]->billing = (object)[
                    "billing_first_name" => $customer->billing_first_name,
                    "billing_last_name" => $customer->billing_last_name,
                    "billing_phone" => $customer->billing_phone,
                    "billing_address_1" => $customer->billing_address_1,
                    "billing_postcode" => $customer->billing_postcode,
                    "billing_country" => $customer->billing_country,
                    "billing_state" => $customer->billing_state,
                    "billing_city" => $customer->billing_city,
                    "billing_nif" => $customer->billing_nif,
                    "billing_company" => $customer->billing_company,
                    "billing_observations" => $customer->billing_observations,
                ];
            }
        }

        // Guardar sesión
        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        // Breadcrumbs dinámicos con ruta válida desde la categoría
        $firstProduct = $data['cart']->data[0] ?? null;
        $categoryId = $firstProduct->cat_name ?? 'default-category';

        $data["breadcrumbs"] = [
            ['name' => config('config_page.app_name'), 'href' => '/'],
            ['name' => 'Cart Page', 'href' => '/cart'],
            ['name' => 'Check Out', 'href' => null],
        ];

        $data["title"] = "Check Out Page";

        return view('cart.checkout', $data);
    }


    /**
     * Confirm order
     *
     */
    public function data_checkout(Request $request)
    {
        $data = $this->controller->base;

        $deliveryforecast = null;
        $data["provinces"] = [];
        $subtotal = floatval(str_replace(",", ".", preg_replace("/[^0-9-,]/", "", $request->subtotal)));

        if (isset($data["cart"]->shipping)) {
            $gastosenvio = $this->shipping_costs($request)["shipping_cost"];
        } else {
            $gastosenvio = 0;
        }

        $descuentos = floatval(str_replace(",", ".", preg_replace("/[^0-9-,]/", "", $request->descuentos)));
        $portesgratis = floatval(str_replace(",", ".", preg_replace("/[^0-9-,]/", "", $request->portesgratis)));
        $total = floatval(str_replace(",", ".", preg_replace("/[^0-9-,]/", "", $request->total)));

        if (isset($data["cart"]->shipping->shipping_country)) {
            $deliveryforecast = $this->delivery_forecast($request, $data["cart"]->shipping->shipping_country);
            $data["provinces"] = json_decode(Http::get("{$data['api']}get_provinces/{$data["cart"]->shipping->shipping_country}"));
        }

        $user = json_decode($request->user(), true);
        if ($user !== null) $data["cart"]->account = $user;

        $data["cart"]->subtotal = $subtotal;
        $data["cart"]->gastosenvio = $gastosenvio;
        $data["cart"]->descuentos = $descuentos;
        $data["cart"]->portesgratis = $portesgratis;
        $data["cart"]->total = $total;
        $data["cart"]->deliveryforecast = $deliveryforecast;

        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        $data['countries'] = json_decode(Http::get("{$data['api']}get_countries"), true);
        $data['type_payments'] = json_decode(Http::get("{$data['api']}get_types_payment"), true);
        $data['cities'] = json_decode(Http::get("{$data['api']}get_cities/{$data['locale']}"), true);

        return $data;
    }

    /**
     * The client billing address
     *
     */
    public function billing_address(Request $request, $data)
    {
        $data = $this->controller->base;

        if (isset($request->equal_addresses)) {
            $data["cart"]->equal_addresses = $request->equal_addresses === 'on' ? 1 : 0;

            $billing = [
                "billing_first_name" => $request->shipping_first_name,
                "billing_last_name" => $request->shipping_last_name,
                "billing_phone" => $request->shipping_phone,
                "billing_address_1" => $request->shipping_address_1,
                "billing_postcode" => $request->shipping_postcode,
                "billing_country" => $request->shipping_country,
                "billing_state" => $request->shipping_state,
                "billing_city" => $request->shipping_city,
                "billing_nif" => $request->shipping_nif,
                "billing_company" => $request->shipping_company,
                "billing_equal_addresses" => $request->equal_addresses === 'on' ? 1 : 0,
            ];

            $data["cart"]->billing = $billing;
        } else {
            if (isset($data["cart"]->shipping)) {
                $billing = json_decode(json_encode($data["cart"]->billing));

                $billing = [
                    "billing_first_name" => $request->billing_first_name,
                    "billing_last_name" => $request->billing_last_name,
                    "billing_phone" => $request->billing_phone,
                    "billing_address_1" => $request->billing_address_1,
                    "billing_postcode" => $request->billing_postcode,
                    "billing_country" => $request->billing_country,
                    "billing_state" => $request->billing_state,
                    "billing_city" => $request->billing_city,
                    "billing_nif" => $request->billing_nif,
                    "billing_company" => $request->billing_company,
                    "billing_equal_addresses" => 0,
                ];
                $data["cart"]->billing = $billing;

                $data["cart"]->equal_addresses = 0;
            }
        }

        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        return $data;
    }

    /**
     * The client shipping address
     *
     */
    public function shipping_address(Request $request, $data)
    {
        $data = $this->controller->base;

        $data["cart"]->equal_addresses = $request->equal_addresses === "on" ? 1 : 0;
        $data["cart"]->privacypolicy = $request->privacy_policy === "on" ? 1 : 0;

        $client = ["billing_email" => $request->email,];
        $data["cart"]->client = $client;

        $shipping = [
            "shipping_first_name" => $request->shipping_first_name,
            "shipping_last_name" => $request->shipping_last_name,
            "shipping_phone" => $request->shipping_phone,
            "shipping_address_1" => $request->shipping_address_1,
            "shipping_postcode" => $request->shipping_postcode,
            "shipping_country" => $request->shipping_country,
            "shipping_state" => $request->shipping_state,
            "shipping_city" => $request->shipping_city,
            "shipping_nif" => $request->shipping_nif,
            "shipping_company" => $request->shipping_company,
            "shipping_observations" => $request->shipping_observations,
            "shipping_equal_addresses" => $request->equal_addresses === "on" ? 1 : 0,
        ];

        $data["cart"]->shipping = $shipping;

        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        return $data;
    }

    /**
     * The process order
     *
     */
    public function next_step(Request $request)
    {
        $data = [];

        $data = $this->shipping_address($request, $data);
        $data = $this->billing_address($request, $data);

        $data = $this->controller->base;
        $data['type_payments'] = json_decode(Http::get("{$data['api']}get_types_payment"), true);

        $management_cost = 0;
        $products = json_encode($data["cart"]->data, true);
        if ($products !== "" && isset($products)) {
            $response = json_decode(Http::post("{$data['api']}management_cost", [
                "products" => $products,
            ]));
            if (isset($response)) {
                $management_cost = $response->management_cost;
            }
        }
        $data["cart"]->managementcosts = 0;

        $user = ($data["user"]);
        if ($user !== null) $data["cart"]->account = $user;

        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        return view("cart.nextstep", $data);
    }

    /**
     * The process order
     *
     */
    public function process(Request $request)
    {
        try {
            $data = $this->controller->base;
            $data["cart"]->registered = 0;

            $user = ($data["user"]);
            if ($user !== null) {
                $data["cart"]->registered = 1;
                $data["cart"]->account = $data["user"];
            }

            $data["cart"]->status = 1;
            $data["cart"]->shipping_method = "";

            // Método de pago
            $paymentMethods = [
                1 => "Cards",
                2 => "Paypal",
                3 => "Tranfer",
                4 => "Cashdelivery"
            ];
            $paymentId = intval($request->payment);
            $payment["payment"] = $paymentMethods[$paymentId] ?? "Unknown";
            if (in_array($paymentId, [1, 2])) {
                $data["cart"]->status = 2; // Pedido pagado
                $data["cart"]->date_paid = now(); // Fecha de pago
            }
            $payment["id"] = $paymentId;
            $data["cart"]->payment = $payment;

            $data["privacypolicy"] = $request->privacy_policy;

            // Guardar carrito en sesión
            $this->controller->set_session_var('CART', json_encode($data["cart"]));
            $cart = json_decode($this->controller->get_session_var("CART"), true);

            // Enviar solicitud para crear orden
            $order_id = Http::asForm()->post("{$data['api']}neworderecommerce", $cart);
            $oid = json_decode($order_id, true);

            if (isset($oid)) {
                // Limpiar el carrito antes de redirigir
                $this->controller->init_cart($request);
                // Redirigir a la página de pedido con el ID de la orden
                return redirect()->route('cart.order', ['order_id' => $oid]);
            } else {
                $data["breadcrumbs"] = [
                    ["name" => "home", "href" => "/"],
                    ["name" => "checkout", "href" => "/checkout"],
                    ["name" => "error", "href" => null]
                ];
                $data["title"] = "Error";
                $data["error"] = [
                    "title" => "Back Checkout",
                    "url" => "/checkout"
                ];

                if ($order_id->status() === 500) return view('500', $data);
                if ($order_id->status() === 404) return view('404', $data);
                return view('404', $data);
            }
        } catch (Throwable $e) {
            $data["breadcrumbs"] = [
                ["name" => "home", "href" => "/"],
                ["name" => "checkout", "href" => "/checkout"],
                ["name" => "error", "href" => null]
            ];
            $data["title"] = "Timeout";
            $data["error"] = [
                "title" => "Back Checkout",
                "url" => "/checkout"
            ];

            return view('404', $data);
        }
    }


    /**
     * The process order
     *
     */
    public function order(Request $request)
    {
        $data = $this->controller->base;
        $country_id = null;

        $order_id = $request->order_id;
        $data["order"] = json_decode(Http::get("{$data['api']}get_order/{$order_id}"), true);
        $payment_method = $data["order"]["payment_method"];

        $data["bank_counts"] = null;
        if (intval($payment_method) === 3) {
            $type_payments = json_decode(Http::get("{$data['api']}get_types_payment"), true);
            $index = array_search(intval($payment_method), array_column($type_payments, 'id'));
            if ($index !== FALSE) $data["bank_counts"] = json_decode($type_payments[$index]["options"], true);
        }

        $data["shipping"] = json_decode(Http::get("{$data['api']}get_shipping_address/{$data["order"]["customers_shipping_id"]}"), true);

        $countries = json_decode(Http::get("{$data['api']}get_countries"));
        $data["country"] = array_filter($countries, function ($object) use ($country_id) {
            return $object->id = $country_id;
        });

        return view('cart.order', $data);
    }

    /**
     * The get delivery forecast
     *
     */
    public function get_delivery_forecast(Request $request)
    {
        echo json_encode($this->delivery_forecast($request, $request->country));
    }

    /**
     * The delivery forecast
     *
     */
    public function delivery_forecast(Request $request, $country, $sku=null, $format="short")
    {
        $data = $this->controller->base;
        $delivery_forecast = null;

        $delivery_forecast = Http::post("{$data["api"]}get_delivery_forecast", [
            "sku" => $sku,
            "country" => $country,
            "format" => $format,
        ]);

        return json_decode($delivery_forecast);
    }

    /**
     * The get shipping zone location.
     *
     */
    public function getShippingZoneLocation($shipping_state)
    {
        $data = $this->controller->base;
        $response = Http::get("{$data['api']}get_shipping_zone_location/{$shipping_state}");
        echo json_encode(json_decode($response));
    }

    /**
     * The get shipping costs
     *
     */
    public function get_shipping_costs(Request $request)
    {
        $data = $this->controller->base;

        $shipping_costs = $this->shipping_costs($request);
        $data["cart"]->gastosenvio = $shipping_costs["shipping_cost"];
        $data["cart"]->shipping->shipping_state = $request->billing_state;
        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        echo json_encode($shipping_costs);
    }

    /**
     * The shipping costs
     *
     */
    public function shipping_costs(Request $request)
    {
        $data = $this->controller->base;

        $billing_country = $request->billing_country;
        $billing_state = $request->billing_state;

        if (isset($data["cart"]->shipping)) {
            if (is_array($data["cart"]->shipping)) {
                if (isset($billing_country))
                    $data["cart"]->shipping[0]->shipping_country = $billing_country;
                else $data["cart"]->shipping[0]->shipping_country = "ES";

                $data["cart"]->shipping[0]->shipping_state = $billing_state;
            } else {
                if (isset($billing_country))
                    $data["cart"]->shipping->shipping_country = $billing_country;
                else $data["cart"]->shipping->shipping_country = "ES";
                $data["cart"]->shipping->shipping_state = $billing_state;
            }
        } else {
            $shipping = [
                "shipping_country" => $billing_country,
                "shipping_state" => $billing_state
            ];

            $data["cart"]->shipping = json_decode(json_encode($shipping));
        }

        $this->controller->set_session_var('CART', json_encode($data["cart"]));

        $data = $this->controller->base;

        $response = [
            "client" => true,
            "shipping" => true,
            "shipping_cost" => 0
        ];

        if (count((array)$data["cart"]->client) == 0) $response["client"] = false;

        $shipping = $data["cart"]->shipping;

        if (isset($shipping)) {
            $json_shipping = json_encode($shipping);
            $json_data = json_encode($data["cart"]->data);
            $shipping_costs = Http::post("{$data['api']}get_shipping_costs", [
                "items" => $json_data,
                "shipping" => $json_shipping
            ]);
            $shipping_costs = floatval(json_decode($shipping_costs));

            $data["cart"]->gastosenvio = $shipping_costs;
            $this->controller->set_session_var('CART', json_encode($data["cart"]));

            $response["shipping_cost"] = $shipping_costs;
        } else {
            $response["shipping"] = false;
            $response["shipping_cost"] = 0;
        }

        return $response;
    }

    /**
     * The apply voucher
     *
     */
    public function apply_voucher(Request $request)
    {
        $data = $this->controller->base;

        $response = json_decode(Http::post("{$data["api"]}apply_voucher", [
            "code" => $request->code,
        ]), true);

        if (isset($response)) {
            $descuentos = 0;
            $cart = $data["cart"];

            if ($response["discount_type"] == 'fixed_cart') {
                $descuentos = $response["amount"];
            } else if ($response["discount_type"] == 'percent') {
                $subtotal = floatval($cart->subtotal);
                $amount = floatval($response["amount"]);
                $descuentos = $subtotal * ($amount / 100);
            }

            $total = floatval($cart->subtotal) + floatval($cart->gastosenvio) - $descuentos;
            $cart->descuentos = $descuentos;
            $cart->total = $total;

            $this->controller->set_session_var('CART', json_encode($cart));
        }

        echo json_encode($response);
    }

    /**
     * The apply Coupon
     *
     */
    public function applyCoupon(Request $request)
    {
        $data = $this->controller->base;
        $user_id = json_decode($_SESSION['user'])->id ?? 0;
        $sessionId = $request->session()->getId();
        $response = json_decode(Http::get("{$data["api"]}coupons/applyCoupon", [
            "code" => $request->code,
            "user_id" => $user_id ?? 0,
            'session_id' => $sessionId,
        ]), true);
        // dd($response);
        if (isset($response['coupon_id'])) {
            session()->put('used_coupon', $response['coupon_id']);
            $descuentos = 0;
            $cart = $data["cart"];

            if ($response["discount_type"] == 'fixed_cart') {
                $descuentos = $response["amount"];
            } else if ($response["discount_type"] == 'percent') {
                $subtotal = floatval($cart->subtotal);
                $amount = floatval($response["amount"]);
                $descuentos = $subtotal * ($amount / 100);
            }

            $total = floatval($cart->subtotal) + floatval($cart->gastosenvio) - $descuentos;
            $cart->descuentos = $descuentos;
            $cart->total = $total;

            $this->controller->set_session_var('CART', json_encode($cart));
        }

        echo json_encode($response);
    }

    /**
     * Trigger Pet TPV Virtual BBVA.
     *
     * @param Illuminate\Http\Response
     */
    public function trigger_pet_tpv_bbva(Request $request)
    {
        $data = $this->controller->base;

        // Respuesta tpv virtual
        $values = json_decode(Http::post("{$data["api"]}tpvirtual_bbva/create", [
            "coin" => $request->coin,
            "language" => $request->language,
            "trans" => "0",
            "urlOKKO" => "{$data["store"]}receive_pet_tpv_bbva?payment={$request->payment}",
            "amount" => doubleval($request->amount),
        ]));

        echo json_encode([
            "url" => $values->url,
            "Ds_SignatureVersion" => $values->version,
            "Ds_MerchantParameters" => $values->params,
            "Ds_Signature" => $values->signature,
        ]);
    }

    /**
     * Receive Pet TPV Virtual BBVA.
     *
     * @param Illuminate\Http\Response
     */
    public function receive_pet_tpv_bbva(Request $request)
    {
        $response = null;
        $values = null;
        $decodec = null;
        $firma = null;

        $data = $this->controller->base;

        if (isset($_POST["Ds_SignatureVersion"])) {
            $values = json_decode(Http::post("{$data["api"]}tpvirtual_bbva/receive", [
                "version" => $_POST["Ds_SignatureVersion"],
                "datos" => $_POST["Ds_MerchantParameters"],
                "signatureRecibida" => $_POST["Ds_Signature"],
            ]));

            $decodec = $values->decodec;
            $firma = $values->firma;

            $response = [
                "firma" => $firma,
                "signature" => $_POST["Ds_Signature"],
                "datos" => $_POST["Ds_MerchantParameters"],
                "status" => ($firma === $_POST["Ds_Signature"]) ? "OK" : "KO",
            ];
        } else {
            if (isset($_GET["Ds_SignatureVersion"])) {
                $values = json_decode(Http::post("{$data["api"]}tpvirtual_bbva/receive", [
                    "version" => $_POST["Ds_SignatureVersion"],
                    "datos" => $_POST["Ds_MerchantParameters"],
                    "signatureRecibida" => $_POST["Ds_Signature"],
                ]));

                $decodec = $values->decodec;
                $firma = $values->firma;

                $response = [
                    "firma" => $firma,
                    "signature" => $_POST["Ds_Signature"],
                    "datos" => $_POST["Ds_MerchantParameters"],
                    "status" => ($firma === $_POST["Ds_Signature"]) ? "OK" : "KO",
                ];
            }
        }

        return $this->process($request);
    }
}
