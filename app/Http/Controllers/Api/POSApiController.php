<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:items,id',
            'items.*.qty' => 'required|integer|min:1',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        try {
            DB::transaction(function() use ($request) {
                foreach ($request->items as $cartItem) {
                    $item = Barang::where('id', $cartItem['id'])->lockForUpdate()->firstOrFail();
                    
                    if ($item->stock < $cartItem['qty']) {
                        throw new \Exception("Stok barang '{$item->name}' tidak mencukupi");
                    }

                    $item->decrement('stock', $cartItem['qty']);
                    Transaksi::create([
                        'item_id' => $item->id,
                        'customer_id' => $request->customer_id,
                        'type' => 'income',
                        'quantity' => $cartItem['qty'],
                        'total_price' => $item->price * $cartItem['qty'],
                        'transaction_date' => now(),
                        'note' => 'Penjualan POS (via API)',
                    ]);
                }
            });

            return response()->json(['success' => true, 'message' => 'Transaksi berhasil']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
