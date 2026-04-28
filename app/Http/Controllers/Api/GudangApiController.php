<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gudang;
use Illuminate\Http\Request;

class GudangApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Gudang::all()]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'location' => 'required']);
        $warehouse = Gudang::create($request->all());
        return response()->json(['success' => true, 'data' => $warehouse]);
    }
}
