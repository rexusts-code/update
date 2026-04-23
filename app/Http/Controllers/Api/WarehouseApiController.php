<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Warehouse::all()]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'location' => 'required']);
        $warehouse = Warehouse::create($request->all());
        return response()->json(['success' => true, 'data' => $warehouse]);
    }
}
