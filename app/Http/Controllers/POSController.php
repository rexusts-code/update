<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengaturan;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class POSController extends Controller
{
    public function selector()
    {
        return view('pos.selector');
    }

    public function index(Request $request)
    {
        $mode = $request->query('mode', 'offline');
        $items = Barang::where('stock', '>', 0)->with('brand')->get();
        $customers = \App\Models\Pelanggan::all();
        $paymentMethods = MetodePembayaran::where('is_active', true)->get();
        return view('pos.daftar', compact('items', 'customers', 'paymentMethods', 'mode'));
    }

    public function settings()
    {
        $qris_image = Pengaturan::where('key', 'qris_image')->first()?->value;
        $bank_name = Pengaturan::where('key', 'bank_name')->first()?->value ?? 'BCA';
        $bank_account = Pengaturan::where('key', 'bank_account')->first()?->value ?? '000-000-000';
        return view('pos.pengaturan', compact('qris_image', 'bank_name', 'bank_account'));
    }

    public function updateQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('qris_image')) {
            $path = $request->file('qris_image')->store('qris', 'public');
            
            Pengaturan::updateOrCreate(
                ['key' => 'qris_image'],
                ['value' => $path]
            );

            return back()->with('success', 'Gambar QRIS berhasil diperbarui');
        }

        return back()->with('error', 'Gagal mengunggah gambar');
    }

    public function updateBank(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:50',
            'bank_account' => 'required|string|max:50',
        ]);

        Pengaturan::updateOrCreate(['key' => 'bank_name'], ['value' => $request->bank_name]);
        Pengaturan::updateOrCreate(['key' => 'bank_account'], ['value' => $request->bank_account]);

        return back()->with('success', 'Informasi Bank berhasil diperbarui');
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:items,id',
            'items.*.qty' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        try {
            $ref = 'POS-' . time();
            \DB::transaction(function() use ($request, $ref) {
                $totalHPP = 0;
                $totalRevenue = $request->total_price;
                
                foreach ($request->items as $cartItem) {
                    $item = Barang::where('id', $cartItem['id'])->lockForUpdate()->firstOrFail();
                    
                    if ($item->stock < $cartItem['qty']) {
                        throw new \Exception("Stok barang '{$item->name}' tidak mencukupi (Sisa: {$item->stock})");
                    }

                    // HPP Calculation
                    $totalHPP += ($item->cost_price * $cartItem['qty']);

                    $item->decrement('stock', $cartItem['qty']);
                    $posMode = $request->mode === 'online' ? 'Online' : 'Offline';
                    \App\Models\Transaksi::create([
                        'item_id' => $item->id,
                        'customer_id' => $request->customer_id,
                        'type' => 'income',
                        'quantity' => $cartItem['qty'],
                        'total_price' => $item->price * $cartItem['qty'],
                        'transaction_date' => now(),
                        'note' => 'Penjualan POS ' . $posMode,
                        'payment_method' => $request->payment_method ?? 'Tunai',
                        'amount_received' => $request->amount_received ?? ($item->price * $cartItem['qty']),
                        'discount' => $request->discount ?? 0,
                        'reference' => $ref,
                    ]);
                }

                // --- INTEGRASI BUKU BESAR (LEDGER) ---
                $paymentType = $request->payment_method ?? 'Tunai';
                $cashAcc = \App\Models\Akun::where('code', str_contains($paymentType, 'Tunai') ? '1-1000' : '1-1100')->first();
                $revAcc = \App\Models\Akun::where('code', '4-1000')->first();
                $hppAcc = \App\Models\Akun::where('code', '5-1000')->first();
                $invAcc = \App\Models\Akun::where('code', '1-1300')->first();

                if ($cashAcc && $revAcc) {
                    $ref = 'POS-' . time();
                    $journal = \App\Models\Jurnal::create([
                        'date' => now(),
                        'description' => 'Penjualan POS - ' . $paymentType,
                        'reference' => $ref,
                    ]);

                    // 1. Kas/Bank (Debit)
                    \App\Models\EntriJurnal::create([
                        'journal_id' => $journal->id,
                        'account_id' => $cashAcc->id,
                        'debit' => $totalRevenue,
                        'credit' => 0
                    ]);

                    // 2. Pendapatan Penjualan (Credit)
                    \App\Models\EntriJurnal::create([
                        'journal_id' => $journal->id,
                        'account_id' => $revAcc->id,
                        'debit' => 0,
                        'credit' => $totalRevenue
                    ]);

                    if ($totalHPP > 0 && $hppAcc && $invAcc) {
                        // 3. HPP (Debit)
                        \App\Models\EntriJurnal::create([
                            'journal_id' => $journal->id,
                            'account_id' => $hppAcc->id,
                            'debit' => $totalHPP,
                            'credit' => 0
                        ]);

                        // 4. Persediaan Barang (Credit)
                        \App\Models\EntriJurnal::create([
                            'journal_id' => $journal->id,
                            'account_id' => $invAcc->id,
                            'debit' => 0,
                            'credit' => $totalHPP
                        ]);
                    }
                }
            });

            return response()->json([
                'message' => 'Transaksi berhasil',
                'transaction_id' => $ref
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function history()
    {
        $transactions = \App\Models\Transaksi::where('note', 'like', 'Penjualan POS%')
            ->with('item')
            ->latest()
            ->get()
            ->groupBy('reference');
            
        return view('pos.riwayat', compact('transactions'));
    }

    public function exportPdf()
    {
        $transactions = \App\Models\Transaksi::where('note', 'like', 'Penjualan POS%')->with('item')->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pos_riwayat_pdf', compact('transactions'));
        return $pdf->download('pos_sales_report_' . date('Y-m-d') . '.pdf');
    }

    public function returns()
    {
        // Group recent sales by reference to show them as one transaction with multiple items
        $transactions = \App\Models\Transaksi::where('note', 'like', 'Penjualan POS%')
            ->with('item')
            ->latest()
            ->take(200) // Increase take since we are grouping
            ->get()
            ->groupBy('reference');
            
        return view('pos.returns', compact('transactions'));
    }

    public function processReturn(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string'
        ]);

        $transaction = \App\Models\Transaksi::findOrFail($request->transaction_id);
        
        if ($request->quantity > $transaction->quantity) {
            return back()->with('error', 'Jumlah retur melebihi jumlah penjualan!');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($transaction, $request) {
            // 1. Balikin Stok
            $item = $transaction->item;
            $item->increment('stock', $request->quantity);

            // 2. Catat Transaksi Pengeluaran (Refund)
            $refundAmount = ($transaction->total_price / $transaction->quantity) * $request->quantity;
            
            $refundNote = 'Retur: ' . $transaction->note . ' (' . $request->reason . ')';
            if ($request->refund_bank_name) {
                $refundNote .= ' | Refund ke: ' . $request->refund_bank_name . ' - ' . $request->refund_bank_account . ' (a.n ' . $request->refund_bank_owner . ')';
            }

            \App\Models\Transaksi::create([
                'item_id' => $item->id,
                'customer_id' => $transaction->customer_id,
                'type' => 'expense',
                'quantity' => $request->quantity,
                'total_price' => $refundAmount,
                'transaction_date' => now(),
                'note' => $refundNote,
                'payment_method' => $transaction->payment_method,
            ]);

            // 3. Update transaksi asli dengan status retur & alasan (Tetap simpan harga asli untuk history)
            $statusText = $request->quantity == $transaction->quantity ? 'DIRETUR TOTAL' : 'DIRETUR SEBAGIAN: ' . $request->quantity . ' Unit';
            $refundInfo = '';
            if ($request->refund_bank_name) {
                $refundInfo = ' | Refund ke: ' . $request->refund_bank_name . ' - ' . $request->refund_bank_account . ' (a.n ' . $request->refund_bank_owner . ')';
            }
            
            $transaction->update([
                'note' => $transaction->note . ' (' . $statusText . ' | Alasan: ' . ($request->reason ?: '-') . $refundInfo . ')',
            ]);
        });

        return back()->with('success', 'Barang berhasil diretur dan stok telah diperbarui.');
    }
}
