<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Unit::all()]); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:units', 'short_name' => 'required']);
        $unit = Unit::create($request->all());
        return response()->json(['success' => true, 'data' => $unit]);
    }
}
