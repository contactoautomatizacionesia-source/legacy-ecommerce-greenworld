<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\UserAddress;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserController extends Controller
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
     * Show the application acount.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $data = $this->controller->base;

        $breadcrumbs = json_encode([
            ["name" => "home", "href" => "/"],
            ["name" => "account", "href" => null]
        ]);

        $data["breadcrumbs"] = json_decode($breadcrumbs, true);
        $data["title"] = "Account";

        return view('user.index', $data);
    }

    /**
     * Sign in the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function signin(Request $request)
    {
        $data = $this->controller->base;
        return view('user.signin', $data);
    }

    /**
     * Sign up the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function signup(Request $request)
    {
        $data = $this->controller->base;
        return view('user.signup', $data);
    }

    /**
     * Sign up the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        $data = $this->controller->base;
        $code = (string)Str::uuid();

        $account = Account::create([
            "firts_name" => $request->firts_name,
            "last_name" => $request->last_name,
            "telephone" => $request->telephone,
            "user" => $request->user,
            "email" => $request->email,
            "password" => md5($request->password),
            "code" => $code,
            "newsletter" => 0,
        ]);

        $accountArr = $account->toArray();
        Log::info('User created', $accountArr);

        // Solo enviar los datos, no crear de nuevo en la API
        $response = json_decode(Http::post("{$data['api']}send_user_register", [
            "data" => $accountArr
        ]));

        $data["alert"] = "✅ Registro enviado.\nTe hemos mandado un correo para confirmar tu cuenta. Abre el email y pulsa CONFIRMAR.\nSi no llega en 2–3 minutos, revisa Spam o solicita reenviar.";
        return view('user.signin', $data);
    }

    /**
     * Show the application whish list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function whishlist(Request $request)
    {
        $data = $this->controller->base;

        $breadcrumbs = ([
            ["name" => "home", "href" => "/"],
            ["name" => "user", "href" => "/acount"],
            ["name" => "whish list", "href" => null]
        ]);
        $data["breadcrumbs"] = ($breadcrumbs);
        $data["title"] = "Shish List";

        return view('user.whishlist', $data);
    }

    /**
     * Forgot count the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function forgot(Request $request)
    {
        $data = $this->controller->base;
        return view('user.forgot', $data);
    }

    /**
     * Forgot count the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function restore_password(Request $request)
    {
        $data = $this->controller->base;

        $account = Account::where("email", $request->email)->first();
        if (isset($account)) {
            $response = json_decode(Http::post("{$data['api']}send_restore_password", [
                "code" => $account->code,
                "email" => $request->email
            ]));
            $data["alert"] = "Email enviado satisfactoriamente!";
        } else {
            $data["alert"] = "A ocurrido un error intentelo nuevamente!";
        }

        return view('user.forgot', $data);
    }

    /**
     * Confirm restore password count the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function confirm_restore_password($code)
    {
        $data = $this->controller->base;

        $account = Account::where("code", $code)->first();
        if (isset($account)) {
            $data["code"] = $code;
            return view('user.restore_password', $data);
        } else {
            return view('505', $data);
        }
    }

    /**
     * Update password count the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update_password(Request $request)
    {
        $account = Account::where("code", $request->code)->first();
        $account->password = md5($request->password);
        $account->save();

        return redirect("/signin");
    }

    /**
     * Login the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $credentials['password'] = md5($credentials['password']);
        $user = Account::where('email', $credentials['email'])->where('password', $credentials['password'])->first();

        if (isset($user)) {
            if ($user->active == 0) {
                $data = $this->controller->base;
                $data["alert"] = "Su cuenta no está activa, por favor verifique su correo electrónico.";

                return view('user.signin', $data);
            }
            $data = $this->controller->base;
            $data["cart"]->registered = 1;
            $this->controller->set_session_var('CART', json_encode($data["cart"]));

            $this->controller->set_session_var('user', json_encode($user));
            if (count($data["cart"]->data) > 0) {
                return redirect('cart');
            } else {
                return redirect("/account/orders");
            }
        } else {
            $data = $this->controller->base;
            $data["alert"] = "Su cuenta no se encuentra registrada!";
            $this->controller->set_session_var('user', null);

            return view('user.signin', $data);
        }
    }

    /**
     * Login the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function login_checkout(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $credentials['password'] = md5($credentials['password']);
        $user = Account::where('email', $credentials['email'])->where('password', $credentials['password'])->first();

        if (isset($user)) {
            $data = $this->controller->base;

            $data["cart"]->registered = 1;
            $this->controller->set_session_var('CART', json_encode($data["cart"]));

            $this->controller->set_session_var('user', json_encode($user));
            echo $this->user_confirmation($request);
        } else {
            echo json_encode($user);
        }
    }

    /**
     * Signout the application.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function signout(Request $request)
    {
        $user = json_decode($request->user());
        if (isset($user)) {
            $data = $this->controller->base;

            $data["cart"]->registered = 0;
            $this->controller->set_session_var('CART', json_encode($data["cart"]));
        }
        $this->controller->set_session_var('user', null);
        Artisan::call('view:clear');
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect("/");
    }

    /**
     * Get email confirmation code newsletters
     */
    public function register_verify(Request $request, $code) {
        $data = $this->controller->base;
        $redirect = $request->input('redirect', null);

        $register_verify = Http::post("{$data['api']}register/verify", ["code" => $code]);

        if ($register_verify) {
            $data["alert"] = "Su suscripción ha sido verificada satisfactoriamente!";
        } else {
            $data["alert"] = "A ocurrido un error intentelo nuevamente!";
        }

        if (isset($redirect)) {
            return redirect($redirect);
        } else {
            return view('user.signin', $data);
        }
    }

    /**
     * Get unsubscribe newsletters
     */
    public function unsubscribe_newsletter(Request $request, $code) {
        $data = $this->controller->base;
        $redirect = $request->input('redirect', null);

        $unsubscribe = json_decode(Http::get("{$data['api']}unsubscribe_newletter/{$code}"));

        if ($unsubscribe->success) {
            if (isset($redirect)) {
                return redirect($redirect);
            } else {
                return view('/', $data);
            }
        } else {
            $breadcrumbs = json_encode([
                ["name" => "home", "href" => "/"],
                ["name" => "user", "href" => "/unsubscribe_newsletter/*"],
                ["name" => "error", "href" => null]
            ]);

            $data["breadcrumbs"] = json_decode($breadcrumbs, true);
            $data["title"] = "Error";

            $error = [
                "title" => $unsubscribe->message,
                "url" => "/comprar/*"
            ];

            $data["error"] = $error;

            return view('500', $data);
        }
    }

    /**
     * Get user confirmation
     */
    public function user_confirmation(Request $request)
    {
        $response = [];
        $email = null;
        $response["login"] = false;

        $data = $this->controller->base;
        if (isset($request->email)) $email = $request->email;

        $user = json_decode($request->user());
        if ($user !== null) {
            $response["login"] = true;
            $email = $user->email;
        }

        $account = Account::where("email", $email)->first();
        $response["user_store"] = $account;

        $get_shipping_customer = json_decode(Http::post("{$data['api']}get_shipping_customer", [
            "email" => $email
        ]));

        $response["customer"] = $get_shipping_customer->customer;
        $response["customer_shipping"] = $get_shipping_customer->customer_shipping;
        $response["contact"] = $get_shipping_customer->contact;

        if (isset($request->email)) {
            echo json_encode($response);
        } else {
            return $response;
        }
    }

    /**
     * Get user confirm email code
     */
    public function user_register_verify(Request $request, $code)
    {
        $redirect = $request->input('redirect', null);
        $data = $this->controller->base;
        $account = Account::where("code", $code)->first();

        if (isset($account)) {
            $account->active = 1;
            $account->save();

            $response = json_decode(Http::post("{$data['api']}last_send_user_register", [
                "account" => json_decode($account, true),
                "code" => $account->code,
                "email" => $account->email
            ]));

            $data["alert"] = "Su cuenta ha sido verificada satisfactoriamente!";
        } else {
            $data["alert"] = "A ocurrido un error intentelo nuevamente!";
        }

        if (isset($redirect)) {
            return redirect($redirect);
        } else {
            return view('user.signin', $data);
        }
    }

    public function orders(Request $request)
    {
        $data = $this->controller->base;

        $data['orders'] = json_decode(Http::get("{$data['api']}get_orders_clients/{$data["user"]->id}"), true);

        return view('my-account.orders', $data);
    }
    public function tracking(Request $request)
    {
        $data = $this->controller->base;
        return view('my-account.tracking', $data);
    }

    public function trackingSearch(Request $request)
    {
        $data = $this->controller->base;

        $request->validate([
            'order_number' => 'required|string',
        ]);

        $data['order'] = json_decode(Http::get("{$data['api']}get_order/{$request->order_number}"));
        $data['searched'] = true;
        $data['order_number'] = $request->order_number;

        return view('my-account.tracking', $data);
    }

    public function data(Request $request)
    {
        $data = $this->controller->base;
        $user = $data['user'] ?? null;
        // dd($request->all());
        if ($request->isMethod('post')) {
            if ($request->filled('current_password') || $request->filled('new_password')) {
                $validated = $request->validate([
                    'current_password' => 'required|string',
                    'new_password' => 'required|string|min:6|confirmed',
                ]);
            } elseif ($request->filled('newsletter')) {
                $validated = $request->validate([
                    'newsletter' => 'nullable|boolean',
                ]);
            } else {
                $validated = $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'email' => 'required|email|max:255',
                    'phone' => 'nullable|string|max:30',
                    'newsletter' => 'nullable|boolean',
                ]);
            }

            try {
                $account = Account::where('email', $user->email)->first();
                if (!$account) {
                    throw new \Exception('Usuario no encontrado');
                }
                if (!($request->filled('current_password') || $request->filled('new_password') || $request->filled('newsletter'))) {
                    $account->firts_name = $request->first_name;
                    $account->last_name = $request->last_name;
                    $account->telephone = $request->phone;
                    $account->email = $request->email;
                }

                if ($request->has('newsletter')) {
                    $account->newsletter = $request->newsletter ? 1 : 0;
                }

                if ($request->filled('current_password') && $request->filled('new_password')) {
                    if ($account->password === md5($request->current_password)) {
                        $account->password = md5($request->new_password);
                    } else {
                        return back()->withErrors(['current_password' => 'La contraseña actual no es correcta'])->withInput();
                    }
                }

                $account->save();
                $this->controller->set_session_var('user', json_encode($account));
                // Usar redirect con with para pasar el alert a la sesión
                return redirect()->route('account.data')->with('alert', 'Datos actualizados correctamente.');
            } catch (\Exception $e) {
                return back()->withErrors(['error' => $e->getMessage()])->withInput();
            }
        }

        $data['user'] = $user;
        // El alert vendrá de la sesión, no de la variable $alert
        return view('my-account.data', $data);
    }

    public function coupons(Request $request)
    {
        $data = $this->controller->base;
        $user = $data['user'] ?? null;

        $coupons = [];
        $coupons = json_decode(Http::get("{$data['api']}coupons/active-percent"), true) ?? [];

        return view('my-account.coupons', $data + ['coupons' => $coupons]);
    }
    public function addresses(Request $request)
    {
        $data = $this->controller->base;
        $user = $data['user'] ?? null;

        if ($request->isMethod('post')) {
            if ($request->action === 'create') {
                return $this->createAddress($request, $data);
            } elseif ($request->action === 'update') {
                return $this->updateAddress($request, $data);
            } elseif ($request->action === 'delete') {
                return $this->deleteAddress($request, $data);
            } elseif ($request->action === 'set_default') {
                return $this->setDefaultAddress($request, $data);
            }
        }

        // Get user addresses from database
        $addresses = [];
        if ($user && isset($user->email)) {
            $addresses = UserAddress::where('email', $user->email)
                ->orderBy('is_default', 'desc')
                ->orderBy('created_at', 'desc')
                ->get()
                ->toArray();
        }

        // Get countries and provinces for form
        try {
            // Obtener el idioma actual
            $locale = app()->getLocale();

            // Obtener países desde la API (o fallback)
            $data['countries'] = json_decode(Http::get("{$data['api']}get_countries"), true) ?? [
                ['code' => 'ES', 'name' => 'España'],
                ['code' => 'FR', 'name' => 'Francia'],
                ['code' => 'DE', 'name' => 'Alemania'],
                ['code' => 'IT', 'name' => 'Italia'],
                ['code' => 'PT', 'name' => 'Portugal'],
            ];

            // Reemplazar el nombre por el traducido usando la convención de claves de idioma
            foreach ($data['countries'] as &$country) {
                $translationKey = $locale . '.countries.' . $country['code'];
                $translatedName = trans($translationKey);
                if ($translatedName !== $translationKey) {
                    $country['name'] = $translatedName;
                }
            }
            unset($country);

            $data['provinces'] = json_decode(Http::get("{$data['api']}get_provinces_all"), true) ?? [];
        } catch (\Exception $e) {
            // Fallback data if API is not available
            $data['countries'] = [
                ['code' => 'ES', 'name' => 'España'],
                ['code' => 'FR', 'name' => 'Francia'],
                ['code' => 'DE', 'name' => 'Alemania'],
                ['code' => 'IT', 'name' => 'Italia'],
                ['code' => 'PT', 'name' => 'Portugal'],
            ];
            $data['provinces'] = [
                ['id' => 'Barcelona', 'name' => 'Barcelona'],
                ['id' => 'Madrid', 'name' => 'Madrid'],
                ['id' => 'Valencia', 'name' => 'Valencia'],
                ['id' => 'Sevilla', 'name' => 'Sevilla'],
                ['id' => 'Zaragoza', 'name' => 'Zaragoza'],
            ];
        }
        $data['addresses'] = $addresses;
        // dd($data['provinces']);
        return view('my-account.addresses', $data);
    }

    /**
     * Create a new address
     */
    private function createAddress(Request $request, $data)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:3',
        ]);

        try {
            $user = $data['user'] ?? null;
            if (!$user) {
                throw new \Exception('Usuario no autenticado');
            }

            $addressData = [
                'email' => $user->email,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'is_default' => $request->is_default ? 1 : 0,
            ];

            // Create address in database
            $address = UserAddress::create($addressData);

            // If this is set as default, update other addresses
            if ($request->is_default) {
                UserAddress::where('email', $user->email)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            return redirect()->route('account.addresses')->with('alert', 'Dirección creada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Update an existing address
     */
    private function updateAddress(Request $request, $data)
    {
        $request->validate([
            'address_id' => 'required|integer',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'country' => 'required|string|max:3',
        ]);

        try {
            $user = $data['user'] ?? null;
            if (!$user) {
                throw new \Exception('Usuario no autenticado');
            }

            $addressData = [
                'address_id' => $request->address_id,
                'email' => $user->email,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
            ];

            // Find and update address in database
            $address = UserAddress::where('id', $request->address_id)
                ->where('email', $user->email)
                ->firstOrFail();

            $address->update($addressData);

            return redirect()->route('account.addresses')->with('alert', 'Dirección actualizada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Delete an address
     */
    private function deleteAddress(Request $request, $data)
    {
        $request->validate([
            'address_id' => 'required|integer',
        ]);

        try {
            $user = $data['user'] ?? null;
            if (!$user) {
                throw new \Exception('Usuario no autenticado');
            }

            // Find and delete address from database
            $address = UserAddress::where('id', $request->address_id)
                ->where('email', $user->email)
                ->firstOrFail();

            // Don't allow deletion of default address
            if ($address->is_default) {
                throw new \Exception('No se puede eliminar la dirección predeterminada');
            }

            $address->delete();

            return redirect()->route('account.addresses')->with('alert', 'Dirección eliminada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Set an address as default
     */
    private function setDefaultAddress(Request $request, $data)
    {
        $request->validate([
            'address_id' => 'required|integer',
        ]);

        try {
            $user = $data['user'] ?? null;
            if (!$user) {
                throw new \Exception('Usuario no autenticado');
            }

            // Find address and set as default
            $address = UserAddress::where('id', $request->address_id)
                ->where('email', $user->email)
                ->firstOrFail();

            // Use the model method to set as default
            $address->setAsDefault();

            return redirect()->route('account.addresses')->with('alert', 'Dirección predeterminada actualizada correctamente.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
