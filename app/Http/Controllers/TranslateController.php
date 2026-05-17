<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class TranslateController extends Controller
{
    public function change($code)
    {
        Log::info('TranslateController - INICIO', [
            'requested_code' => $code,
            'current_locale' => app()->getLocale(),
            'session_before' => Session::get('locale'),
        ]);

        // Validar que el locale esté soportado
        $supportedLocales = ['es', 'en', 'de', 'fr', 'it', 'pt'];
        if (!in_array($code, $supportedLocales)) {
            $code = config('app.fallback_locale', 'es');
        }

        // Guardar en la sesión de Laravel
        Session::put('locale', $code);
        Session::save();
        
        // Establecer también para el request actual
        App::setLocale($code);
        config(['app.locale' => $code]);

        Log::info('TranslateController - DESPUÉS DE GUARDAR', [
            'session_after' => Session::get('locale'),
            'app_locale' => app()->getLocale(),
            'config_locale' => config('app.locale'),
        ]);

        // Crear cookie que viva por 1 año
        $cookie = cookie('locale', $code, 525600);

        // Redirigir con flash message para forzar refresh
        return back()
            ->withCookie($cookie)
            ->with('force_reload', true);
    }

    public function index(Request $request)
    {
        return redirect()->route('home');
    }
}