<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => StockOpname::with('item')->latest()->get()]); }
    
    public function store(Request $request)
    {
        $request->validate(['item_id' => 'required|exists:items,id', 'physical_qty' => 'required|integer|min:0']);

        try {
            return DB::transaction(function() use ($request) {
                $item = Item::findOrFail($request->item_id);
                $system_qty = $item->stock;
                $variance = $request->physical_qty - $system_qty;

                $opname = StockOpname::create([
                    'item_id' => $request->item_id,
                    'system_qty' => $system_qty,
                    'physical_qty' => $request->physical_qty,
                    'variance' => $variance,
                    'opname_date' => now(),
                ]);

                $item->stock = $request->physical_qty;
                $item->save();

                Transaction::create([
                    'item_id' => $item->id,
                    'type' => $variance >= 0 ? 'expense' : 'income',
                    'quantity' => abs($variance),
                    'total_price' => abs($variance) * $item->price,
                    'transaction_date' => now(),
                    'note' => 'Adjustment via API API (Opname)',
                ]);

                return response()->json(['success' => true, 'data' => $opname]);
            });
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
