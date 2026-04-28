<?php

namespace App\Http\Controllers;

use App\Models\Faktur;
use Illuminate\Http\Request;

class FakturController extends Controller
{
    public function index()
    {
        $invoices = Faktur::latest()->get();
        return view('faktur.daftar', compact('invoices'));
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

        Faktur::create([
            'invoice_number' => $request->invoice_number,
            'type' => $request->type,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $request->total,
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil diterbitkan.');
    }

    public function markAsPaid(Faktur $invoice)
    {
        $invoice->update(['payment_status' => 'paid']);
        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil ditandai sebagai lunas.');
    }

    public function exportPdf()
    {
        $invoices = Faktur::latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.invoice_list_pdf', compact('invoices'));
        return $pdf->download('invoice_report_' . date('Y-m-d') . '.pdf');
    }

    public function destroy(Faktur $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Faktur berhasil dihapus.');
    }
}
