<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\Api\ProduksiLokasiController;
use App\Http\Controllers\Api\MutasiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes (tanpa authentication)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (dengan JWT authentication)
Route::middleware(['jwt.verify'])->group(function () {
    
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });

    // User routes
    Route::apiResource('users', UserController::class);
    Route::get('users/{id}/mutasi', [UserController::class, 'mutasiHistory']);


    // Produk routes
    Route::apiResource('produks', ProdukController::class);
    Route::get('produks/{id}/mutasi', [ProdukController::class, 'mutasiHistory']);

    // Lokasi routes
    Route::apiResource('lokasis', LokasiController::class);
    Route::get('lokasis/{id}/stock', [LokasiController::class, 'stockSummary']);

    // ProduksiLokasi routes
    Route::apiResource('produksi-lokasis', ProduksiLokasiController::class);
    Route::post('produksi-lokasis/transfer', [ProduksiLokasiController::class, 'transferStock']);

    // Mutasi routes
    Route::apiResource('mutasis', MutasiController::class);
    Route::get('mutasis-summary', [MutasiController::class, 'summary']);
});

// Health check route (optional)
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is running',
        'timestamp' => now()
    ]);
});