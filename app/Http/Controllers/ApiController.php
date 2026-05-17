<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;


class ApiController extends Controller
{
    // En ApiController.php de tu tienda
    public function clearCache(Request $request)
    {
        try {
            // Verificar si se requiere limpiar un caché específico
            if ($request->has('cache_key')) {
                Cache::forget($request->cache_key);
            } else {
                // Limpiar todo el caché
                Cache::flush();
                Artisan::call('route:clear');
                Artisan::call('config:clear');
                Artisan::call('view:clear');
            }

            return response()->json(['success' => true, 'message' => 'Caché limpiado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
