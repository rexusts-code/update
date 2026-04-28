<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DasborController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 30); // Default 30 days
        $startDate = now()->subDays($period);

        $itemCount = Barang::count();
        $totalStock = Barang::sum('stock');
        $lowStockCount = Barang::whereColumn('stock', '<=', 'min_stock')->count();
        $totalIncome = Transaksi::where('type', 'income')->where('transaction_date', '>=', $startDate)->sum('total_price');
        $totalExpense = Transaksi::where('type', 'expense')->where('transaction_date', '>=', $startDate)->sum('total_price');

        // Recent Transactions
        $recentTransactions = Transaksi::with('item')->latest()->take(5)->get();

        // Chart Data (Last 6 Months or based on period) - DB Agnostic
        $driver = \DB::connection()->getDriverName();
        $query = Transaksi::where('type', 'income')
            ->where('transaction_date', '>=', now()->subMonths(6));

        if ($driver == 'pgsql') {
            $monthlySales = $query
                ->selectRaw("to_char(transaction_date, 'MM') as month, SUM(total_price) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } elseif ($driver == 'sqlite') {
            $monthlySales = $query
                ->selectRaw("strftime('%m', transaction_date) as month, SUM(total_price) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } else {
            // MySQL
            $monthlySales = $query
                ->selectRaw("DATE_FORMAT(transaction_date, '%m') as month, SUM(total_price) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }
        
        $labels = $monthlySales->map(fn($m) => \Carbon\Carbon::create()->month((int)$m->month)->format('M'))->toArray();
        $sales = $monthlySales->pluck('total')->toArray();

        return view('dasbor', compact(
            'itemCount', 
            'totalStock', 
            'lowStockCount', 
            'totalIncome', 
            'totalExpense',
            'recentTransactions',
            'labels',
            'sales',
            'period'
        ));
    }
}
