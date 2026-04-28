<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PusatLaporanController extends Controller
{
    public function index()
    {
        return view('laporan.pusat');
    }

    public function exportInventoryCsv()
    {
        return Excel::download(new \App\Exports\ItemsExport, 'inventory_export_' . date('Y-m-d') . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportInventoryPdf()
    {
        $items = Barang::with(['warehouse', 'brand', 'unit'])->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.persediaan_pdf', compact('items'));
        return $pdf->download('inventory_report_' . date('Y-m-d') . '.pdf');
    }

    public function deleteAllData()
    {
        if (!in_array(auth()->user()->role, ['admin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk aksi ini.');
        }

        try {
            if (\DB::connection()->getDriverName() === 'mysql') {
    \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
}

            \DB::table('journal_entries')->truncate();
            \DB::table('journals')->truncate();
            \DB::table('debts')->truncate();
            \DB::table('transactions')->truncate();
            \DB::table('purchase_orders')->truncate();
            \DB::table('invoices')->truncate();
            \DB::table('stock_opnames')->truncate();
            \DB::table('items')->truncate();
            \DB::table('customers')->truncate();
            \DB::table('suppliers')->truncate();

            if (\DB::connection()->getDriverName() === 'mysql') {
    \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
}

            return redirect()->route('reports.center')->with('success', 'Semua data operasional berhasil dihapus.');
        } catch (\Exception $e) {
            if (\DB::connection()->getDriverName() === 'mysql') {
    \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
}
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
