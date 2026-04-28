<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Beranda' }} - INVENTORY</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="/images/logo2.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #1e293b;
            --bg: #f0f4f9;
        }
        html.dark {
            --bg: #030712;
            --secondary: #f9fafb;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--secondary);
        }
        h1, h2, h3, .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
        .card {
            background: white;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .dark .card {
            background: #111827;
            border-color: rgba(255, 255, 255, 0.05);
            color: #f9fafb;
        }
        .dark .bg-white {
            background-color: #111827 !important;
        }
        .dark .bg-slate-50,
        .dark .bg-slate-50\/50,
        .dark .bg-slate-100 {
            background-color: #1f2937 !important;
        }
        .dark .text-slate-900, 
        .dark .text-slate-800, 
        .dark .text-slate-700 {
            color: #f9fafb !important;
        }
        .dark .text-slate-600,
        .dark .text-slate-500, 
        .dark .text-slate-400 {
            color: #cbd5e1 !important;
        }
        .dark .border-slate-100, 
        .dark .border-slate-200,
        .dark .border-slate-300 {
            border-color: #374151 !important;
        }
        .dark select, 
        .dark input, 
        .dark textarea {
            background-color: #030712 !important;
            color: #f9fafb !important;
            border-color: #374151 !important;
        }
        .dark aside {
            background-color: #030712 !important;
            border-color: #111827 !important;
        }
        .dark header {
            background-color: #030712 !important;
            border-color: #1e293b !important;
        }
        .sidebar-link {
            color: #64748b;
            transition: all 0.2s;
            font-size: 0.875rem;
        }
        .dark .sidebar-link {
            color: #94a3b8;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: var(--primary);
            background: rgba(37, 99, 235, 0.05);
        }
        .dark .sidebar-link:hover, .dark .sidebar-link.active {
            background: rgba(255, 255, 255, 0.05);
            color: #3b82f6 !important;
        }
        .sidebar-link.active { font-weight: 600; }
        .menu-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 1.5rem 1rem 0.5rem;
        }
        .dark .menu-label {
            color: #64748b;
        }
        .logo-img {
            mix-blend-mode: multiply;
            filter: contrast(1.1);
        }
        .dark .logo-img {
            mix-blend-mode: screen;
            filter: invert(1) contrast(1.1);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 font-['Plus_Jakarta_Sans',sans-serif] text-slate-900 dark:text-slate-100 min-h-screen overflow-x-hidden transition-colors duration-200">

    <!-- Mobile Header -->
    <header class="lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-4 py-4 sticky top-0 z-40 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <img src="/images/logo2.png" alt="Logo" class="w-10 h-10 object-contain logo-img dark:brightness-90">
        </div>
        <div class="flex items-center gap-2">
            <button id="theme-toggle-mobile" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                <i data-lucide="moon" class="w-5 h-5 text-slate-600 dark:text-slate-400"></i>
            </button>
            <button onclick="toggleSidebar()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors">
                <i data-lucide="menu" class="w-6 h-6 dark:text-slate-200"></i>
            </button>
        </div>
    </header>

    <div class="flex">
        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out lg:sticky lg:top-0 lg:h-screen">
            <div class="p-6 h-full flex flex-col">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center justify-center w-full">
                        <img src="/images/logo2.png" alt="Logo" class="w-15 h-auto object-contain logo-img">
                    </div>
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 hover:bg-slate-100 rounded-lg">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                
                <nav class="flex-1 overflow-y-auto space-y-1 pr-2 custom-scrollbar">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl">
                <i data-lucide="home" class="w-4 h-4"></i> Beranda
            </a>

            @if(in_array(auth()->user()->role, ['admin', 'owner', 'manager']))
            <div class="menu-label">Inventaris</div>
            <a href="{{ route('inventory.index') }}" class="sidebar-link {{ request()->routeIs('inventory.index') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="package" class="w-4 h-4"></i> Stok Barang
            </a>
            <!-- <a href="{{ route('warehouses.index') }}" class="sidebar-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="warehouse" class="w-4 h-4"></i> Manajemen Gudang
            </a> -->
            <a href="{{ route('stock-opname.index') }}" class="sidebar-link {{ request()->routeIs('stock-opname.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="clipboard-check" class="w-4 h-4"></i> Stok Opname
            </a>
            @endif

            <div class="menu-label">Transaksi</div>
            <a href="{{ route('pos.selector') }}" class="sidebar-link {{ request()->routeIs('pos.*') && !request()->routeIs('pos.history') && !request()->routeIs('pos.settings') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="shopping-cart" class="w-4 h-4"></i> Kasir
            </a>
            <a href="{{ route('pos.history') }}" class="sidebar-link {{ request()->routeIs('pos.history') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="history" class="w-4 h-4"></i> Riwayat Penjualan
            </a>
            <a href="{{ route('pos.returns') }}" class="sidebar-link {{ request()->routeIs('pos.returns') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Retur Penjualan
            </a>
            
                <!-- @if(in_array(auth()->user()->role, ['admin', 'owner', 'manager']))
                <a href="{{ route('purchase-orders.index') }}" class="sidebar-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i> Pesanan Pembelian
                </a> -->
            <!-- <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="file-text" class="w-4 h-4"></i> Faktur / Invoice
            </a>
            @endif -->

            @if(in_array(auth()->user()->role, ['admin', 'owner', 'manager']))
            <div class="menu-label">Keuangan</div>
            <a href="{{ route('finance.index') }}" class="sidebar-link {{ request()->routeIs('finance.index') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="wallet" class="w-4 h-4"></i> Manajemen Kas
            </a>
            
            <!-- <a href="{{ route('ledger.index') }}" class="sidebar-link {{ request()->routeIs('ledger.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="book-marked" class="w-4 h-4"></i> Buku Besa
            </a> -->

            <a href="{{ route('debts.index') }}" class="sidebar-link {{ request()->routeIs('debts.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="book-open" class="w-4 h-4"></i> Hutang & Piutang
            </a>
            <!-- <a href="{{ route('reports.profit_loss') }}" class="sidebar-link {{ request()->routeIs('reports.profit_loss') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="bar-chart-big" class="w-4 h-4"></i> Laba Rugi
            </a> -->
            <a href="{{ route('reports.cash_flow') }}" class="sidebar-link {{ request()->routeIs('reports.cash_flow') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="landmark" class="w-4 h-4"></i> Laporan Arus Kas
            </a>
            <a href="{{ route('reports.stock_card') }}" class="sidebar-link {{ request()->routeIs('reports.stock_card') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="layers" class="w-4 h-4"></i> Kartu Stok
            </a>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'owner', 'manager']))
            <div class="menu-label">Manajemen</div>
            <!-- <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="truck" class="w-4 h-4"></i> Manajemen Supplier
            </a>
            <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="users" class="w-4 h-4"></i> Manajemen Customer
            </a> -->
            <a href="{{ route('reports.center') }}" class="sidebar-link {{ request()->routeIs('reports.center') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="file-down" class="w-4 h-4"></i> Pusat Laporan (Export)
            </a>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'owner']))
            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="users-2" class="w-4 h-4"></i> Manajemen User
            </a>
            @endif

            <!-- @if(in_array(auth()->user()->role, ['admin', 'owner', 'manager']))
            <a href="{{ route('brands.index') }}" class="sidebar-link {{ request()->routeIs('brands.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="tag" class="w-4 h-4"></i> Manajemen Brand
            </a>
            <a href="{{ route('units.index') }}" class="sidebar-link {{ request()->routeIs('units.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="ruler" class="w-4 h-4"></i> Manajemen Satuan
            </a>
            @endif -->

            @if(in_array(auth()->user()->role, ['admin', 'owner']))
            <a href="{{ route('pos.settings') }}" class="sidebar-link {{ request()->routeIs('pos.settings') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="settings-2" class="w-4 h-4"></i> Pengaturan POS
            </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }} flex items-center gap-3 px-4 py-2 rounded-xl">
                <i data-lucide="user-cog" class="w-4 h-4"></i> Pengaturan Profil
            </a>
        </nav>

        <div class="p-6 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-rose-500 hover:bg-rose-50 hover:text-rose-600 font-bold">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 w-full lg:max-w-[calc(100%-18rem)]">
        <!-- Top Navigation -->
        <header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-4 lg:px-8 py-4 sticky top-0 z-30 hidden lg:flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-bold text-slate-800 dark:text-slate-100">{{ $title ?? 'Beranda' }}</h1>
            </div>
            <div class="flex items-center gap-4">
                <button id="theme-toggle" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                    <i data-lucide="moon" class="w-5 h-5 text-slate-600 dark:text-slate-400"></i>
                </button>
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-blue-600 dark:text-blue-400">{{ Auth::user()->role ?? 'Administrator' }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900 flex items-center justify-center text-blue-600 dark:text-blue-200 font-bold border border-blue-200 dark:border-blue-800">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-4 lg:p-10 min-h-[calc(100vh-4.5rem)]">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl flex items-center gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-xl flex items-center gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

    <script>
        lucide.createIcons();

        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeToggleBtnMobile = document.getElementById('theme-toggle-mobile');

        function setTheme(isDark) {
            if (isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                if(themeToggleBtn) themeToggleBtn.innerHTML = '<i data-lucide="sun" class="w-5 h-5 text-amber-500"></i>';
                if(themeToggleBtnMobile) themeToggleBtnMobile.innerHTML = '<i data-lucide="sun" class="w-5 h-5 text-amber-500"></i>';
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                if(themeToggleBtn) themeToggleBtn.innerHTML = '<i data-lucide="moon" class="w-5 h-5 text-slate-600 dark:text-slate-400"></i>';
                if(themeToggleBtnMobile) themeToggleBtnMobile.innerHTML = '<i data-lucide="moon" class="w-5 h-5 text-slate-600 dark:text-slate-400"></i>';
            }
            lucide.createIcons();
        }

        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            setTheme(true);
        } else {
            setTheme(false);
        }

        if(themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const isDark = document.documentElement.classList.contains('dark');
                setTheme(!isDark);
            });
        }

        if(themeToggleBtnMobile) {
            themeToggleBtnMobile.addEventListener('click', () => {
                const isDark = document.documentElement.classList.contains('dark');
                setTheme(!isDark);
            });
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const isHidden = sidebar.classList.contains('-translate-x-full');
            
            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        // Global SweetAlert Delete Confirmation
        document.addEventListener('click', function(e) {
            const deleteBtn = e.target.closest('.delete-confirm');
            if (deleteBtn) {
                e.preventDefault();
                e.stopPropagation();
                
                const form = deleteBtn.closest('form');
                if (!form) return;
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#f43f5e',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-6 py-3',
                        cancelButton: 'rounded-xl font-bold px-6 py-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
