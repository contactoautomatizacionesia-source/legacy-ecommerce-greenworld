<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
class ShopGridController extends Controller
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
     * Show the application shop grid.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // 1. Inicialización y limpieza de parámetros MEJORADA.
        $criteria = $request->criteria ?? " ";
        $precios = ($request->min_price === null && $request->max_price === null)
            ? "0"
            : $request->min_price . "-" . $request->max_price;
        $brand = $request->brand ?? " ";
        $attribute = $request->attribute ?? " ";
        // CÓDIGO CORREGIDO: Manejar el caso especial de `category_id = "*"`
        $data = $this->controller->base;
        $category_id = urldecode($request->category_id);
        if ($category_id === '*') {
            $data["category_slug"] = '';
            $category_name = 'Todos los Productos';
        } else {
            $response = Http::get("{$data['api']}get_category_slug/{$category_id}");
            $category = json_decode($response->body(), false);
            if ($response->successful() && isset($category->name)) {
                $category_name = urldecode($category->name);
                $data["category_slug"] = $category->slug ?? '';
                $category_id = $category_name; // Reemplazar con el nombre para consistencia
            } else {
                $category_name = $category_id;
                $data["category_slug"] = '';
                Log::warning("La API no devolvió una categoría válida para el ID: {$category_id}. Respuesta: " . $response->body());
            }
        }
        if ($request->has('criteria')) {
            // MEJORA: Normalización más robusta de criterios de búsqueda
            $criteria = trim($criteria);
            // Decodificar primero si viene codificado
            $criteria = urldecode($criteria);
            // Normalizar espacios múltiples
            $criteria = preg_replace('/\s+/', ' ', $criteria);
            // Limpiar caracteres problemáticos pero mantener los importantes
            $criteria = preg_replace('/[^\p{L}\p{N}\s\-_%()]/u', '', $criteria);
        }
        // DEBUG: Agregar log para ver qué se está buscando
        Log::info('Criterio de búsqueda procesado: ' . $criteria);
        // 2. Construimos una clave de caché más granular
        $cacheKey = 'shop_grid_cat_' . md5($category_id) . '_' .
            md5($criteria . $precios . $brand . $attribute .
                ($request->page ?? '1') .
                ($request->description ?? '') .
                ($request->body ?? ''));
        // 3. Tiempo de caché más corto para contenido dinámico
        $cacheDuration = now()->addMinutes(15);
        // 4. Recuperar del caché (mantener lógica existente)
        if (Cache::has($cacheKey) && !$request->has('force_refresh')) {
            $data = Cache::get($cacheKey);
            return view('shop-grid.index', $data);
        }
        // 5. Procesar datos desde cero
        $catCacheKey = 'category_info_' . md5($category_id);
        $categoryInfo = Cache::remember($catCacheKey, now()->addHours(6), function () use ($data, $category_id, $request) {
            return $this->getCategoryInfo($data, $category_id, $request->description ?? '', $request->body ?? '');
        });
        $data = array_merge($data, $categoryInfo);
        // Ajuste para mostrar nombre amigable en caso de '*'
        if ($category_id === '*') {
            $data["category_name"] = 'Todos los Productos';
        }
        $level = $categoryInfo['level'];
        $level_cat = $categoryInfo['level_cat'];
        $categories = $this->controller->base["categories"]; // todas las categorías cargadas desde la API
        $currentCategoryId = $categoryInfo["category_id"] ?? null;
        if ($currentCategoryId) {
            $breadcrumbs = $this->buildCategoryPath($categories, $currentCategoryId);
            array_unshift($breadcrumbs, ["name" => config('config.app_name', 'Verdeyvida'), "href" => "/"]);
            $data["breadcrumbs"] = $breadcrumbs;
        } else {
            // Para el caso de '*'
            $data["breadcrumbs"] = [["name" => config('config.app_name', 'Verdeyvida'), "href" => "/"]];
            if ($category_id === '*') {
                $data["breadcrumbs"][] = ["name" => "Todos los Productos", "href" => null];
            }
        }
        // 6. Cliente HTTP optimizado
        $client = new Client([
            "base_uri" => $data["api"],
            "timeout" => 10.0,
            "connect_timeout" => 5.0,
            "http_errors" => false,
        ]);
        // 7. Solicitudes en paralelo
        $promises = [
            'bestSelling' => $client->requestAsync("GET", "get_best_selling/8")
        ];
        // MEJORA: Preparar endpoint con mejor manejo de codificación
        $gridProductsEndpoint = $this->buildGridProductsEndpoint(
            $data['api'],
            $data['category_id'],
            $data['size_page'],
            $request->has('criteria') ? $this->sanitizeCriteriaForUrl($criteria) : $criteria,
            $precios,
            $level_cat,
            $brand,
            $attribute,
            $request->page ?? null
        );
        // DEBUG: Log del endpoint construido
        Log::info('Endpoint construido: ' . $gridProductsEndpoint);
        $promises['shopGridProducts'] = $client->requestAsync("GET", $gridProductsEndpoint);
        // Solicitudes para categorías
        if ($level_cat === 3 && isset($data['category_parent_id'])) {
            $promises['totalCategories'] = $client->requestAsync(
                "GET",
                "get_total_categories/2/{$data['category_parent_id']}"
            );
        } else {
            $cat_id_for_total = $data["category_id"] === "*" ? 0 : $data["category_id"];
            $level_for_total = $data["category_id"] === "*" ? 0 : $level_cat;
            $promises['totalCategories'] = $client->requestAsync(
                "GET",
                "get_total_categories/{$level_for_total}/" . urlencode($cat_id_for_total)
            );
        }
        // Categorías agrupadas
        $promises['categoriesGroup'] = $client->requestAsync(
            "GET",
            "get_categories_group/{$data["category_id"]}/{$level_cat}"
        );
        // 8. Resolver todas las promesas juntas
        try {
            $results = Utils::settle($promises)->wait();
            // Procesar resultados básicos
            $data["bestSelling"] = json_decode($results['bestSelling']['value']->getBody());
            $shopGridProducts = json_decode($results['shopGridProducts']['value']->getBody());
            $data["shopGridProducts"] = $shopGridProducts;
            $data["categoriesGroup"] = json_decode($results['categoriesGroup']['value']->getBody());
            $data["totalCategories"] = json_decode($results['totalCategories']['value']->getBody());
            // 9. Segunda ronda de solicitudes basadas en los resultados obtenidos
            $secondRoundPromises = [
                'brands' => $client->requestAsync("GET", "{$data['api']}get_brands"),
                'attributes' => $client->requestAsync("GET", "{$data['api']}get_attributes_search")
            ];
            // Determinar sub_categories basado en productos
            if (
                isset($shopGridProducts) &&
                (
                    // Si es un array no vacío
                    (is_array($shopGridProducts) && !empty($shopGridProducts)) ||
                    // Si es un objeto con data
                    (is_object($shopGridProducts) && isset($shopGridProducts->data)) ||
                    // Si es un objeto con total > 0
                    (is_object($shopGridProducts) && isset($shopGridProducts->total) && $shopGridProducts->total > 0)
                )
            ) {
                // Para productos en formato de array
                if ($level_cat === 0 && is_array($shopGridProducts) && !empty($shopGridProducts)) {
                    $catId = $shopGridProducts[0]->cat_id ?? null;
                    if ($catId) {
                        $secondRoundPromises['sub_categories'] = $client->requestAsync(
                            "GET",
                            "get_categories_tree/{$catId}/{$level}"
                        );
                        // Mantener la categoría original seleccionada por el usuario
                        if (!isset($data["category_name"]) || $data["category_name"] == "*") {
                            $data["category_name"] = $category_id;
                        }
                    }
                }
                // Para productos en formato de objeto paginado
                else if (is_object($shopGridProducts) && isset($shopGridProducts->data) && isset($shopGridProducts->total) && $shopGridProducts->total > 0) {
                    if (is_array($shopGridProducts->data) && !empty($shopGridProducts->data)) {
                        $catId = $shopGridProducts->data[0]->cat_id ?? null;
                        if ($catId) {
                            $secondRoundPromises['sub_categories'] = $client->requestAsync(
                                "GET",
                                "get_categories_tree/{$catId}/{$level}"
                            );
                            // Mantener la categoría original seleccionada por el usuario
                            if (!isset($data["category_name"]) || $data["category_name"] == "*") {
                                $data["category_name"] = $category_id;
                            }
                        }
                    } else if (is_object($shopGridProducts->data)) {
                        $catId = $shopGridProducts->data->cat_id ?? null;
                        if ($catId) {
                            $secondRoundPromises['sub_categories'] = $client->requestAsync(
                                "GET",
                                "get_categories_tree/{$catId}/{$level}"
                            );
                            // Mantener la categoría original seleccionada por el usuario
                            if (!isset($data["category_name"]) || $data["category_name"] == "*") {
                                $data["category_name"] = $category_id;
                            }
                        }
                    }
                } else {
                    $secondRoundPromises['sub_categories'] = $client->requestAsync(
                        "GET",
                        "get_categories_tree/{$data["category_id"]}/{$level}"
                    );
                }
                // Árbol de categorías
                if ($level_cat === 0 && is_array($shopGridProducts) && !empty($shopGridProducts) && isset($shopGridProducts[0]->cat1_id)) {
                    $secondRoundPromises['categories_build_tree'] = $client->requestAsync(
                        "GET",
                        "get_categories_build_tree/{$shopGridProducts[0]->cat1_id}"
                    );
                } else if ($level_cat === 0 && is_object($shopGridProducts) && isset($shopGridProducts->data)) {
                    if (is_array($shopGridProducts->data) && !empty($shopGridProducts->data) && isset($shopGridProducts->data[0]->cat1_id)) {
                        $secondRoundPromises['categories_build_tree'] = $client->requestAsync(
                            "GET",
                            "get_categories_build_tree/{$shopGridProducts->data[0]->cat1_id}"
                        );
                    } else if (is_object($shopGridProducts->data) && isset($shopGridProducts->data->cat1_id)) {
                        $secondRoundPromises['categories_build_tree'] = $client->requestAsync(
                            "GET",
                            "get_categories_build_tree/{$shopGridProducts->data->cat1_id}"
                        );
                    }
                } elseif (($level_cat === 2 || $level_cat === 3) && isset($data['category_parent_old_id'])) {
                    $secondRoundPromises['categories_build_tree'] = $client->requestAsync(
                        "GET",
                        "get_categories_build_tree/{$data['category_parent_old_id']}"
                    );
                }
            }
            // 10. Resolver segunda ronda
            $secondResults = Utils::settle($secondRoundPromises)->wait();
            // Procesar resultados
            $data["brands"] = json_decode($secondResults['brands']['value']->getBody());
            $data["attributes"] = json_decode($secondResults['attributes']['value']->getBody());
            if (isset($secondResults['sub_categories']['value'])) {
                $data["sub_categories"] = json_decode($secondResults['sub_categories']['value']->getBody(), true);
            } else {
                $data["sub_categories"] = [];
            }
            if (isset($secondResults['categories_build_tree']['value'])) {
                $data["categories_build_tree"] = json_decode($secondResults['categories_build_tree']['value']->getBody());
            } else {
                $data["categories_build_tree"] = [];
            }
            // Añadir metadatos
            $data["level"] = $level;
            $data["level_cat"] = $level_cat;
            $data["criteria"] = $criteria;
            $data["title"] = "{$data["category_name"]}";
            // 12. Guardar en caché solo si tenemos productos
            if (
                isset($shopGridProducts) &&
                (
                    // Si es un array y no está vacío
                    (is_array($shopGridProducts) && !empty($shopGridProducts)) ||
                    // Si es un objeto con propiedad total
                    (is_object($shopGridProducts) && isset($shopGridProducts->total) && $shopGridProducts->total > 0) ||
                    // Si es un objeto con propiedad data que es un array no vacío
                    (is_object($shopGridProducts) && isset($shopGridProducts->data) && is_array($shopGridProducts->data) && !empty($shopGridProducts->data)) ||
                    // Si es un objeto con propiedad data que es un objeto
                    (is_object($shopGridProducts) && isset($shopGridProducts->data) && is_object($shopGridProducts->data))
                )
            ) {
                Cache::put($cacheKey, $data, $cacheDuration);
            }
            return view('shop-grid.index', $data);
        } catch (\Exception $e) {
            // 13. Manejo de errores para evitar caídas totales
            Log::error('Error en shop-grid: ' . $e->getMessage());
            // Si hay un error, intentamos recuperar los datos del caché
            // aunque sea antigua, o volvemos con datos mínimos
            if (Cache::has($cacheKey)) {
                return view('shop-grid.index', Cache::get($cacheKey));
            }
            // Datos mínimos para mostrar algo en vez de un error total
            $data["shopGridProducts"] = [];
            $data["category_name"] = $category_id;
            // Generar breadcrumbs con la categoría seleccionada usando buildCategoryPath
            $categories = $this->controller->base["categories"] ?? [];
            $currentCategoryId = $data["category_id"] ?? null;
            if ($currentCategoryId && $currentCategoryId !== '*') {
                $breadcrumbs = $this->buildCategoryPath($categories, $currentCategoryId);
                array_unshift($breadcrumbs, ["name" => config('config.app_name', 'Verdeyvida'), "href" => "/"]);
            } else {
                $breadcrumbs = [["name" => config('config.app_name', 'Verdeyvida'), "href" => "/"]];
                if ($currentCategoryId === '*') {
                    $breadcrumbs[] = ["name" => "Todos los Productos", "href" => null];
                }
            }
            $data["breadcrumbs"] = $breadcrumbs;
            $data["title"] = $category_id;
            return view('shop-grid.index', $data);
        }
    }
    /**
     * NUEVA FUNCIÓN HELPER: Sanitizar criterios para URL
     */
    private function sanitizeCriteriaForUrl($criteria)
    {
        // Si está vacío o es solo espacios, devolver algo neutral
        if (empty(trim($criteria))) {
            return '';
        }
        // Limpiar y preparar para URL
        $sanitized = trim($criteria);
        // Reemplazar caracteres problemáticos
        $replacements = [
            '%' => 'porciento',
            '–' => '-', // guión largo
            '—' => '-', // guión muy largo
            '"' => '', // comillas
            '"' => '', // comillas curvas
            '"' => '', // comillas curvas
        ];
        $sanitized = str_replace(array_keys($replacements), array_values($replacements), $sanitized);
        // Codificar para URL manteniendo algunos caracteres importantes
        $sanitized = rawurlencode($sanitized);
        return $sanitized;
    }
    /**
     * Obtiene la información de la categoría de manera optimizada
     */
    private function getCategoryInfo($data, $category_id, $description = '', $body = '')
    {
        // Para el caso especial de categoría "*"
        if ($category_id == "*") {
            return [
                'level' => 3,
                'level_cat' => 0,
                'category_id' => $category_id,
                'category_name' => $category_id,
                'category_description' => $description,
                'category_body' => $body,
            ];
        }
        // Estructura base de resultado
        $result = [
            'level' => 3,
            'level_cat' => 0,
            'category_id' => $category_id,
            'category_name' => $category_id,
            'category_description' => $description,
            'category_body' => $body,
        ];
        // Usar colecciones para búsquedas más eficientes
        $categories = collect($data["categories"]);
        // Buscar categoría de primer nivel
        $categoryFound = $categories->firstWhere('name', $category_id);
        if ($categoryFound) {
            $result['category_id'] = strval($categoryFound["id"]);
            $result['category_name'] = strval($categoryFound["name"]);
            $result['category_description'] = strval($categoryFound["description"] ?? '');
            $result['category_body'] = strval($categoryFound["body"] ?? '');
            $result['level'] = 2;
            $result['level_cat'] = 1;
            return $result;
        }
        // Buscar en categorías de segundo nivel (más eficiente)
        foreach ($categories as $topCategory) {
            if (!isset($topCategory["children"])) continue;
            $children = collect($topCategory["children"]);
            $childFound = $children->firstWhere('name', $category_id);
            if ($childFound) {
                $result['category_parent_old_id'] = strval($topCategory["parent_id"] ?? $topCategory["id"]);
                $result['category_parent_id'] = strval($topCategory["id"]);
                $result['category_id'] = strval($childFound["id"]);
                $result['category_name'] = strval($childFound["name"]);
                $result['category_description'] = strval($childFound["description"] ?? '');
                $result['category_body'] = strval($childFound["body"] ?? '');
                $result['level'] = 2;
                $result['level_cat'] = 2;
                return $result;
            }
            // Buscar en categorías de tercer nivel
            foreach ($children as $midCategory) {
                if (!isset($midCategory["children"])) continue;
                $subChildren = collect($midCategory["children"]);
                $subChildFound = $subChildren->firstWhere('name', $category_id);
                if ($subChildFound) {
                    $result['category_parent_old_id'] = strval($midCategory["parent_id"] ?? $midCategory["id"]);
                    $result['category_parent_id'] = strval($midCategory["id"]);
                    $result['category_id'] = strval($subChildFound["id"]);
                    $result['category_name'] = strval($subChildFound["name"]);
                    $result['category_description'] = strval($subChildFound["description"] ?? '');
                    $result['category_body'] = strval($subChildFound["body"] ?? '');
                    $result['level'] = 1;
                    $result['level_cat'] = 3;
                    return $result;
                }
            }
        }
        return $result;
    }
    /**
     * Construye el endpoint para la solicitud de productos
     */
    private function buildGridProductsEndpoint($api, $category_id, $size_page, $criteria, $precios, $level_cat, $brand, $attribute, $page = null)
    {
        $endpoint = "{$api}get_shop_grid_products/{$category_id}/{$size_page}/{$criteria}/{$precios}/{$level_cat}/{$brand}/{$attribute}";
        if ($page !== null) {
            $endpoint .= "?page={$page}";
        }
        return $endpoint;
    }
    private function buildCategoryHierarchy($categoryId, $allCategories)
    {
        $path = [];
        // función recursiva para buscar categoría y construir la jerarquía
        $findPath = function ($categories, $targetId, $trail = []) use (&$findPath, &$path) {
            foreach ($categories as $cat) {
                $newTrail = array_merge($trail, [[
                    'id' => $cat['id'],
                    'name' => $cat['name'],
                    'slug' => $cat['slug'] ?? null,
                ]]);
                if ($cat['id'] == $targetId) {
                    $path = $newTrail;
                    return true;
                }
                if (isset($cat['children']) && is_array($cat['children'])) {
                    if ($findPath($cat['children'], $targetId, $newTrail)) {
                        return true;
                    }
                }
            }
            return false;
        };
        $findPath($allCategories, $categoryId);
        return $path;
    }
    /**
     * Genera los breadcrumbs basados en los productos y la categoría seleccionada
     */
    private function generateBreadcrumbs($shopGridProducts, $level_cat, $selected_category = null)
    {
        // Inicio del breadcrumb
        $breadcrumbs = [];
        $home = config('config.app_name', 'Verdeyvida');
        $bread_crumbs = [
            ["name" => $home, "href" => "/"],
        ];
        // Todas las categorías cargadas del controlador base
        $allCategories = $this->controller->base['categories'] ?? [];
        // Si tenemos una categoría seleccionada, reconstruimos la jerarquía localmente
        if (!empty($selected_category)) {
            $categoryObj = collect($allCategories)->firstWhere('name', $selected_category);
            if ($categoryObj) {
                // reconstruir jerarquía padre -> hijo
                $hierarchy = $this->buildCategoryHierarchy($categoryObj['id'], $allCategories);
                foreach ($hierarchy as $cat) {
                    $breadcrumbs[] = [
                        'name' => $cat['name'],
                        'href' => route('shop_grid.index', ['category_id' => $cat['slug']])
                    ];
                }
            } else {
                // fallback: solo la categoría seleccionada
                $breadcrumbs[] = [
                    'name' => ucfirst(str_replace('-', ' ', $selected_category)),
                    'href' => null
                ];
            }
        }
        // Si no hay productos, devolvemos la jerarquía sin intentar nada más
        if (
            empty($shopGridProducts) ||
            (is_object($shopGridProducts) && (!isset($shopGridProducts->data) || empty($shopGridProducts->data))) ||
            (is_object($shopGridProducts) && isset($shopGridProducts->total) && $shopGridProducts->total == 0)
        ) {
            return array_merge($bread_crumbs, $breadcrumbs);
        }
        // Si sí hay productos, construimos breadcrumbs a partir del primer producto
        $product = null;
        if (is_array($shopGridProducts) && !empty($shopGridProducts)) {
            $product = $shopGridProducts[0];
        } elseif (is_object($shopGridProducts) && isset($shopGridProducts->data)) {
            $product = is_array($shopGridProducts->data) && !empty($shopGridProducts->data)
                ? $shopGridProducts->data[0]
                : (is_object($shopGridProducts->data) ? $shopGridProducts->data : null);
        }
        if ($product) {
            // Agregar jerarquía de nombres (cat1_name, cat2_name, cat_name)
            foreach (['cat1_name', 'cat2_name', 'cat_name'] as $catField) {
                if (!empty($product->$catField)) {
                    $breadcrumbs[] = [
                        'name' => $product->$catField,
                        'href' => route('shop_grid.index', ['category_id' => $product->$catField])
                    ];
                }
            }
        }
        // Evitar duplicados
        $unique = [];
        $final = [];
        foreach ($breadcrumbs as $b) {
            $key = strtolower($b['name']);
            if (!isset($unique[$key])) {
                $unique[$key] = true;
                $final[] = $b;
            }
        }
        return array_merge($bread_crumbs, $final);
    }
    private function buildCategoryPath($categories, $currentCategoryId)
    {
        // 1. Crear un mapa con todas las categorías (id => categoría)
        $map = [];
        $flattenCategories = function ($cats) use (&$flattenCategories, &$map) {
            foreach ($cats as $cat) {
                $map[$cat['id']] = [
                    'id' => $cat['id'],
                    'name' => $cat['name'],
                    'slug' => $cat['slug'] ?? null,
                    'parent_id' => $cat['parent_id'] ?? null,
                ];
                if (isset($cat['children']) && is_array($cat['children'])) {
                    $flattenCategories($cat['children']);
                }
            }
        };
        $flattenCategories($categories);
        // 2. Validar que exista la categoría actual
        if (!isset($map[$currentCategoryId])) {
            Log::warning("⚠️ buildCategoryPath: categoría ID {$currentCategoryId} no encontrada en el mapa");
            return [];
        }
        // 3. Construir la jerarquía desde la raíz hasta la categoría actual
        $path = [];
        $current = $map[$currentCategoryId];
        // Subimos hasta que no haya más parent_id
        while ($current) {
            // Insertamos al INICIO del array (padre → hijo)
            array_unshift($path, [
                "name" => $current['name'],
                "href" => route('shop_grid.index', ['category_id' => $current['name']])
            ]);
            if (!empty($current['parent_id']) && isset($map[$current['parent_id']])) {
                $current = $map[$current['parent_id']];
            } else {
                break;
            }
        }
        // 4. Devolver en orden raíz → hijo
        return $path;
    }
    /**
     * Show the application shop grid.
     *
     */
    public function size_page(Request $request)
    {
        return redirect()->route('shop-grid.index', [
            "category_id" => $request->category_id
        ]);
    }
}