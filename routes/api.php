<?php

// En routes/web.php de tu tienda

use App\Http\Controllers\ApiController;
use App\Http\Middleware\VerifyApiToken;
use Illuminate\Support\Facades\Route;

Route::middleware([VerifyApiToken::class])->group(function () {

    Route::post('/clear-cache', [ApiController::class, 'clearCache']);
    Route::post('/clear-products', [ApiController::class, 'clearCache']);
    // Otras rutas relacionadas con la API
});



?>
