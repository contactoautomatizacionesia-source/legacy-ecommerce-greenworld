<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    private $controller = null;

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
     * Show the application dashboard.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = $this->controller->base;

        $data["total_products"] = 0;
        $data["customer_satisfaction"] = 236;

        // Clave de caché única basada en los endpoints que estamos consultando
        $cacheKey = 'home_page_data_' . md5($data["api"]);
        $cacheTTL = 60; // Tiempo en minutos para mantener el caché

        // Intentar obtener datos desde la caché
        if (Cache::has($cacheKey)) {
            $cachedData = Cache::get($cacheKey);
            return view('home.index', $cachedData);
        }

        try {
            // Llamadas HTTP en paralelo con timeout ajustado
            $responses = Http::withOptions(['timeout' => 3])
                ->pool(fn($pool) => [
                    $pool->as('home')->get("{$data["api"]}get_home"),
                    $pool->as('banner')->get("{$data["api"]}get_config_banner"),
                    $pool->as('featured')->get("{$data["api"]}get_config_featured"),
                    $pool->as('selections')->get("{$data["api"]}get_selections"),
                    $pool->as('blogs')->get("{$data["api"]}get_blogs"),
                    $pool->as('brands')->get("{$data["api"]}get_config_featured_brands"),
                ]);

            // Array auxiliar para almacenar los datos procesados
            $payload = [];

            // Verificar respuestas y asignar datos
            foreach ($responses as $key => $response) {
                if ($response instanceof \Throwable) {
                    Log::warning("API connection failed for {$key}: " . $response->getMessage());
                    $payload[$key] = [];
                    continue;
                }
                if (!$response->successful()) {
                    Log::warning("API request failed for {$key}: " . $response->status());
                    $payload[$key] = [];
                    continue;
                }
                // Decodificar como objetos (sin true) para mantener compatibilidad con vistas existentes
                $payload[$key] = json_decode($response->body()) ?? [];
            }

            // Decodificación y asignación de datos
            $data["total_products"] = $payload['home']->max ?? 0;
            $data["config_banner"] = $payload['banner'] ?? [];

            // Decodificar el string JSON de images si existe
            $data["images_banner"] = !empty($data["config_banner"]) && isset($data["config_banner"]->images) ? json_decode($data["config_banner"]->images, true) : [];
            $data["config_featured"] = $payload['featured'] ?? [];
            $data["selections"] = $payload['selections'] ?? [];
            // Convertir la respuesta de blogs en objeto, asegurando estructura esperada
            $blogsResponse = $payload['blogs'] ?? null;

            // Si viene como array, lo convertimos en objeto
            if (is_array($blogsResponse)) {
                $blogsResponse = json_decode(json_encode($blogsResponse));
            }

            // Si no tiene la propiedad data, la agregamos vacía
            if (!isset($blogsResponse->data)) {
                $blogsResponse = (object)['data' => []];
            }

            $data["blogs"] = $blogsResponse;

            $data["featured_brands"] = $payload['brands'] ?? [];

            // Colores pastel (generados una sola vez y almacenados en caché)
            $data["pastel_popsicles"] = Cache::remember('pastel_colors', 1440, function () {
                $pastel_popsicles = [];
                for ($i = 1; $i <= 20; $i++) {
                    foreach (["#E4BCD4", "#F4D9EC", "#ECDFDB", "#C6E1F1", "#B5C5D7"] as $color) {
                        $pastel_popsicles[] = $color;
                    }
                }
                return $pastel_popsicles;
            });

            // Añadir variables adicionales para resolver errores como $locale y $crm
            $data["locale"] = app()->getLocale();
            $data["crm"] = config("config_page.app_crm");

            // Guardar en caché todos los datos procesados
            Cache::put($cacheKey, $data, $cacheTTL);

            return view('home.index', $data);
        } catch (\Exception $e) {
            Log::error('Error loading homepage: ' . $e->getMessage());

            // Si hay un caché antiguo, lo usamos como fallback en caso de error
            if (Cache::has($cacheKey)) {
                return view('home.index', Cache::get($cacheKey));
            }

            // Si no hay caché y falló todo, cargamos una versión mínima
            $data["error_loading"] = true;
            $data["locale"] = app()->getLocale();
            $data["crm"] = config("config_page.app_crm");
            return view('home.index', $data);
        }
    }

    /**
     * Show the application about.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function about(Request $request)
    {
        $data = $this->controller->base;

        $breadcrumbs = ([
            ["name" => "home", "href" => "/"],
            ["name" => "about us", "href" => null]
        ]);
        $data["breadcrumbs"] = ($breadcrumbs);
        $data["title"] = "About Us";

        return view('about.about', $data);
    }

    /**
     * Show the application contact.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function contact(Request $request)
    {
        $data = $this->controller->base;

        $breadcrumbs = ([
            ["name" => "home", "href" => "/"],
            ["name" => "contact page", "href" => null]
        ]);
        $data["breadcrumbs"] = ($breadcrumbs);
        $data["title"] = "Get in Touch";

        return view('contact.contact', $data);
    }

    /**
     * Send contact form data.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_contact(Request $request)
    {
        $data = $this->controller->base;

        $contact = Http::connectTimeout(60)->post("{$data["api"]}send_contact", [
            "type_contact" => $request->type_contact,
            "first_name" => $request->first_name,
            "last_name" => $request->last_name,
            "email" => $request->email,
            "phone" => $request->phone,
            "delivery_problem" => isset($request->delivery_problem) ? ($request->delivery_problem === "on" ? 1 : 0) : "",
            "customer_service" => isset($request->customer_service) ? ($request->customer_service === "on" ? 1 : 0) : "",
            "others_service" => isset($request->others_service) ? ($request->others_service === "on" ? 1 : 0) : "",
            "message" => $request->message,
            "privacy_policy" => isset($request->privacy_policy) ? ($request->privacy_policy === "on" ? 1 : 0) : ""
        ]);

        $result = json_decode($contact);

        return redirect('contact')->with([
            'notif_toolbar_status' => $result->status == true ? 'alert-success' : 'alert-error',
            'notif_toolbar_text' => $result->message ?? 'An error occurred while sending your message.'
        ]);
    }

    /**
     * Send subscriber data.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_subscriber(Request $request)
    {
        $data = $this->controller->base;

        $response = Http::connectTimeout(60)->post("{$data["api"]}send_subscriber", [
            "type_contact" => $request->type_contact,
            "email" => $request->email,
            "name" => $request->name,
            "privacy_policy" => $request->privacy_policy
        ]);

        $data = json_decode($response, true);

        return json_encode($data);
    }

    /**
     * Accept cookies policy.
     */
    public function policies_cookies()
    {
        if (isset($_REQUEST['policies_cookies'])) {
            $caducidad = time() + (60 * 60 * 24 * 365);
            setcookie("policies", "1", $caducidad);
        }

        return redirect()->route('home');
    }

    /**
     * Delete cookies policy.
     */
    public function delete_policies()
    {
        setcookie("policies", "", time() - 1);

        return redirect()->route('home');
    }

    /**
     * Show help page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function help(Request $request)
    {
        $data = $this->controller->base;
        return view('other.help', $data);
    }

    /**
     * Show returns and refunds page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function returns_refunds(Request $request)
    {
        $data = $this->controller->base;

        $data["title"] = "returns and refunds";
        $data["document"] = "Condiciones generales de uso y venta";

        return view('other.returnsRefunds', $data);
    }

    /**
     * Send stock notification.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_notification_stock(Request $request)
    {
        $data = $this->controller->base;

        $response = Http::connectTimeout(60)->post("{$data["api"]}send_notification_stock", [
            "id" => $request->id,
            "type_contact" => $request->type_contact,
            "email" => $request->email,
            "sku" => $request->sku,
            "variations_id" => $request->variations_id,
            "privacy_policy" => $request->privacy_policy,
        ]);

        $data = json_decode($response, true);

        return json_encode($data);
    }

    /**
     * Add stock notification.
     *
     * @return \Illuminate\Http\Response
     */
    public function add_notification_stock(Request $request)
    {
        $data = $this->controller->base;

        $response = Http::connectTimeout(60)->post("{$data["api"]}add_notification_stock", [
            "id" => $request->id,
            "type_contact" => $request->type_contact,
            "email" => $request->email,
            "sku" => $request->sku,
            "variations_id" => $request->variations_id,
            "privacy_policy" => $request->privacy_policy
        ]);

        $data = json_decode($response, true);

        return response()->json($data);
    }

    /**
     * Show policies pages (cookies, privacy, legal notice).
     */
    public function policies_(Request $request)
    {
        $title = "";
        $document = "";

        $data = $this->controller->base;

        if ($request->type === "cookies_policy") {
            $title = "Cookies policy";
            $document = "Politicas_de_cookies";
        }

        if ($request->type === "privacy_policy") {
            $title = "Privacy Policy";
            $document = "Politicas_de_privacidad";
        }

        if ($request->type === "legal_notice_conditions_use") {
            $title = "Legal notice and conditions of use";
            $document = "Aviso_legal";
        }

        $data["title"] = $title;
        $data["document"] = $document;

        $breadcrumbs = ([
            ["name" => "home", "href" => "/"],
            ["name" => $title, "href" => null]
        ]);

        $data["breadcrumbs"] = ($breadcrumbs);

        return view('other.policies', $data);
    }

    /**
     * Show custom pages.
     */
    public function pages(Request $request)
    {
        $data = $this->controller->base;
        $page = json_decode(Http::get("{$data["api"]}get_page/{$request->page}"));

        $data["title"] = $page->title;
        $data["page"] = view('other.page', ['body' => $page->body])->render();

        $breadcrumbs = ([
            ["name" => "home", "href" => "/"],
            ["name" => "pages/{$data["title"]}", "href" => null]
        ]);

        $data["breadcrumbs"] = ($breadcrumbs);

        return view('other.pages', $data);
    }
}
