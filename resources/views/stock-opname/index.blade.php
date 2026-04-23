@extends('layouts.app', ['title' => 'Stok Opname (Penyesuaian Stok)'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Riwayat Stok Opname</h2>
            <p class="text-slate-500">Cocokkan data sistem dengan stok fisik di gudang</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('stock-opname.export') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20">
                <i data-lucide="file-down" class="w-5 h-5"></i>
                Ekspor PDF
            </a>
            <button onclick="document.getElementById('modal-opname').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                Buat Opname Baru
            </button>
        </div>
    </div>

    <!-- Opname Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Sistem</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Fisik</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Selisih</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Catatan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opnames as $opname)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ date('d M Y, H:i', strtotime($opname->opname_date)) }}
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900">{{ $opname->item->name }}</td>
                        <td class="px-6 py-4 text-center text-slate-600">{{ $opname->system_qty }}</td>
                        <td class="px-6 py-4 text-center font-bold text-slate-900">{{ $opname->physical_qty }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($opname->variance > 0)
                                <span class="text-emerald-600 font-bold">+{{ $opname->variance }}</span>
                            @elseif($opname->variance < 0)
                                <span class="text-rose-600 font-bold">{{ $opname->variance }}</span>
                            @else
                                <span class="text-slate-400">0</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $opname->note ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('stock-opname.destroy', $opname->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 transition-colors delete-confirm" title="Hapus Riwayat">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">Belum ada riwayat stok opname.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Opname -->
<div id="modal-opname" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Catat Stok Opname</h3>
            <button onclick="document.getElementById('modal-opname').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('stock-opname.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Barang</label>
                <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">Cari Barang...</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Stok Sistem: {{ $item->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah Fisik (Nyata)</label>
                <input type="number" name="physical_qty" required min="0" placeholder="Masukkan jumlah yang dihitung manual" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Catatan / Alasan Selisih</label>
                <textarea name="note" rows="3" placeholder="Contoh: Barang rusak atau salah input" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl flex gap-3 text-xs text-amber-700">
                <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                <p>Menyimpan data ini akan otomatis menyesuaikan jumlah stok barang di sistem agar sesuai dengan jumlah fisik.</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Penyesuaian
            </button>
        </form>
    </div>
</div>
@endsection
