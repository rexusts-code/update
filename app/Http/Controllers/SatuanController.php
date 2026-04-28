<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $units = Satuan::latest()->get();
        return view('satuan.daftar', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:units',
            'short_name' => 'required|string|max:10',
        ]);

        Satuan::create($request->all());

        return redirect()->route('units.index')->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function destroy(Satuan $unit)
    {
        $unit->delete();
        return redirect()->route('units.index')->with('success', 'Satuan berhasil dihapus.');
    }
}
