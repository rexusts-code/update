<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportCenterController extends Controller
{
    public function index()
    {
        return view('reports.center');
    }

    public function exportInventoryCsv()
    {
        return Excel::download(new \App\Exports\ItemsExport, 'inventory_export_' . date('Y-m-d') . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportInventoryPdf()
    {
        $items = Item::with(['warehouse', 'brand', 'unit'])->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.inventory_pdf', compact('items'));
        return $pdf->download('inventory_report_' . date('Y-m-d') . '.pdf');
    }
}
