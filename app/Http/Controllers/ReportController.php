<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function profitLoss()
    {
        $transactions = Transaction::all();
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

        return view('reports.profit_loss', compact('income', 'expense', 'profit', 'monthlyData'));
    }

    public function cashFlow()
    {
        $transactions = Transaction::with('item')->latest()->get();
        return view('reports.cash_flow', compact('transactions'));
    }

    public function stockCard(Request $request)
    {
        $items = Item::all();
        $selectedItem = null;
        $history = collect();

        if ($request->has('item_id')) {
            $selectedItem = Item::find($request->item_id);
            $history = Transaction::where('item_id', $request->item_id)->latest()->get();
        }

        return view('reports.stock_card', compact('items', 'selectedItem', 'history'));
    }

    public function exportProfitLoss()
    {
        $transactions = Transaction::all();
        $income = $transactions->where('type', 'income')->sum('total_price');
        $expense = $transactions->where('type', 'expense')->sum('total_price');
        $profit = $income - $expense;
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.profit_loss_pdf', compact('income', 'expense', 'profit'));
        return $pdf->download('profit_loss_report_' . date('Y-m-d') . '.pdf');
    }

    public function exportStockCard(Request $request)
    {
        $item = Item::findOrFail($request->item_id);
        $history = Transaction::where('item_id', $item->id)->latest()->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.stock_card_pdf', compact('item', 'history'));
        return $pdf->download('stock_card_' . $item->sku . '.pdf');
    }
}
