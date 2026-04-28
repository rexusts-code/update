@extends('layouts.app', ['title' => 'Manajemen Pembelian (PO)'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Pesanan Pembelian</h2>
            <p class="text-slate-500">Kelola pemesanan barang ke pemasok/supplier</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('purchase-orders.export') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20">
                <i data-lucide="file-down" class="w-5 h-5"></i>
                Ekspor Laporan
            </a>
            <button onclick="document.getElementById('modal-po').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                <i data-lucide="file-plus" class="w-5 h-5"></i>
                Buat PO Baru
            </button>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">No. PO</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Pemasok & Barang</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pos as $po)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-blue-600">{{ $po->po_number }}</td>
                        <td class="px-6 py-4">
                            <div class="text-slate-900 font-medium">{{ $po->supplier->name ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $po->item->name ?? '-' }} ({{ $po->quantity }} Unit)</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ date('d M Y', strtotime($po->order_date)) }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-800">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($po->status === 'received')
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Diterima</span>
                            @else
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">Menunggu</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center flex items-center justify-center gap-2">
                            @if($po->status === 'pending')
                                <form action="{{ route('purchase-orders.receive', $po->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-xs font-bold hover:bg-emerald-600 hover:text-white transition-all">Terima Barang</button>
                                </form>
                            @endif
                            <form action="{{ route('purchase-orders.destroy', $po->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-sm font-bold delete-confirm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada data Pesanan Pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal PO -->
<div id="modal-po" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Buat Purchase Order</h3>
            <button onclick="document.getElementById('modal-po').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('purchase-orders.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nomor PO</label>
                <input type="text" name="po_number" required value="PO-{{ time() }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Pemasok</label>
                <select name="supplier_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Barang</label>
                <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah (Unit)</label>
                <input type="number" name="quantity" required min="1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Tanggal Pemesanan</label>
                <input type="date" name="order_date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Total Nilai (Rp)</label>
                <input type="number" name="total_amount" required placeholder="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Buat Pesanan
            </button>
        </form>
    </div>
</div>
@endsection
