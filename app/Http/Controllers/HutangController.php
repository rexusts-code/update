<?php

namespace App\Http\Controllers;

use App\Models\Hutang;
use Illuminate\Http\Request;

class HutangController extends Controller
{
    public function index()
    {
        $debts = \DB::table('debts')->latest()->get(); // Using DB table as model might not have been created properly
        return view('debts.daftar', compact('debts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:hutang,piutang',
            'subject_name' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        \DB::table('debts')->insert([
            'type' => $request->type,
            'subject_name' => $request->subject_name,
            'amount' => $request->amount,
            'paid_amount' => 0,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'note' => $request->note,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('debts.index')->with('success', 'Catatan Hutang/Piutang berhasil disimpan.');
    }

    public function pay(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $debt = \DB::table('debts')->where('id', $id)->first();
        $remaining = $debt->amount - $debt->paid_amount;

        if ($request->amount > $remaining) {
            return back()->with('error', 'Jumlah pembayaran melebihi sisa hutang/piutang. Sisa: Rp ' . number_format($remaining, 0, ',', '.'));
        }

        $newPaidAmount = $debt->paid_amount + $request->amount;
        $status = $newPaidAmount >= $debt->amount ? 'paid' : 'pending';

        \DB::table('debts')->where('id', $id)->update([
            'paid_amount' => $newPaidAmount,
            'status' => $status,
            'updated_at' => now(),
        ]);

        return redirect()->route('debts.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function exportPdf()
    {
        $debts = \DB::table('debts')->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.debt_report_pdf', compact('debts'));
        return $pdf->download('debt_receivable_report_' . date('Y-m-d') . '.pdf');
    }

    public function destroy($id)
    {
        \DB::table('debts')->where('id', $id)->delete();
        return redirect()->route('debts.index')->with('success', 'Catatan berhasil dihapus.');
    }
}
