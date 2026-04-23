@extends('layouts.app', ['title' => 'Laporan Keuangan & Transaksi'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Catatan Keuangan</h2>
            <p class="text-slate-500">Pantau arus kas masuk dan keluar sistem</p>
        </div>
        <button onclick="document.getElementById('modal-transaction').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Catat Transaksi
        </button>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card p-6 border-l-4 border-l-emerald-500">
            <p class="text-slate-500 text-sm font-medium">Total Pendapatan</p>
            <h3 class="text-3xl font-bold text-emerald-600 mt-1">Rp {{ number_format($transactions->where('type', 'income')->sum('total_price'), 0, ',', '.') }}</h3>
        </div>
        <div class="card p-6 border-l-4 border-l-rose-500">
            <p class="text-slate-500 text-sm font-medium">Total Pengeluaran</p>
            <h3 class="text-3xl font-bold text-rose-600 mt-1">Rp {{ number_format($transactions->where('type', 'expense')->sum('total_price'), 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="card overflow-hidden">
        <div class="p-6 border-b border-slate-100 font-bold text-slate-800">Riwayat Transaksi</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Total Harga</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ date('d M Y, H:i', strtotime($trx->transaction_date)) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $trx->item->name }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $trx->note ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($trx->type === 'income')
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded uppercase">Masuk / Jual</span>
                            @else
                                <span class="px-2 py-1 bg-rose-100 text-rose-700 text-[10px] font-bold rounded uppercase">Keluar / Beli</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-700 text-center">
                            {{ $trx->quantity }} unit
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-bold {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('finance.destroy', $trx->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold delete-confirm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada riwayat transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Simple Modal (Hidden by default) -->
<div id="modal-transaction" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-lg p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Catat Transaksi Baru</h3>
            <button onclick="document.getElementById('modal-transaction').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('finance.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Barang</label>
                <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Stok: {{ $item->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Tipe Transaksi</label>
                    <select name="type" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                        <option value="income">Penjualan (Masuk Kas)</option>
                        <option value="expense">Pembelian (Keluar Kas)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah (Unit)</label>
                    <input type="number" name="quantity" required min="1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Total Harga (Rp)</label>
                <input type="number" name="total_price" required min="0" placeholder="Contoh: 500000" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Tanggal & Waktu</label>
                <input type="datetime-local" name="transaction_date" required value="{{ date('Y-m-d\TH:i') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Catatan (Opsional)</label>
                <input type="text" name="note" placeholder="Pembelian stok baru dari supplier" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Transaksi
            </button>
        </form>
    </div>
</div>
@endsection
