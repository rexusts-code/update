<?php

namespace App\Http\Controllers;

use App\Models\Merek;
use Illuminate\Http\Request;

class MerekController extends Controller
{
    public function index()
    {
        $brands = Merek::latest()->get();
        return view('merek.daftar', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands',
            'description' => 'nullable|string',
        ]);

        Merek::create($request->all());

        return redirect()->route('brands.index')->with('success', 'Merek (Brand) berhasil ditambahkan.');
    }

    public function destroy(Merek $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Merek (Brand) berhasil dihapus.');
    }
}
