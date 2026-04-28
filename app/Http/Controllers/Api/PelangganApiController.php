<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Pelanggan::all()]);
    }
}
