<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PesananPembelian;
use Illuminate\Http\Request;

class PesananPembelianApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => PesananPembelian::with(['supplier', 'item'])->latest()->get()]); }
    
    public function store(Request $request) {
        $request->validate(['supplier_id' => 'required', 'item_id' => 'required', 'quantity' => 'required|integer|min:1']);
        $po = PesananPembelian::create(array_merge($request->all(), [
            'po_number' => 'PO-' . time(),
            'status' => 'pending',
            'order_date' => now()
        ]));
        return response()->json(['success' => true, 'data' => $po]);
    }
}
