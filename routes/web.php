<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Group 1: Kasir, Manager, Admin, Owner (All Auth) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/store', [POSController::class, 'store'])->name('pos.store');
    Route::post('/pos/update-qris', [POSController::class, 'updateQris'])->name('pos.update_qris');
    Route::post('/pos/update-bank', [POSController::class, 'updateBank'])->name('pos.update_bank');
    Route::get('/pos-history', [\App\Http\Controllers\POSController::class, 'history'])->name('pos.history');
    Route::get('/pos-settings', [\App\Http\Controllers\PaymentMethodController::class, 'index'])->name('pos.settings');
    Route::post('/pos-settings', [\App\Http\Controllers\PaymentMethodController::class, 'store'])->name('pos.settings.store');
    Route::put('/pos-settings/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'update'])->name('pos.settings.update');
    Route::delete('/pos-settings/{paymentMethod}', [\App\Http\Controllers\PaymentMethodController::class, 'destroy'])->name('pos.settings.destroy');
    Route::patch('/pos-settings/{paymentMethod}/toggle', [\App\Http\Controllers\PaymentMethodController::class, 'toggleStatus'])->name('pos.settings.toggle');
    Route::get('/pos-export', [\App\Http\Controllers\POSController::class, 'exportPdf'])->name('pos.export');

    // Buku Besar (Ledger) Routes
    Route::get('/ledger', [\App\Http\Controllers\GeneralLedgerController::class, 'index'])->name('ledger.index');
    Route::post('/ledger/journal', [\App\Http\Controllers\GeneralLedgerController::class, 'storeJournal'])->name('ledger.journal.store');

    // --- Group 2: Manager, Admin, Owner Only ---
    Route::middleware('role:admin,manager,owner')->group(function () {
        Route::resource('inventory', \App\Http\Controllers\InventoryController::class);
        Route::resource('finance', \App\Http\Controllers\FinanceController::class);
        Route::resource('warehouses', \App\Http\Controllers\WarehouseController::class);
        Route::post('/warehouses/transfer', [\App\Http\Controllers\WarehouseController::class, 'transfer'])->name('warehouses.transfer');
        Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);
        Route::resource('customers', \App\Http\Controllers\CustomerController::class);
        Route::resource('stock-opname', \App\Http\Controllers\StockOpnameController::class);
        Route::get('/stock-opname-export', [\App\Http\Controllers\StockOpnameController::class, 'exportPdf'])->name('stock-opname.export');
        Route::resource('debts', \App\Http\Controllers\DebtController::class);
        Route::post('/debts/{id}/pay', [\App\Http\Controllers\DebtController::class, 'pay'])->name('debts.pay');
        Route::get('/debts-export', [\App\Http\Controllers\DebtController::class, 'exportPdf'])->name('debts.export');
        
        // Reports
        Route::get('/reports/profit-loss', [\App\Http\Controllers\ReportController::class, 'profitLoss'])->name('reports.profit_loss');
        Route::get('/reports/profit-loss/export', [\App\Http\Controllers\ReportController::class, 'exportProfitLoss'])->name('reports.profit_loss.export');
        Route::get('/reports/cash-flow', [\App\Http\Controllers\ReportController::class, 'cashFlow'])->name('reports.cash_flow');
        Route::get('/reports/stock-card', [\App\Http\Controllers\ReportController::class, 'stockCard'])->name('reports.stock_card');
        Route::get('/reports/stock-card/export', [\App\Http\Controllers\ReportController::class, 'exportStockCard'])->name('reports.stock_card.export');
        Route::get('/reports/center', [\App\Http\Controllers\ReportCenterController::class, 'index'])->name('reports.center');
        Route::get('/reports/inventory/pdf', [\App\Http\Controllers\ReportCenterController::class, 'exportInventoryPdf'])->name('export.inventory.pdf');
        Route::get('/reports/inventory/csv', [\App\Http\Controllers\ReportCenterController::class, 'exportInventoryCsv'])->name('export.inventory.csv');
        
        // Purchase & Invoices
        Route::resource('purchase-orders', \App\Http\Controllers\PurchaseOrderController::class);
        Route::post('/purchase-orders/{purchase_order}/receive', [\App\Http\Controllers\PurchaseOrderController::class, 'receive'])->name('purchase-orders.receive');
        Route::get('/purchase-orders-export', [\App\Http\Controllers\PurchaseOrderController::class, 'exportPdf'])->name('purchase-orders.export');
        Route::resource('invoices', \App\Http\Controllers\InvoiceController::class);
        Route::post('/invoices/{invoice}/paid', [\App\Http\Controllers\InvoiceController::class, 'markAsPaid'])->name('invoices.paid');
        Route::get('/invoices-export', [\App\Http\Controllers\InvoiceController::class, 'exportPdf'])->name('invoices.export');
        
        // Master Data
        Route::resource('brands', \App\Http\Controllers\BrandController::class);
        Route::resource('units', \App\Http\Controllers\UnitController::class);
    });

    // --- Group 3: Admin & Owner Only ---
    Route::middleware('role:admin,owner')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserController::class);
    });
});

require __DIR__.'/auth.php';
