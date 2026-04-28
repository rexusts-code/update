@extends('layouts.app', ['title' => 'Kartu Stok Barang'])

@section('content')
<div class="space-y-8">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">Kartu Stok</h2>
        <p class="text-slate-500">Mutasi mendetail masuk dan keluar per barang</p>
    </div>

    <div class="card p-6">
        <form action="{{ route('reports.stock_card') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <option value="">Pilih Barang untuk Dilihat...</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }} (SKU: {{ $item->sku }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                Tampilkan
            </button>
        </form>
    </div>

    @if($selectedItem)
    <div class="card overflow-hidden">
        <div class="p-6 bg-slate-50/50 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900">{{ $selectedItem->name }}</h3>
                <p class="text-xs text-slate-500">SKU: {{ $selectedItem->sku }} | Stok Saat Ini: <b>{{ $selectedItem->stock }}</b></p>
            </div>
            <a href="{{ route('reports.stock_card.export', ['item_id' => $selectedItem->id]) }}" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-lg text-xs font-bold transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Cetak Kartu Stok
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Qty</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($history as $trx)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $trx->transaction_date }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 {{ $trx->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} text-[10px] font-bold rounded uppercase">
                                {{ $trx->type === 'income' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-slate-900">{{ $trx->quantity }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $trx->note }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
