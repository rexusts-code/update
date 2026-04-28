<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;

class KeuanganController extends Controller
{
    public function index()
    {
        $transactions = Transaksi::with('item')->latest()->get();
        $items = Barang::all();
        return view('finance.daftar', compact('transactions', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:income,expense',
            'payment_method' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        Transaksi::create($request->all());

        // Update item stock
        $item = Barang::findOrFail($request->item_id);
        if ($request->type === 'income') {
            $item->stock -= $request->quantity;
        } else {
            $item->stock += $request->quantity;
        }
        $item->save();

        return redirect()->route('finance.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function update(Request $request, Transaksi $finance)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:income,expense',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        \DB::transaction(function() use ($request, $finance) {
            $oldItem = Barang::find($finance->item_id);
            $oldQty = $finance->quantity;
            $oldType = $finance->type;
            
            // Perbarui data transaksi terlebih dahulu
            $finance->update($request->all());

            // Hanya update stok jika Item, Quantity, atau Type berubah
            if ($oldItem->id != $request->item_id || $oldQty != $request->quantity || $oldType != $request->type) {
                // 1. Revert stok lama
                if ($oldType === 'income') {
                    $oldItem->stock += $oldQty;
                } else {
                    $oldItem->stock -= $oldQty;
                }
                $oldItem->save();

                // 2. Terapkan stok baru
                $newItem = Barang::find($request->item_id);
                if ($newItem) {
                    if ($request->type === 'income') {
                        $newItem->stock -= $request->quantity;
                    } else {
                        $newItem->stock += $request->quantity;
                    }
                    $newItem->save();
                }
            }
        });

        return redirect()->route('finance.index')->with('success', 'Transaksi berhasil diperbarui dan stok disesuaikan.');
    }

    public function destroy(Transaksi $finance)
    {
        $transaction = $finance;

        if ($transaction->type !== 'income') {
            return redirect()->back()->with('error', 'Transaksi pengeluaran (beli) tidak dapat dihapus demi keamanan data audit.');
        }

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
