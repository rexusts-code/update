@extends('layouts.app', ['title' => 'Tambah Barang Baru'])

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('inventory.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 transition-colors text-sm font-medium mb-4">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Daftar
        </a>
        <h2 class="text-2xl font-bold text-slate-900">Input Data Barang Baru</h2>
        <p class="text-slate-500">Lengkapi detail informasi barang di bawah ini</p>
    </div>

    <div class="card p-8">
        <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Barang</label>
                <input type="text" name="name" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">SKU / Kode Barang</label>
                <input type="text" name="sku" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('sku') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                <input type="text" name="category"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('category') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Gudang / Lokasi</label>
                <select name="warehouse_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">Pilih Gudang</option>
                    @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                    @endforeach
                </select>
                @error('warehouse_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div> --}}

            {{-- <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Merek (Brand)</label>
                <select name="brand_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">Pilih Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div> --}}

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Harga Satuan (Rp)</label>
                <input type="number" name="price" value="0" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('price') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Satuan</label>
                <select name="unit_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="">Pilih Satuan</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->short_name }})</option>
                    @endforeach
                </select>
            </div> --}}

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Stok Awal</label>
                <input type="number" name="stock" value="0" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('stock') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Batas Minimal Stok (Safety Stock)</label>
                <input type="number" name="min_stock" value="10" required
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                @error('min_stock') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Barang (Opsional)</label>
                <textarea name="description" rows="4"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none"></textarea>
            </div>

            <div class="col-span-1 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Upload Foto Barang</label>
                    <input type="file" name="image_file" accept="image/*"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, Max 2MB</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Atau Gunakan Link Foto</label>
                    <input type="url" name="image"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <p class="text-[10px] text-rose-500 mt-1 font-bold">PENTING: Gunakan link langsung ke file gambar (akhiran .jpg, .png, atau .webp)</p>
                    <p class="text-[10px] text-slate-400 mt-0.5 italic">Contoh link Google Images seringkali bukan link langsung, klik kanan gambar lalu pilih "Open Image in New Tab" untuk dapet link aslinya.</p>
                </div>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all transform hover:-translate-y-0.5">
                Simpan Data Barang
            </button>
            <a href="{{ route('inventory.index') }}" class="px-8 py-4 text-slate-600 font-bold hover:bg-slate-100 rounded-xl transition-all">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
