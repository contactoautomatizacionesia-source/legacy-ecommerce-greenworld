<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use NumberFormatter;
use Illuminate\Support\Facades\Log;

class Controller
{
    public $base = [];
    public $cart = null;

    public function __construct(Request $request = null)
    {
        // El locale ahora lo maneja el middleware
        // Eliminamos la lógica duplicada de aquí
    }

    /**
     * The index.
     *
     */
    public function index(Request $request)
    {
        $this->base["breadcrumbs"] = [];
        $this->set_session_init();

        if (isset($_SESSION["user"])) {
            $this->base["user"] = json_decode($_SESSION["user"]);
        } else {
            $this->base["user"] = null;
        }

        if (isset($_SESSION["CART"])) {
            $subtotal = 0;

            $cart = json_decode($_SESSION["CART"]);
            foreach ($cart->data as $item) {
                $subtotal += $item->quality * $item->precio;
            }
            $cart->subtotal = $subtotal;
            $cart->total = $subtotal;

            $json_cart = json_encode($cart);
            $this->set_session_var("CART", $json_cart);

            $cart = json_decode($_SESSION["CART"]);
            $this->base["cart"] = $cart;
        } else {
            $this->base["cart"] = json_decode($this->init_cart($request));
        }

        if (isset($_SESSION["COIN"])) {
            $this->base['coin'] = $_SESSION["COIN"];
        } else {
            $this->set_session_var("COIN", config("config_page.app_coin"));
            $this->base['coin'] = $_SESSION["COIN"];
        }

        // LOCALE: Ahora viene del middleware, pero mantenemos compatibilidad
        $this->base["locale"] = app()->getLocale();

        $this->base["symbol"] = trim($this->getCurrencySymbol($this->base["coin"], $this->base["locale"]));

        $this->base["store"] = config("config_page.url");
        $this->base["crm"] = config("config_page.app_crm");
        $this->base["api"] = config("config_page.app_api");
        $this->base["size_page"] = config("config_page.app_size_page");

        // Store group
        try {

            $response = Http::timeout(10)->get("{$this->base["api"]}get_controller");

            if ($response->successful()) {

                $data = $response->json();

                $this->base["coupon"] = $data["coupon"] ?? [];
                $this->base["newletter"] = $data["newletter"] ?? [];
                $this->base["options"] = $data["options"] ?? [];
                $this->base["languages"] = $data["languages"] ?? [];
                $this->base["coins"] = $data["coins"] ?? [];
                $this->base["categories"] = $data["categories"] ?? [];

            } else {

                Log::error('CRM API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                $this->base["coupon"] = [];
                $this->base["newletter"] = [];
                $this->base["options"] = [];
                $this->base["languages"] = [];
                $this->base["coins"] = [];
                $this->base["categories"] = [];
            }

        } catch (\Exception $e) {

            Log::error('CRM connection failed', [
                'message' => $e->getMessage()
            ]);

            $this->base["coupon"] = [];
            $this->base["newletter"] = [];
            $this->base["options"] = [];
            $this->base["languages"] = [];
            $this->base["coins"] = [];
            $this->base["categories"] = [];
        }
        // Log::info('CATEGORIES STRUCTURE', $this->base["categories"]);


        try {

            $headerResponse = Http::timeout(10)->get("{$this->base["api"]}get_header_menu");
            $footerResponse = Http::timeout(10)->get("{$this->base["api"]}get_footer_menu");

            $this->base["header"] = $headerResponse->successful()
                ? json_decode($headerResponse->body())
                : [];

            $this->base["footer"] = $footerResponse->successful()
                ? json_decode($footerResponse->body())
                : [];

        } catch (\Exception $e) {

            Log::error('Menu API failed', [
                'message' => $e->getMessage()
            ]);

            $this->base["header"] = [];
            $this->base["footer"] = [];
        }
        $client = null;
    }


    /**
     * The init cart.
     *
     */
    public function init_cart(Request $request)
    {
        $cart = [
            "data" => [],
            "client" => [],
            "registered" => 0,
            "account" => null,
            "shipping" => null,
            "equal_addresses" => 1,
            "billing" => null,
            "payment" => [],
            "country" => 1,
            "subtotal" => 0,
            "gastosenvio" => 0,
            "managementcosts" => 0,
            "descuentos" => 0,
            "portesgratis" => 0,
            "total" => 0,
            "deliveryforecast" => '',
            "privacypolicy" => 0
        ];

        $json_cart = json_encode($cart);
        $this->set_session_var("CART", $json_cart);

        return $json_cart;
    }

    /*** Session
     ***********/

    /**
     * Session Init
     */
    public function set_session_init()
    {
        if (session_status() != PHP_SESSION_ACTIVE) session_start();

        $_SESSION["MAX_SESSION_TIME"] = 3600 * 24;

        if (isset($_SESSION["LAST_ACTIVITY"]) && ((time() - $_SESSION["LAST_ACTIVITY"]) > $_SESSION["MAX_SESSION_TIME"])) {
            $this->set_session_destroy();
            session_start();
            header("Location: /");
        }

        $_SESSION["LAST_ACTIVITY"] = time();

        return session_id();
    }

    /**
     * New Session ID
     */
    public function set_session_id()
    {
        if (session_status() != PHP_SESSION_ACTIVE) session_start();

        $_SESSION["deleted_time"] = time();
        session_start();

        return session_id();
    }

    /**
     * Session ID
     */
    public function get_session_id()
    {
        return session_id();
    }

    /**
     * Session Destroy
     */
    public function set_session_destroy()
    {
        session_destroy();
    }

    /**
     * Set Session Var
     */
    public function set_session_var($name, $value)
    {
        $_SESSION[$name] = $value;
    }

    /**
     * Get Session Var
     */
    public function get_session_var($name)
    {
        return $_SESSION[$name];
    }

    function getCurrencySymbol($currency = 'EUR', $locale = 'es'): string
    {
        $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
        $symbol = $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
        $formatted = $formatter->formatCurrency(0, $currency);
        preg_match('/[^\d\s,\.0]+/', $formatted, $matches);

        return trim($matches[0]) ?? trim($symbol);
    }
}
