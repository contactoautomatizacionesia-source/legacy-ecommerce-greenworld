<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopGridController;
use App\Http\Controllers\SelectionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\TranslateController;
use App\Http\Controllers\ShippingPromotionController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

// === RUTA DE PRUEBA PARA DEBUG ===
Route::get('/test-locale', function () {
    $info = [
        'app_locale' => app()->getLocale(),
        'config_locale' => config('app.locale'),
        'config_fallback' => config('app.fallback_locale'),
        'config_page_locale' => Session::get('locale', config('app.locale', 'es')),
        'session_locale' => Session::get('locale'),
        'session_LOCALE' => Session::get('LOCALE'),
        'php_session_LOCALE' => $_SESSION['LOCALE'] ?? 'No definido',
        'supported_locales' => config('app.supported_locales', ['es', 'en']),
        'current_url' => url()->current(),
        'previous_url' => url()->previous(),
    ];
    
    return response()->json($info);
});

Route::get('/version', function () {
    return app()->version();
});

// === RUTAS DE IDIOMA - SIN DUPLICADOS ===
// Solo mantener esta ruta para cambio de idioma
Route::get('/locale/{locale}', [TranslateController::class, 'change'])->name('locale.switch');

// Eliminar estas rutas duplicadas:
// Route::get('/country/{code}', [TranslateController::class, 'change'])->name('country.old');
Route::get('/country/{code}', [TranslateController::class, 'change'])->name('country');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('about', [HomeController::class, 'about'])->name('home.about');
Route::get('contact', [HomeController::class, 'contact'])->name('home.contact');
Route::post('send_contact', [HomeController::class, 'send_contact'])->name('home.send_contact');
Route::post('send_subscriber', [HomeController::class, 'send_subscriber'])->name('home.send_subscriber');
Route::post('policies_cookies', [HomeController::class, 'policies_cookies'])->name('home.policies_cookies');
Route::get('delete_policies', [HomeController::class, 'delete_policies'])->name('home.delete_policies');
Route::get('help', [HomeController::class, 'help'])->name('home.help');
Route::get('returns_refunds', [HomeController::class, 'returns_refunds'])->name('home.returns_refunds');
Route::post('send_notification_stock', [HomeController::class, 'send_notification_stock'])->name('home.send_notification_stock');
Route::post('add_notification_stock', [HomeController::class, 'add_notification_stock'])->name('home.add_notification_stock');

Route::get("/comprar/{category_id}", [ShopGridController::class, 'index'])->name('shop_grid.index');
Route::get("/comprar/{category_id}/{size_page}", [ShopGridController::class, 'size_page'])->name('shop_grid.size_page');

Route::get('/selection/{url}', [SelectionController::class, 'index'])->name('selection.index');

Route::post('details', [ProductController::class, 'index'])->name('product.index');
Route::get('details/{sku}', [ProductController::class, 'index'])->name('product.index');
Route::post('favorite', [ProductController::class, 'favorite'])->name('product.favorite');

// Búsqueda
Route::get('/search', [ProductController::class, 'search'])->name('product.search');
Route::get('/search/autocomplete', [ProductController::class, 'autocomplete'])->name('search.autocomplete');

