<?php

namespace App\Http\Controllers;

use App\Models\PesananPembelian;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class PesananPembelianController extends Controller
{
    public function index()
    {
        $pos = PesananPembelian::with(['supplier', 'item'])->latest()->get();
        $suppliers = Pemasok::all();
        $items = \App\Models\Barang::all();
        return view('pesanan-pembelian.daftar', compact('pos', 'suppliers', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'po_number' => 'required|string|unique:purchase_orders',
            'supplier_id' => 'required|exists:suppliers,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'order_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
        ]);

        PesananPembelian::create([
            'po_number' => $request->po_number,
            'supplier_id' => $request->supplier_id,
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
            'order_date' => $request->order_date,
            'status' => 'pending',
            'total_amount' => $request->total_amount,
        ]);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function receive(PesananPembelian $purchase_order)
    {
        if ($purchase_order->status === 'received') {
            return back()->with('error', 'PO ini sudah diterima sebelumnya.');
        }

        return \DB::transaction(function () use ($purchase_order) {
            $purchase_order->update(['status' => 'received']);

            // Update item stock
            $item = $purchase_order->item;
            $item->increment('stock', $purchase_order->quantity);

            // Record transaction
            \App\Models\Transaksi::create([
                'item_id' => $item->id,
                'type' => 'expense',
                'quantity' => $purchase_order->quantity,
                'total_price' => $purchase_order->total_amount,
                'transaction_date' => now(),
                'note' => 'Penerimaan Stok dari PO ' . $purchase_order->po_number,
            ]);

            return redirect()->route('purchase-orders.index')->with('success', 'Barang telah diterima dan stok diperbarui.');
        });
    }

    public function exportPdf()
    {
        $pos = PesananPembelian::with(['supplier', 'item'])->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.po_list_pdf', compact('pos'));
        return $pdf->download('purchase_order_report_' . date('Y-m-d') . '.pdf');
    }

    public function destroy(PesananPembelian $purchase_order)
    {
        $purchase_order->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dihapus.');
    }
}
