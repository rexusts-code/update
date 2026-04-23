<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string|unique:invoices',
            'type' => 'required|in:sales,purchase',
            'total' => 'required|numeric|min:0',
        ]);

        $subtotal = $request->total / 1.11;
        $tax = $request->total - $subtotal;

        Invoice::create([
            'invoice_number' => $request->invoice_number,
            'type' => $request->type,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $request->total,
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil diterbitkan.');
    }

    public function markAsPaid(Invoice $invoice)
    {
        $invoice->update(['payment_status' => 'paid']);
        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil ditandai sebagai lunas.');
    }

    public function exportPdf()
    {
        $invoices = Invoice::latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.invoice_list_pdf', compact('invoices'));
        return $pdf->download('invoice_report_' . date('Y-m-d') . '.pdf');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil dihapus.');
    }
}
