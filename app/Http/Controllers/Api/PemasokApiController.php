<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokApiController extends Controller
{
    public function index()
    {
        return response()->json(['success' => true, 'data' => Pemasok::all()]);
    }
}
