@extends('layouts.app', ['title' => 'Detail Gudang - ' . $warehouse->name])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('warehouses.index') }}" class="p-2 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-all">
                <i data-lucide="arrow-left" class="w-5 h-5 text-slate-600"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-900">{{ $warehouse->name }}</h2>
                <p class="text-slate-500">{{ $warehouse->address ?? 'Lokasi tidak diatur' }}</p>
            </div>
        </div>
        <button onclick="document.getElementById('modal-edit-warehouse').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-5 py-2.5 rounded-xl font-bold hover:bg-blue-100 transition-all">
            <i data-lucide="edit-3" class="w-5 h-5"></i>
            Edit Info Gudang
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="card p-6">
                <h3 class="font-bold text-slate-900 mb-4">Informasi Kontak</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                        <span class="text-sm text-slate-600">PIC: {{ $warehouse->contact_person ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="package" class="w-4 h-4 text-slate-400"></i>
                        <span class="text-sm text-slate-600">{{ $warehouse->items->count() }} Jenis Barang</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="lg:col-span-3 card overflow-hidden">
            <div class="p-6 border-b border-slate-100 font-bold text-slate-800">Daftar Barang di Gudang Ini</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">SKU</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Stok</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($warehouse->items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-blue-600">{{ $item->sku }}</td>
                            <td class="px-6 py-4 text-slate-900">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-center font-bold">{{ $item->stock }}</td>
                            <td class="px-6 py-4 text-right text-slate-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400">Gudang ini masih kosong.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Warehouse -->
<div id="modal-edit-warehouse" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Edit Informasi Gudang</h3>
            <button onclick="document.getElementById('modal-edit-warehouse').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('warehouses.update', $warehouse->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Gudang</label>
                <input type="text" name="name" required value="{{ $warehouse->name }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">{{ $warehouse->address }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Penanggung Jawab (PIC)</label>
                <input type="text" name="contact_person" value="{{ $warehouse->contact_person }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Update Informasi
            </button>
        </form>
    </div>
</div>
@endsection
