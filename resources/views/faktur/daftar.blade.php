@extends('layouts.app', ['title' => 'Manajemen Faktur & Invoice'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Faktur</h2>
            <p class="text-slate-500">Rekam penagihan dan pembayaran transaksi</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('invoices.export') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20">
                <i data-lucide="file-down" class="w-5 h-5"></i>
                Ekspor Laporan
            </a>
            <button onclick="document.getElementById('modal-invoice').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                <i data-lucide="receipt" class="w-5 h-5"></i>
                Buat Faktur Baru
            </button>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">No. Faktur</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Total</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $invoice->invoice_number }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 {{ $invoice->type === 'sales' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }} text-[10px] font-bold rounded uppercase">
                                {{ $invoice->type === 'sales' ? 'Penjualan' : 'Pembelian' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-slate-900 text-right">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($invoice->payment_status === 'paid')
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Lunas</span>
                            @else
                                <span class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-full">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center flex items-center justify-center gap-2">
                            @if($invoice->payment_status === 'unpaid')
                                <form action="{{ route('invoices.paid', $invoice->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-all">Set Lunas</button>
                                </form>
                            @endif
                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 text-sm font-bold delete-confirm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada data faktur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Invoice -->
<div id="modal-invoice" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Buat Faktur Manual</h3>
            <button onclick="document.getElementById('modal-invoice').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('invoices.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nomor Faktur</label>
                <input type="text" name="invoice_number" required value="INV-{{ time() }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Tipe Faktur</label>
                <select name="type" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <option value="sales">Faktur Penjualan</option>
                    {{-- <option value="purchase">Faktur Pembelian</option> --}}
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Total Nilai (Sudah Termasuk PPN)</label>
                <input type="number" name="total" required placeholder="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Terbitkan Faktur
            </button>
        </form>
    </div>
</div>
@endsection
