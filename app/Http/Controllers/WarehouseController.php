<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::withCount('items')->latest()->get();
        $items = \App\Models\Item::all();
        return view('warehouses.index', compact('warehouses', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string',
        ]);

        Warehouse::create($request->all());

        return redirect()->route('warehouses.index')->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function show(Warehouse $warehouse)
    {
        $warehouse->load('items');
        return view('warehouses.show', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'contact_person' => 'nullable|string',
        ]);

        $warehouse->update($request->all());

        return redirect()->route('warehouses.index')->with('success', 'Informasi gudang diperbarui.');
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'quantity' => 'required|integer|min:1',
        ]);

        return \DB::transaction(function () use ($request) {
            $item = \App\Models\Item::findOrFail($request->item_id);
            
            // Logic: Deduct from source (if it was attached to one)
            // Note: Our current Item model only has one warehouse_id.
            // If we want a true multi-warehouse stock per item, we need a pivot table.
            // For now, "Transfer" will just change the warehouse_id of the item.
            
            $item->warehouse_id = $request->to_warehouse_id;
            $item->save();

            \App\Models\Transaction::create([
                'item_id' => $item->id,
                'type' => 'expense', // Internal movement
                'quantity' => $request->quantity,
                'total_price' => 0,
                'transaction_date' => now(),
                'note' => 'Transfer Stok ke ' . Warehouse::find($request->to_warehouse_id)->name,
            ]);

            return back()->with('success', 'Barang berhasil dipindahkan ke gudang tujuan.');
        });
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'Gudang berhasil dihapus.');
    }
}
