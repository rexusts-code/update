<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class InventoryApiController extends Controller
{
    public function index()
    {
        $items = Item::with(['warehouse', 'brand', 'unit'])->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    public function show($id)
    {
        $item = Item::with(['warehouse', 'brand', 'unit', 'transactions'])->find($id);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $item]);
    }
}