// Carrito y checkout (mantener igual)
Route::get('cart', [CartController::class, 'index'])->name('cart.cart');
Route::post('cart_add', [CartController::class, 'add'])->name('cart.add');
Route::get('cart_delete/{product_id}', [CartController::class, 'delete'])->name('cart.delete');
Route::post('cart_update', [CartController::class, 'update'])->name('cart.update');
Route::post('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('forget', [CartController::class, 'forget'])->name('cart.forget');
Route::get('order', [CartController::class, 'order'])->name('cart.order');
Route::post('next_step', [CartController::class, 'next_step'])->name('cart.next_step');
Route::post('apply_voucher', [CartController::class, 'apply_voucher'])->name('cart.apply_voucher');
Route::post('applyCoupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::post('trigger_pet_tpv_bbva', [CartController::class, 'trigger_pet_tpv_bbva'])->name('cart.trigger_pet_tpv_bbva');
Route::get('receive_pet_tpv_bbva', [CartController::class, 'receive_pet_tpv_bbva'])->name('cart.receive_pet_tpv_bbva');

Route::post('shipping_address', [CartController::class, 'shipping_address'])->name('cart.shipping');
Route::post('shipping_address_delete', [CartController::class, 'shipping_address_delete'])->name('cart.shipping_delete');
Route::post('billing_address', [CartController::class, 'billing_address'])->name('cart.billing');
Route::post('billing_address_delete', [CartController::class, 'billing_address_delete'])->name('cart.billing_delete');
Route::post('process', [CartController::class, 'process'])->name('cart.process');
Route::post('delivery_forecast', [CartController::class, 'get_delivery_forecast'])->name('cart.delivery_forecast');
Route::post('shipping_costs', [CartController::class, 'get_shipping_costs'])->name('cart.shipping_costs');
Route::post('valida_process_order', [CartController::class, 'get_valida_process_order'])->name('cart.valida_process_order');
Route::get('get_shipping_zone_location/{shipping_state}', [CartController::class, 'getShippingZoneLocation']);

Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('blog_details/{blog_id}', [BlogController::class, 'details'])->name('blog.details');

Route::get('user', [UserController::class, 'index'])->name('user');
Route::get('signup', [UserController::class, 'signup'])->name('user.signup');
Route::post('create', [UserController::class, 'create'])->name('user.create');
Route::get('signin', [UserController::class, 'signin'])->name('user.signin');
Route::get('login', [UserController::class, 'signin'])->name('login');
Route::post('login', [UserController::class, 'login'])->name('user.login');
Route::post('login_checkout', [UserController::class, 'login_checkout'])->name('user.login_checkout');
Route::get('register/verify/{code}', [UserController::class, 'register_verify'])->name('user.register_verify');
Route::post('user_confirmation', [UserController::class, 'user_confirmation'])->name('user.user_confirmation');
Route::get('user_register/verify/{code}', [UserController::class, 'user_register_verify'])->name('user.user_register_verify');
Route::get('forgot', [UserController::class, 'forgot'])->name('user.forgot');
Route::post('restore_password', [UserController::class, 'restore_password'])->name('user.restore_password');
Route::get('confirm_restore_password/{code}', [UserController::class, 'confirm_restore_password'])->name('user.confirm_restore_password');
Route::post('update_password', [UserController::class, 'update_password'])->name('user.update_password');
Route::get('unsubscribe_newsletter/{code}', [UserController::class, 'unsubscribe_newsletter'])->name('user.unsubscribe_newsletter');

Route::get('mail', [MailController::class, 'mail'])->name('mail.mail');
Route::post('mailp', [MailController::class, 'mailp'])->name('mail.mailp');
Route::get('maila', [MailController::class, 'maila'])->name('mail.maila');

Route::get('promotion/{promotion}', [ShippingPromotionController::class, 'index'])->name('promotion');

Route::get('acount', [UserController::class, 'index'])->name('user.acount');
Route::get('whishlist', [UserController::class, 'whishlist'])->name('user.whishlist');
Route::get('signout', [UserController::class, 'signout'])->name('user.signout');

Route::middleware(['session.user'])->prefix('account')->name('account.')->group(function () {
    Route::get('orders', [UserController::class, 'orders'])->name('orders');
    Route::get('tracking', [UserController::class, 'tracking'])->name('tracking');
    Route::post('trackingSearch', [UserController::class, 'trackingSearch'])->name('tracking.search');
    Route::get('data', [UserController::class, 'data'])->name('data');
    Route::post('data', [UserController::class, 'data'])->name('data.save');
    Route::get('coupons', [UserController::class, 'coupons'])->name('coupons');
    Route::get('addresses', [UserController::class, 'addresses'])->name('addresses');
    Route::post('addresses', [UserController::class, 'addresses'])->name('addresses.save');
});

Route::get('/test', function () {
    return view('test');
})->name('test');

Route::get('policies_/{type}', [HomeController::class, 'policies_'])->name('home.policies_');
Route::get('pages/{page}', [HomeController::class, 'pages'])->name('home.pages');