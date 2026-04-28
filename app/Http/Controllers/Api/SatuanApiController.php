<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Satuan::all()]); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:units', 'short_name' => 'required']);
        $unit = Satuan::create($request->all());
        return response()->json(['success' => true, 'data' => $unit]);
    }
}
