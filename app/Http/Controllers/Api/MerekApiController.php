<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merek;
use Illuminate\Http\Request;

class MerekApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Merek::all()]); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:brands']);
        $brand = Merek::create($request->all());
        return response()->json(['success' => true, 'data' => $brand]);
    }
    public function destroy($id) {
        Merek::destroy($id);
        return response()->json(['success' => true, 'message' => 'Brand deleted']);
    }
}
