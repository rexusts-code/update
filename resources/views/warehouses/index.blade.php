@extends('layouts.app', ['title' => 'Manajemen Gudang & Lokasi'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Gudang</h2>
            <p class="text-slate-500">Kelola lokasi penyimpanan stok barang Anda</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('modal-transfer').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-indigo-500/20">
                <i data-lucide="repeat" class="w-5 h-5"></i>
                Transfer Stok
            </button>
            <button onclick="document.getElementById('modal-warehouse').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
                <i data-lucide="plus" class="w-5 h-5"></i>
                Tambah Gudang
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($warehouses as $warehouse)
        <div class="card p-6 flex flex-col justify-between">
            <a href="{{ route('warehouses.show', $warehouse->id) }}" class="block group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <i data-lucide="warehouse" class="w-6 h-6"></i>
                    </div>
                    <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded uppercase">Aktif</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $warehouse->name }}</h3>
                <p class="text-sm text-slate-500 mt-2"><i data-lucide="map-pin" class="w-3 h-3 inline mr-1"></i> {{ $warehouse->address ?? 'Alamat tidak diatur' }}</p>
            </a>
            
            <div class="mt-6 pt-6 border-t border-slate-50 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $warehouse->items_count ?? 0 }} Jenis Barang</span>
                <div class="flex items-center gap-2">
                    <a href="{{ route('warehouses.show', $warehouse->id) }}" class="p-2 text-slate-400 hover:text-blue-600 transition-colors" title="Lihat Stok">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </a>
                    <form action="{{ route('warehouses.destroy', $warehouse->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 transition-colors delete-confirm" title="Hapus Gudang">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full card p-12 text-center text-slate-400">
            <i data-lucide="warehouse" class="w-12 h-12 mx-auto mb-4 text-slate-200"></i>
            <p>Belum ada gudang yang terdaftar.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal Transfer Stok -->
<div id="modal-transfer" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Transfer Stok Antar Gudang</h3>
            <button onclick="document.getElementById('modal-transfer').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('warehouses.transfer') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Pilih Barang</label>
                <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Total: {{ $item->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Dari Gudang</label>
                    <select name="from_warehouse_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Ke Gudang</label>
                    <select name="to_warehouse_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah yang Dipindah</label>
                <input type="number" name="quantity" required min="1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/20 transition-all mt-4">
                Proses Transfer Sekarang
            </button>
        </form>
    </div>
</div>

<!-- Modal Tambah Gudang -->
<div id="modal-warehouse" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Tambah Gudang Baru</h3>
            <button onclick="document.getElementById('modal-warehouse').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('warehouses.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Gudang</label>
                <input type="text" name="name" required placeholder="Gudang Utama / Cabang Jakarta" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="3" placeholder="Jl. Sudirman No. 123..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Penanggung Jawab (PIC)</label>
                <input type="text" name="contact_person" placeholder="Nama PIC Gudang" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Gudang
            </button>
        </form>
    </div>
</div>
@endsection
