@extends('layouts.app', ['title' => 'Riwayat Penjualan POS'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Riwayat Penjualan (Kasir)</h2>
            <p class="text-slate-500">Daftar transaksi yang dilakukan melalui modul POS</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('pos.export') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20">
                <i data-lucide="file-down" class="w-5 h-5"></i>
                Ekspor Laporan PDF
            </a>
            <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Buka Kasir
            </a>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Metode</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $trx->transaction_date }}</td>
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $trx->item->name }}</td>
                        <td class="px-6 py-4 text-center">{{ $trx->quantity }} Unit</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase {{ $trx->payment_method == 'cash' ? 'bg-emerald-50 text-emerald-600' : ($trx->payment_method == 'qris' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600') }}">
                                {{ $trx->payment_method ?? 'cash' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-black text-emerald-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada riwayat penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
