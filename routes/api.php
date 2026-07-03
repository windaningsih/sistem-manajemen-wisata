<?php

use App\Http\Controllers\API\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::apiResource('products', ProductController::class);

// Upload gambar wisata
Route::post('products/{id}/upload-image', [ProductController::class, 'uploadImage']);

// Akses gambar wisata
Route::get('/image/{filename}', function ($filename) {

    $path = storage_path('app/public/wisata/' . $filename);

    if (!file_exists($path)) {
        return response()->json([
            'error' => 'Image not found'
        ], 404);
    }

    return response()->file($path, [
        'Access-Control-Allow-Origin' => '*',
    ]);

})->where('filename', '.*');

// Check API
Route::get('/check', function () {
    return response()->json([
        'message' => 'API route works'
    ]);
});
