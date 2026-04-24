<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;

class FinanceController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('item')->latest()->get();
        $items = Item::all();
        return view('finance.index', compact('transactions', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:income,expense',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        Transaction::create($request->all());

        // Update item stock
        $item = Item::find($request->item_id);
        if ($request->type === 'income') {
            $item->stock -= $request->quantity;
        } else {
            $item->stock += $request->quantity;
        }
        $item->save();

        return redirect()->route('finance.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroy(Transaction $finance)
    {
        $transaction = $finance;
        $item = $transaction->item;
        
        if ($item) {
            if ($transaction->type === 'income') {
                $item->stock += $transaction->quantity;
            } else {
                $item->stock -= $transaction->quantity;
            }
            $item->save();
        }

        $transaction->delete();
        return redirect()->route('finance.index')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }
}
