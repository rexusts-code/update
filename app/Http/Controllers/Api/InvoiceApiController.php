<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceApiController extends Controller
{
    public function index() { return response()->json(['success' => true, 'data' => Invoice::with('customer')->latest()->get()]); }
}
