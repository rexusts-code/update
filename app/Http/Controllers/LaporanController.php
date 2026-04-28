<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function profitLoss()
    {
        $transactions = Transaksi::all();
        $income = $transactions->where('type', 'income')->sum('total_price');
        $expense = $transactions->where('type', 'expense')->sum('total_price');
        $profit = $income - $expense;

        // Group by month for chart
        $monthlyData = $transactions->groupBy(function($date) {
            return date('M', strtotime($date->transaction_date));
        })->map(function($month) {
            return [
                'income' => $month->where('type', 'income')->sum('total_price'),
                'expense' => $month->where('type', 'expense')->sum('total_price'),
            ];
        });

        return view('laporan.labarugi', compact('income', 'expense', 'profit', 'monthlyData'));
    }

    public function cashFlow()
    {
        $transactions = Transaksi::with('item')->latest()->get();
        return view('laporan.arus_kas', compact('transactions'));
    }

    public function stockCard(Request $request)
    {
        $items = Barang::all();
        $selectedItem = null;
        $history = collect();

        if ($request->has('item_id')) {
            $selectedItem = Barang::find($request->item_id);
            $history = Transaksi::where('item_id', $request->item_id)->latest()->get();
        }

        return view('laporan.kartu_stok', compact('items', 'selectedItem', 'history'));
    }

    public function exportProfitLoss()
    {
        $transactions = Transaksi::all();
        $income = $transactions->where('type', 'income')->sum('total_price');
        $expense = $transactions->where('type', 'expense')->sum('total_price');
        $profit = $income - $expense;
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.labarugi_pdf', compact('income', 'expense', 'profit'));
        return $pdf->download('profit_loss_report_' . date('Y-m-d') . '.pdf');
    }

    public function exportStockCard(Request $request)
    {
        $item = Barang::findOrFail($request->item_id);
        $history = Transaksi::where('item_id', $item->id)->latest()->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.kartu_stok_pdf', compact('item', 'history'));
        return $pdf->download('stock_card_' . $item->sku . '.pdf');
    }
}
