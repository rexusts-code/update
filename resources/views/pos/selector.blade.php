@extends('layouts.app', ['title' => 'Pilih Jenis Kasir'])

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh] py-12 px-4">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-black text-slate-800 mb-2">Selamat Datang di POS</h2>
        <p class="text-slate-500">Silakan pilih jenis layanan kasir yang ingin Anda jalankan</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
        <!-- Kasir Offline -->
        <a href="{{ route('pos.index', ['mode' => 'offline']) }}" class="group relative overflow-hidden bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500">
            <div class="absolute top-0 right-0 p-6 opacity-5 group-hover:scale-110 transition-transform duration-500">
                <i data-lucide="shopping-bag" class="w-32 h-32 text-blue-600"></i>
            </div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 transition-all duration-500">
                    <i data-lucide="shopping-bag" class="w-8 h-8 text-blue-600 group-hover:text-white transition-colors"></i>
                </div>
                
                <h3 class="text-2xl font-black text-slate-800 mb-2">Kasir Offline</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Penjualan langsung di toko (Walk-in). Transaksi cepat dengan pembayaran tunai atau QRIS di tempat.</p>
                
                <div class="flex items-center gap-2 text-blue-600 font-bold text-sm">
                    Mulai Transaksi
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </a>

        <!-- Kasir Online -->
        <a href="{{ route('pos.index', ['mode' => 'online']) }}" class="group relative overflow-hidden bg-slate-900 p-8 rounded-[2.5rem] shadow-xl shadow-slate-900/20 hover:shadow-2xl hover:shadow-slate-900/30 transition-all duration-500">
            <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-110 transition-transform duration-500">
                <i data-lucide="globe" class="w-32 h-32 text-blue-400"></i>
            </div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-500 transition-all duration-500">
                    <i data-lucide="globe" class="w-8 h-8 text-blue-400 group-hover:text-white transition-colors"></i>
                </div>
                
                <h3 class="text-2xl font-black text-white mb-2">Kasir Online</h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">Penjualan melalui marketplace, website, atau delivery. Kelola pesanan dari jarak jauh dengan mudah.</p>
                
                <div class="flex items-center gap-2 text-blue-400 font-bold text-sm">
                    Mulai Transaksi
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="mt-12 flex items-center gap-6 opacity-40">
        <div class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <i data-lucide="shield-check" class="w-4 h-4"></i> Aman & Terenkripsi
        </div>
        <div class="w-px h-4 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-xs font-medium text-slate-400">
            <i data-lucide="zap" class="w-4 h-4"></i> Real-time Sync
        </div>
    </div>
</div>
@endsection
