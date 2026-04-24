<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\InventoryApiController;
use App\Http\Controllers\Api\POSApiController;
use App\Http\Controllers\Api\WarehouseApiController;
use App\Http\Controllers\Api\SupplierApiController;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\FinanceApiController;
use App\Http\Controllers\Api\BrandApiController;
use App\Http\Controllers\Api\UnitApiController;
use App\Http\Controllers\Api\StockOpnameApiController;
use App\Http\Controllers\Api\PurchaseOrderApiController;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\UserApiController;

// Public Auth
Route::post('/login', [AuthApiController::class, 'login']);
Route::get('/test', function() { return response()->json(['message' => 'API is working']); });

// Protected Routes
Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user', function (Request $request) { return $request->user(); });

    // Inventory & Master
    Route::apiResource('items', InventoryApiController::class);
    Route::apiResource('brands', BrandApiController::class);
    Route::apiResource('units', UnitApiController::class);
    Route::apiResource('warehouses', WarehouseApiController::class);

    // Partners
    Route::apiResource('suppliers', SupplierApiController::class);
    Route::apiResource('customers', CustomerApiController::class);

    // Transactions
    Route::post('/pos/checkout', [POSApiController::class, 'store']);
    Route::apiResource('purchase-orders', PurchaseOrderApiController::class);
    Route::apiResource('stock-opname', StockOpnameApiController::class);
    Route::apiResource('invoices', InvoiceApiController::class);

    // Finance & Reports
    Route::get('/finance/summary', [FinanceApiController::class, 'summary']);
    
    // User Management
    Route::apiResource('users', UserApiController::class);
});
