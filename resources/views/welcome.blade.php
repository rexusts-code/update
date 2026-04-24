<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INVENTORY - Sistem Manajemen Inventaris & Keuangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f9;
            color: #1e293b;
        }
        .font-heading { font-family: 'Inter', sans-serif; }
        .logo-img {
            mix-blend-mode: multiply;
            filter: contrast(1.1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6 text-center">
    <div class="max-w-3xl w-full">
        <div class="mb-8 transform hover:scale-110 transition-transform duration-500">
            <img src="/images/logo.png" alt="INVENTORY Logo" class="mx-auto w-32 h-32 object-contain drop-shadow-2xl logo-img">
        </div>
        
        <h1 class="text-5xl md:text-6xl font-extrabold font-heading tracking-tight text-slate-900 mb-6 uppercase">
            INVENTORY <span class="text-blue-600">Enterprise</span>
        </h1>
        
        <p class="text-xl text-slate-500 mb-12 max-w-2xl mx-auto leading-relaxed">
            Sistem manajemen inventaris dan keuangan tercanggih untuk memantau stok barang dan arus kas bisnis Anda dalam satu platform yang elegan.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-10 py-5 rounded-2xl shadow-xl shadow-blue-500/20 transition-all transform hover:-translate-y-1">
                    Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-10 py-5 rounded-2xl shadow-xl shadow-blue-500/20 transition-all transform hover:-translate-y-1">
                    Mulai Sekarang
                </a>
                <a href="{{ route('register') }}" class="w-full sm:w-auto bg-white hover:bg-slate-50 text-slate-900 font-bold px-10 py-5 rounded-2xl border border-slate-200 transition-all shadow-sm">
                    Daftar Akun
                </a>
            @endauth
        </div>

        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div class="p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="package" class="w-6 h-6"></i>
                </div>
                <h3 class="font-bold text-slate-900 mb-2">Manajemen Stok</h3>
                <p class="text-sm text-slate-500">Pantau stok barang masuk dan keluar secara real-time dengan notifikasi stok kritis.</p>
            </div>
            <div class="p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
                <h3 class="font-bold text-slate-900 mb-2">Laporan Keuangan</h3>
                <p class="text-sm text-slate-500">Catat setiap transaksi penjualan dan pembelian otomatis untuk laporan laba rugi.</p>
            </div>
            <div class="p-6 bg-white rounded-3xl shadow-sm border border-slate-100">
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4">
                    <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                </div>
                <h3 class="font-bold text-slate-900 mb-2">Analitik Modern</h3>
                <p class="text-sm text-slate-500">Visualisasi data pertumbuhan bisnis Anda dengan grafik yang interaktif dan mudah dipahami.</p>
            </div>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>
