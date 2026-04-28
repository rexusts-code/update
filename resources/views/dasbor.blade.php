@extends('layouts.app', ['title' => 'Ringkasan Bisnis'])

@section('content')
<div class="space-y-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card p-6 border-l-4 border-l-blue-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Total Barang</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ number_format($itemCount) }}</h3>
            <p class="text-sm text-slate-500 mt-1">Jenis barang terdaftar</p>
        </div>

        <div class="card p-6 border-l-4 border-l-amber-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Stok Kritis</span>
            </div>
            <h3 class="text-3xl font-black text-amber-600">{{ number_format($lowStockCount) }}</h3>
            <p class="text-sm text-slate-500 mt-1">Barang perlu restok</p>
        </div>

        <div class="card p-6 border-l-4 border-l-emerald-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Pendapatan</span>
            </div>
            <h3 class="text-3xl font-black text-emerald-600">
                @if($totalIncome >= 1000000)
                    Rp {{ number_format($totalIncome/1000000, 1, ',', '.') }}jt
                @else
                    Rp {{ number_format($totalIncome/1000, 0, ',', '.') }}rb
                @endif
            </h3>
            <p class="text-sm text-slate-500 mt-1">Total penjualan kotor</p>
        </div>

        <div class="card p-6 border-l-4 border-l-indigo-500">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="boxes" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase">Total Unit</span>
            </div>
            <h3 class="text-3xl font-black text-indigo-600">{{ number_format($totalStock) }}</h3>
            <p class="text-sm text-slate-500 mt-1">Total fisik semua barang</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Chart Section -->
        <div class="lg:col-span-2 card p-8">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-slate-900 text-lg">Performa Penjualan</h3>
                <select onchange="window.location.href='?period=' + this.value" class="bg-slate-50 border border-slate-200 rounded-lg px-3 py-1 text-sm outline-none">
                    <option value="7" {{ $period == 7 ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30" {{ $period == 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                    <option value="90" {{ $period == 90 ? 'selected' : '' }}>3 Bulan Terakhir</option>
                </select>
            </div>
            <canvas id="salesChart" height="150"></canvas>
        </div>

        <!-- Recent Activities -->
        <div class="lg:col-span-1 card flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900">Aktivitas Terakhir</h3>
                <i data-lucide="history" class="w-4 h-4 text-slate-400"></i>
            </div>
            <div class="p-6 flex-1 space-y-6">
                @forelse($recentTransactions as $trx)
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full {{ $trx->type === 'income' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $trx->type === 'income' ? 'arrow-up-right' : 'arrow-down-left' }}" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $trx->item->name }}</p>
                        <p class="text-xs text-slate-500">{{ $trx->type === 'income' ? 'Penjualan' : 'Pembelian' }} • {{ $trx->quantity }} unit</p>
                        <p class="text-[10px] text-slate-400 mt-1">{{ $trx->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-400 py-12">Belum ada aktivitas.</p>
                @endforelse
            </div>
            <a href="{{ route('finance.index') }}" class="p-4 bg-slate-50 text-center text-sm font-bold text-blue-600 hover:bg-slate-100 transition-colors border-t border-slate-100">
                Lihat Semua Transaksi
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($sales),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: true, color: '#f1f5f9' }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection
