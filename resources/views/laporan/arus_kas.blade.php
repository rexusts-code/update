@extends('layouts.app', ['title' => 'Laporan Arus Kas'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Jurnal Arus Kas</h2>
            <p class="text-slate-500">Riwayat lengkap uang masuk dan keluar</p>
        </div>
        <button onclick="window.print()" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-2.5 rounded-xl font-bold transition-all">
            <i data-lucide="printer" class="w-5 h-5"></i>
            Cetak Laporan
        </button>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Masuk</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Keluar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transactions as $trx)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $trx->transaction_date }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $trx->item->name }}</div>
                            <div class="text-xs text-slate-400">{{ $trx->note }}</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($trx->type === 'income')
                                <span class="font-bold text-emerald-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($trx->type === 'expense')
                                <span class="font-bold text-rose-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
