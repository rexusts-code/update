<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [\App\Http\Controllers\DasborController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Group 1: Kasir, Manager, Admin, Owner (All Auth) ---
    Route::get('/profile', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfilController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfilController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pos/select', [POSController::class, 'selector'])->name('pos.selector');
    Route::get('/pos/history', [POSController::class, 'history'])->name('pos.history');
    Route::get('/pos/returns', [POSController::class, 'returns'])->name('pos.returns');
    Route::post('/pos/returns', [POSController::class, 'processReturn'])->name('pos.returns.store');
    Route::get('/pos/export-pdf', [POSController::class, 'exportPdf'])->name('pos.export-pdf');
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/store', [POSController::class, 'store'])->name('pos.store');
    Route::post('/pos/update-qris', [POSController::class, 'updateQris'])->name('pos.update_qris');
    Route::post('/pos/update-bank', [POSController::class, 'updateBank'])->name('pos.update_bank');
    Route::get('/pos-history', [\App\Http\Controllers\POSController::class, 'history'])->name('pos.history');
    Route::get('/pos-settings', [\App\Http\Controllers\MetodePembayaranController::class, 'index'])->name('pos.settings');
    Route::post('/pos-settings', [\App\Http\Controllers\MetodePembayaranController::class, 'store'])->name('pos.settings.store');
    Route::put('/pos-settings/{paymentMethod}', [\App\Http\Controllers\MetodePembayaranController::class, 'update'])->name('pos.settings.update');
    Route::delete('/pos-settings/{paymentMethod}', [\App\Http\Controllers\MetodePembayaranController::class, 'destroy'])->name('pos.settings.destroy');
    Route::patch('/pos-settings/{paymentMethod}/toggle', [\App\Http\Controllers\MetodePembayaranController::class, 'toggleStatus'])->name('pos.settings.toggle');
    Route::get('/pos-export', [\App\Http\Controllers\POSController::class, 'exportPdf'])->name('pos.export');

    // Buku Besar (Ledger) Routes
    Route::get('/ledger', [\App\Http\Controllers\BukuBesarController::class, 'index'])->name('ledger.index');
    Route::post('/ledger/journal', [\App\Http\Controllers\BukuBesarController::class, 'storeJournal'])->name('ledger.journal.store');

    // --- Group 2: Manager, Admin, Owner Only ---
    Route::middleware('role:admin,manager,owner')->group(function () {
        Route::resource('inventory', \App\Http\Controllers\PersediaanController::class);
        Route::resource('finance', \App\Http\Controllers\KeuanganController::class);
        Route::resource('warehouses', \App\Http\Controllers\GudangController::class);
        Route::post('/warehouses/transfer', [\App\Http\Controllers\GudangController::class, 'transfer'])->name('warehouses.transfer');
        Route::resource('suppliers', \App\Http\Controllers\PemasokController::class);
        Route::resource('customers', \App\Http\Controllers\PelangganController::class);
        Route::resource('stock-opname', \App\Http\Controllers\OpnameStokController::class);
        Route::get('/stock-opname-export', [\App\Http\Controllers\OpnameStokController::class, 'exportPdf'])->name('stock-opname.export');
        Route::resource('debts', \App\Http\Controllers\HutangController::class);
        Route::post('/debts/{id}/pay', [\App\Http\Controllers\HutangController::class, 'pay'])->name('debts.pay');
        Route::get('/debts-export', [\App\Http\Controllers\HutangController::class, 'exportPdf'])->name('debts.export');
        
        // Reports
        Route::get('/reports/profit-loss', [\App\Http\Controllers\LaporanController::class, 'profitLoss'])->name('reports.profit_loss');
        Route::get('/reports/profit-loss/export', [\App\Http\Controllers\LaporanController::class, 'exportProfitLoss'])->name('reports.profit_loss.export');
        Route::get('/reports/cash-flow', [\App\Http\Controllers\LaporanController::class, 'cashFlow'])->name('reports.cash_flow');
        Route::get('/reports/stock-card', [\App\Http\Controllers\LaporanController::class, 'stockCard'])->name('reports.stock_card');
        Route::get('/reports/stock-card/export', [\App\Http\Controllers\LaporanController::class, 'exportStockCard'])->name('reports.stock_card.export');
        Route::get('/reports/center', [\App\Http\Controllers\PusatLaporanController::class, 'index'])->name('reports.center');
        Route::get('/reports/inventory/pdf', [\App\Http\Controllers\PusatLaporanController::class, 'exportInventoryPdf'])->name('export.inventory.pdf');
        Route::get('/reports/inventory/csv', [\App\Http\Controllers\PusatLaporanController::class, 'exportInventoryCsv'])->name('export.inventory.csv');
        
        // Purchase & Invoices
        Route::resource('purchase-orders', \App\Http\Controllers\PesananPembelianController::class);
        Route::post('/purchase-orders/{purchase_order}/receive', [\App\Http\Controllers\PesananPembelianController::class, 'receive'])->name('purchase-orders.receive');
        Route::get('/purchase-orders-export', [\App\Http\Controllers\PesananPembelianController::class, 'exportPdf'])->name('purchase-orders.export');
        Route::resource('invoices', \App\Http\Controllers\FakturController::class);
        Route::post('/invoices/{invoice}/paid', [\App\Http\Controllers\FakturController::class, 'markAsPaid'])->name('invoices.paid');
        Route::get('/invoices-export', [\App\Http\Controllers\FakturController::class, 'exportPdf'])->name('invoices.export');
        
        // Master Data
        Route::resource('brands', \App\Http\Controllers\MerekController::class);
        Route::resource('units', \App\Http\Controllers\SatuanController::class);
    });

    // --- Group 3: Admin & Owner Only ---
    Route::middleware('role:admin,owner')->group(function () {
        Route::resource('users', \App\Http\Controllers\PenggunaController::class);
        Route::post('/reports/delete-all', [\App\Http\Controllers\PusatLaporanController::class, 'deleteAllData'])->name('reports.delete_all');
    });
});

require __DIR__.'/auth.php';
