<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\OpnameStok;
use Illuminate\Http\Request;

class OpnameStokController extends Controller
{
    public function index()
    {
        $opnames = OpnameStok::with('item')->latest()->get();
        $items = Barang::all();
        return view('stock-opname.daftar', compact('opnames', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'physical_qty' => 'required|integer|min:0',
            'note' => 'nullable|string',
        ]);

        $item = Barang::findOrFail($request->item_id);
        $system_qty = $item->stock;
        $variance = $request->physical_qty - $system_qty;

        OpnameStok::create([
            'item_id' => $request->item_id,
            'system_qty' => $system_qty,
            'physical_qty' => $request->physical_qty,
            'variance' => $variance,
            'note' => $request->note,
            'opname_date' => now(),
        ]);

        // Update item stock to match physical count
        $item->stock = $request->physical_qty;
        $item->save();

        // Record Transaction as Adjustment
        \App\Models\Transaksi::create([
            'item_id' => $item->id,
            'type' => $variance >= 0 ? 'expense' : 'income', // expense = stock in, income = stock out (for consistency with finance controller)
            'quantity' => abs($variance),
            'total_price' => abs($variance) * $item->price,
            'transaction_date' => now(),
            'note' => 'Penyesuaian Stok (Opname): ' . ($variance >= 0 ? 'Surplus' : 'Selisih Kurang'),
        ]);

        return redirect()->route('stock-opname.index')->with('success', 'Stok opname berhasil dicatat dan stok diperbarui.');
    }

    public function destroy(OpnameStok $stock_opname)
    {
        $stock_opname->delete();
        return redirect()->route('stock-opname.index')->with('success', 'Riwayat opname berhasil dihapus.');
    }

    public function exportPdf()
    {
        $opnames = OpnameStok::with('item')->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.opname_pdf', compact('opnames'));
        return $pdf->download('stock_opname_report_' . date('Y-m-d') . '.pdf');
    }
}
