<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // PRIORIDAD 1: Cookie, 2: Sesión, 3: Config
        $locale = $request->cookie('locale') 
                  ?? Session::get('locale') 
                  ?? config('app.locale', 'es');

        Log::info('SetLocale Middleware - ANTES', [
            'cookie_locale' => $request->cookie('locale'),
            'session_locale' => Session::get('locale'),
            'app_locale_before' => app()->getLocale(),
            'locale_to_set' => $locale,
            'url' => $request->fullUrl(),
        ]);

        // Validar que el locale esté soportado
        $supportedLocales = ['es', 'en', 'de', 'fr', 'it', 'pt'];
        if (!in_array($locale, $supportedLocales)) {
            $locale = config('app.fallback_locale', 'es');
        }

        // Establecer el locale para Laravel
        App::setLocale($locale);
        config(['app.locale' => $locale]);
        
        // CRÍTICO: Forzar recarga del translator
        app('translator')->setLocale($locale);
        
        // Limpiar cache de traducciones si existe
        if (method_exists(app('translator'), 'flushCache')) {
            app('translator')->flushCache();
        }
        
        // Sincronizar cookie → sesión
        if ($request->cookie('locale') && Session::get('locale') !== $locale) {
            Session::put('locale', $locale);
        }

        Log::info('SetLocale Middleware - DESPUÉS', [
            'app_locale_after' => app()->getLocale(),
            'config_locale' => config('app.locale'),
            'translator_locale' => app('translator')->getLocale(),
        ]);

        return $next($request);
    }
}