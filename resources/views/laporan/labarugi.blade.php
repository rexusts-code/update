@extends('layouts.app', ['title' => 'Laporan Laba Rugi'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Analisis Laba Rugi</h2>
            <p class="text-slate-500">Ringkasan performa keuangan bisnis Anda</p>
        </div>
        <a href="{{ route('reports.profit_loss.export') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20">
            <i data-lucide="file-down" class="w-5 h-5"></i>
            Unduh Laporan (PDF)
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-6 border-l-4 border-l-emerald-500">
            <p class="text-slate-500 text-sm font-medium">Total Pendapatan</p>
            <h3 class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($income, 0, ',', '.') }}</h3>
        </div>
        <div class="card p-6 border-l-4 border-l-rose-500">
            <p class="text-slate-500 text-sm font-medium">Total Pengeluaran</p>
            <h3 class="text-2xl font-black text-rose-600 mt-1">Rp {{ number_format($expense, 0, ',', '.') }}</h3>
        </div>
        <div class="card p-6 border-l-4 border-l-blue-500 bg-blue-50/20">
            <p class="text-slate-500 text-sm font-medium">Laba Bersih</p>
            <h3 class="text-2xl font-black text-blue-600 mt-1">Rp {{ number_format($profit, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Chart -->
    <div class="card p-8">
        <h3 class="font-bold text-slate-900 mb-6">Tren Bulanan</h3>
        <canvas id="profitChart" height="100"></canvas>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('profitChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyData->keys()) !!},
            datasets: [
                {
                    label: 'Pendapatan',
                    data: {!! json_encode($monthlyData->pluck('income')) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 8
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($monthlyData->pluck('expense')) !!},
                    backgroundColor: '#f43f5e',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: false }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush
@endsection
