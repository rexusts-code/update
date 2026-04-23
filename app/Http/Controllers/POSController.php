<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class POSController extends Controller
{
    public function index()
    {
        $items = Item::where('stock', '>', 0)->get();
        $customers = \App\Models\Customer::all();
        return view('pos.index', compact('items', 'customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:items,id',
            'items.*.qty' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        try {
            \DB::transaction(function() use ($request) {
                foreach ($request->items as $cartItem) {
                    $item = Item::where('id', $cartItem['id'])->lockForUpdate()->firstOrFail();
                    
                    if ($item->stock < $cartItem['qty']) {
                        throw new \Exception("Stok barang '{$item->name}' tidak mencukupi (Sisa: {$item->stock})");
                    }

                    $item->decrement('stock', $cartItem['qty']);
                    \App\Models\Transaction::create([
                        'item_id' => $item->id,
                        'customer_id' => $request->customer_id,
                        'type' => 'income',
                        'quantity' => $cartItem['qty'],
                        'total_price' => $item->price * $cartItem['qty'],
                        'transaction_date' => now(),
                        'note' => 'Penjualan POS',
                    ]);
                }
            });

            return response()->json(['message' => 'Transaksi berhasil']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function history()
    {
        $transactions = \App\Models\Transaction::where('note', 'Penjualan POS')->with('item')->latest()->get();
        return view('pos.history', compact('transactions'));
    }

    public function exportPdf()
    {
        $transactions = \App\Models\Transaction::where('note', 'Penjualan POS')->with('item')->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pos_history_pdf', compact('transactions'));
        return $pdf->download('pos_sales_report_' . date('Y-m-d') . '.pdf');
    }
}
