<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('inventory', \App\Http\Controllers\InventoryController::class);
    Route::resource('finance', \App\Http\Controllers\FinanceController::class);
    Route::resource('warehouses', \App\Http\Controllers\WarehouseController::class);
    Route::post('/warehouses/transfer', [\App\Http\Controllers\WarehouseController::class, 'transfer'])->name('warehouses.transfer');
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::resource('stock-opname', \App\Http\Controllers\StockOpnameController::class);
    Route::get('/stock-opname-export', [\App\Http\Controllers\StockOpnameController::class, 'exportPdf'])->name('stock-opname.export');
    Route::get('/pos', [\App\Http\Controllers\POSController::class, 'index'])->name('pos.index');
    Route::post('/pos', [\App\Http\Controllers\POSController::class, 'store'])->name('pos.store');
    Route::get('/pos-history', [\App\Http\Controllers\POSController::class, 'history'])->name('pos.history');
    Route::get('/pos-export', [\App\Http\Controllers\POSController::class, 'exportPdf'])->name('pos.export');
    Route::resource('debts', \App\Http\Controllers\DebtController::class);
    Route::post('/debts/{id}/pay', [\App\Http\Controllers\DebtController::class, 'pay'])->name('debts.pay');
    Route::get('/debts-export', [\App\Http\Controllers\DebtController::class, 'exportPdf'])->name('debts.export');

    // Admin & Manager Only
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/reports/profit-loss', [\App\Http\Controllers\ReportController::class, 'profitLoss'])->name('reports.profit_loss');
        Route::get('/reports/profit-loss/export', [\App\Http\Controllers\ReportController::class, 'exportProfitLoss'])->name('reports.profit_loss.export');
        Route::get('/reports/cash-flow', [\App\Http\Controllers\ReportController::class, 'cashFlow'])->name('reports.cash_flow');
        Route::get('/reports/stock-card', [\App\Http\Controllers\ReportController::class, 'stockCard'])->name('reports.stock_card');
        Route::get('/reports/stock-card/export', [\App\Http\Controllers\ReportController::class, 'exportStockCard'])->name('reports.stock_card.export');
        Route::get('/reports/center', [\App\Http\Controllers\ReportCenterController::class, 'index'])->name('reports.center');
        Route::get('/export/inventory/csv', [\App\Http\Controllers\ReportCenterController::class, 'exportInventoryCsv'])->name('export.inventory.csv');
        Route::get('/export/inventory/pdf', [\App\Http\Controllers\ReportCenterController::class, 'exportInventoryPdf'])->name('export.inventory.pdf');
        Route::resource('purchase-orders', \App\Http\Controllers\PurchaseOrderController::class);
        Route::post('/purchase-orders/{purchase_order}/receive', [\App\Http\Controllers\PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
        Route::get('/purchase-orders-export', [\App\Http\Controllers\PurchaseOrderController::class, 'exportPdf'])->name('purchase-orders.export');
        Route::resource('invoices', \App\Http\Controllers\InvoiceController::class);
        Route::post('/invoices/{invoice}/paid', [\App\Http\Controllers\InvoiceController::class, 'markAsPaid'])->name('invoices.paid');
        Route::get('/invoices-export', [\App\Http\Controllers\InvoiceController::class, 'exportPdf'])->name('invoices.export');
        Route::resource('brands', \App\Http\Controllers\BrandController::class);
        Route::resource('units', \App\Http\Controllers\UnitController::class);
    });

    // Admin Only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);
    });
});

require __DIR__.'/auth.php';
