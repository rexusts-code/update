<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faktur;
use Illuminate\Http\Request;

class FakturApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Faktur::with('customer')->latest()->get()]); }
}
