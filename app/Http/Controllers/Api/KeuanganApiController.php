<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class KeuanganApiController extends Controller
{
    public function summary()
    {
        $transactions = Transaksi::all();
        $income = $transactions->where('type', 'income')->sum('total_price');
        $expense = $transactions->where('type', 'expense')->sum('total_price');
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_income' => $income,
                'total_expense' => $expense,
                'profit' => $income - $expense
            ]
        ]);
    }
}
