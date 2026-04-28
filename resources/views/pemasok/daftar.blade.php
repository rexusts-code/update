@extends('layouts.app', ['title' => 'Manajemen Pemasok (Supplier)'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Pemasok</h2>
            <p class="text-slate-500">Kelola vendor dan pemasok barang Anda</p>
        </div>
        <button onclick="document.getElementById('modal-supplier').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Pemasok
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($suppliers as $supplier)
        <div class="card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center">
                        <i data-lucide="truck" class="w-6 h-6"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-slate-900">{{ $supplier->name }}</h3>
                <p class="text-sm text-slate-500 mt-2"><i data-lucide="mail" class="w-3 h-3 inline mr-1"></i> {{ $supplier->email ?? '-' }}</p>
                <p class="text-sm text-slate-500 mt-1"><i data-lucide="phone" class="w-3 h-3 inline mr-1"></i> {{ $supplier->phone ?? '-' }}</p>
                <p class="text-xs text-slate-400 mt-3 line-clamp-2">{{ $supplier->address ?? 'Alamat tidak diatur' }}</p>
            </div>
            
            <div class="mt-6 pt-6 border-t border-slate-50 flex items-center justify-end gap-3">
                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-sm font-bold delete-confirm">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full card p-12 text-center text-slate-400">
            <i data-lucide="truck" class="w-12 h-12 mx-auto mb-4 text-slate-200"></i>
            <p>Belum ada pemasok yang terdaftar.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Supplier -->
<div id="modal-supplier" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Tambah Pemasok Baru</h3>
            <button onclick="document.getElementById('modal-supplier').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Pemasok</label>
                <input type="text" name="name" required placeholder="PT. Logistik Jaya" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" placeholder="vendor@example.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" placeholder="0812..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Kantor</label>
                <textarea name="address" rows="3" placeholder="Jl. Industri No. 45..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Pemasok
            </button>
        </form>
    </div>
</div>
@endsection
