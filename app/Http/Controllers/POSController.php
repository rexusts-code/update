<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Setting;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class POSController extends Controller
{
    public function index()
    {
        $items = Item::where('stock', '>', 0)->get();
        $customers = \App\Models\Customer::all();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        return view('pos.index', compact('items', 'customers', 'paymentMethods'));
    }

    public function settings()
    {
        $qris_image = Setting::where('key', 'qris_image')->first()?->value;
        $bank_name = Setting::where('key', 'bank_name')->first()?->value ?? 'BCA';
        $bank_account = Setting::where('key', 'bank_account')->first()?->value ?? '000-000-000';
        return view('pos.settings', compact('qris_image', 'bank_name', 'bank_account'));
    }

    public function updateQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('qris_image')) {
            $path = $request->file('qris_image')->store('qris', 'public');
            
            Setting::updateOrCreate(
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

        Setting::updateOrCreate(['key' => 'bank_name'], ['value' => $request->bank_name]);
        Setting::updateOrCreate(['key' => 'bank_account'], ['value' => $request->bank_account]);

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
            \DB::transaction(function() use ($request) {
                $totalHPP = 0;
                $totalRevenue = $request->total_price;
                
                foreach ($request->items as $cartItem) {
                    $item = Item::where('id', $cartItem['id'])->lockForUpdate()->firstOrFail();
                    
                    if ($item->stock < $cartItem['qty']) {
                        throw new \Exception("Stok barang '{$item->name}' tidak mencukupi (Sisa: {$item->stock})");
                    }

                    // HPP Calculation
                    $totalHPP += ($item->cost_price * $cartItem['qty']);

                    $item->decrement('stock', $cartItem['qty']);
                    \App\Models\Transaction::create([
                        'item_id' => $item->id,
                        'customer_id' => $request->customer_id,
                        'type' => 'income',
                        'quantity' => $cartItem['qty'],
                        'total_price' => $item->price * $cartItem['qty'],
                        'transaction_date' => now(),
                        'note' => 'Penjualan POS',
                        'payment_method' => $request->payment_method ?? 'Tunai',
                        'amount_received' => $request->amount_received ?? ($item->price * $cartItem['qty']),
                        'discount' => $request->discount ?? 0,
                    ]);
                }

                // --- INTEGRASI BUKU BESAR (LEDGER) ---
                $paymentType = $request->payment_method ?? 'Tunai';
                $cashAcc = \App\Models\Account::where('code', str_contains($paymentType, 'Tunai') ? '1-1000' : '1-1100')->first();
                $revAcc = \App\Models\Account::where('code', '4-1000')->first();
                $hppAcc = \App\Models\Account::where('code', '5-1000')->first();
                $invAcc = \App\Models\Account::where('code', '1-1300')->first();

                if ($cashAcc && $revAcc) {
                    $journal = \App\Models\Journal::create([
                        'date' => now(),
                        'description' => 'Penjualan POS - ' . $paymentType,
                        'reference' => 'POS-' . time(),
                    ]);

                    // 1. Kas/Bank (Debit)
                    \App\Models\JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $cashAcc->id,
                        'debit' => $totalRevenue,
                        'credit' => 0
                    ]);

                    // 2. Pendapatan Penjualan (Credit)
                    \App\Models\JournalEntry::create([
                        'journal_id' => $journal->id,
                        'account_id' => $revAcc->id,
                        'debit' => 0,
                        'credit' => $totalRevenue
                    ]);

                    if ($totalHPP > 0 && $hppAcc && $invAcc) {
                        // 3. HPP (Debit)
                        \App\Models\JournalEntry::create([
                            'journal_id' => $journal->id,
                            'account_id' => $hppAcc->id,
                            'debit' => $totalHPP,
                            'credit' => 0
                        ]);

                        // 4. Persediaan Barang (Credit)
                        \App\Models\JournalEntry::create([
                            'journal_id' => $journal->id,
                            'account_id' => $invAcc->id,
                            'debit' => 0,
                            'credit' => $totalHPP
                        ]);
                    }
                }
            });

            return response()->json(['message' => 'Transaksi berhasil']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function history()
    {
        $transactions = \App\Models\Transaction::where('note', 'Penjualan POS')->with('item')->latest()->get();
        return view('pos.history', compact('transactions'));
    }

    public function exportPdf()
    {
        $transactions = \App\Models\Transaction::where('note', 'Penjualan POS')->with('item')->latest()->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pos_history_pdf', compact('transactions'));
        return $pdf->download('pos_sales_report_' . date('Y-m-d') . '.pdf');
    }
}
