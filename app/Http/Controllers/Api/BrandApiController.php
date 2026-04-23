<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Brand::all()]); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:brands']);
        $brand = Brand::create($request->all());
        return response()->json(['success' => true, 'data' => $brand]);
    }
    public function destroy($id) {
        Brand::destroy($id);
        return response()->json(['success' => true, 'message' => 'Brand deleted']);
    }
}
