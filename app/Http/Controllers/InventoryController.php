<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Item::with(['warehouse', 'brand', 'unit'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        $items = $query->get();
        $warehouses = \App\Models\Warehouse::all();
        
        return view('inventory.index', compact('items', 'warehouses'));
    }

    public function create()
    {
        $warehouses = \App\Models\Warehouse::all();
        $brands = \App\Models\Brand::all();
        $units = \App\Models\Unit::all();
        return view('inventory.create', compact('warehouses', 'brands', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:items,sku',
            'category' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'min_stock' => 'integer|min:0',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'sku.unique' => 'SKU / Kode Barang ini sudah terdaftar. Gunakan kode lain.',
            'name.required' => 'Nama barang wajib diisi.',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_file')) {
            $imageName = time() . '.' . $request->image_file->extension();
            $request->image_file->move(public_path('images/items'), $imageName);
            $data['image'] = '/images/items/' . $imageName;
        }

        \App\Models\Item::create($data);

        return redirect()->route('inventory.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(\App\Models\Item $inventory)
    {
        $item = $inventory;
        $warehouses = \App\Models\Warehouse::all();
        $brands = \App\Models\Brand::all();
        $units = \App\Models\Unit::all();
        return view('inventory.edit', compact('item', 'warehouses', 'brands', 'units'));
    }

    public function update(Request $request, \App\Models\Item $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:items,sku,' . $inventory->id,
            'category' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'min_stock' => 'integer|min:0',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'sku.unique' => 'SKU / Kode Barang ini sudah terdaftar. Gunakan kode lain.',
            'name.required' => 'Nama barang wajib diisi.',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_file')) {
            $imageName = time() . '.' . $request->image_file->extension();
            $request->image_file->move(public_path('images/items'), $imageName);
            $data['image'] = '/images/items/' . $imageName;
        }

        $inventory->update($data);

        return redirect()->route('inventory.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(\App\Models\Item $inventory)
    {
        if ($inventory->transactions()->count() > 0) {
            return back()->with('error', 'Barang tidak bisa dihapus karena sudah memiliki riwayat transaksi. Silakan arsipkan atau ubah stoknya saja.');
        }
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Barang berhasil dihapus.');
    }
}
