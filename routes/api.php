<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OtentikasiApiController;
use App\Http\Controllers\Api\PersediaanApiController;
use App\Http\Controllers\Api\POSApiController;
use App\Http\Controllers\Api\GudangApiController;
use App\Http\Controllers\Api\PemasokApiController;
use App\Http\Controllers\Api\PelangganApiController;
use App\Http\Controllers\Api\KeuanganApiController;
use App\Http\Controllers\Api\MerekApiController;
use App\Http\Controllers\Api\SatuanApiController;
use App\Http\Controllers\Api\OpnameStokApiController;
use App\Http\Controllers\Api\PesananPembelianApiController;
use App\Http\Controllers\Api\FakturApiController;
use App\Http\Controllers\Api\PenggunaApiController;

// Public Auth
Route::post('/login', [OtentikasiApiController::class, 'login']);
Route::get('/test', function() { return response()->json(['message' => 'API is working']); });

// Protected Routes
Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [OtentikasiApiController::class, 'logout']);
    Route::get('/user', function (Request $request) { return $request->user(); });

    // Inventory & Master
    Route::apiResource('items', PersediaanApiController::class);
    Route::apiResource('brands', MerekApiController::class);
    Route::apiResource('units', SatuanApiController::class);
    Route::apiResource('warehouses', GudangApiController::class);

    // Partners
    Route::apiResource('suppliers', PemasokApiController::class);
    Route::apiResource('customers', PelangganApiController::class);

    // Transactions
    Route::post('/pos/checkout', [POSApiController::class, 'store']);
    Route::apiResource('purchase-orders', PesananPembelianApiController::class);
    Route::apiResource('stock-opname', OpnameStokApiController::class);
    Route::apiResource('invoices', FakturApiController::class);

    // Finance & Reports
    Route::get('/finance/summary', [KeuanganApiController::class, 'summary']);
    
    // User Management
    Route::apiResource('users', PenggunaApiController::class);
});
