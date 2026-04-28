@extends('layouts.app', ['title' => 'Pusat Laporan & Ekspor'])

@section('content')
<div class="space-y-8">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">Pusat Laporan & Ekspor</h2>
        <p class="text-slate-500">Unduh data bisnis Anda dalam berbagai format (PDF/CSV)</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Inventory Report -->
        <div class="card p-6 hover:shadow-xl transition-shadow border-t-4 border-t-blue-500">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="package" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Laporan Inventaris</h3>
            <p class="text-sm text-slate-500 mt-2 mb-6">Daftar semua stok barang, harga, dan lokasi gudang.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('export.inventory.pdf') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Ekspor PDF
                </a>
                <a href="{{ route('export.inventory.csv') }}" class="w-full flex items-center justify-center gap-2 bg-emerald-50 text-emerald-700 py-2.5 rounded-xl font-bold text-sm hover:bg-emerald-100 transition-all">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Ekspor CSV/Excel
                </a>
            </div>
        </div>

        <!-- Sales Report -->
        <div class="card p-6 hover:shadow-xl transition-shadow border-t-4 border-t-emerald-500">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Laporan Penjualan</h3>
            <p class="text-sm text-slate-500 mt-2 mb-6">Riwayat transaksi kasir (POS) dan total pendapatan.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('pos.export') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Ekspor PDF
                </a>
            </div>
        </div>

        <!-- Finance Report
        <div class="card p-6 hover:shadow-xl transition-shadow border-t-4 border-t-rose-500">
            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="pie-chart" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Laporan Laba Rugi</h3>
            <p class="text-sm text-slate-500 mt-2 mb-6">Ringkasan keuntungan bersih dan pengeluaran operasional.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('reports.profit_loss.export') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Ekspor PDF
                </a>
            </div>
        </div> -->

        <!-- Purchase Order Report -->
        <div class="card p-6 hover:shadow-xl transition-shadow border-t-4 border-t-amber-500">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Pesanan Pembelian</h3>
            <p class="text-sm text-slate-500 mt-2 mb-6">Riwayat pemesanan barang ke supplier dan statusnya.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('purchase-orders.export') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Ekspor PDF
                </a>
            </div>
        </div>

        <!-- Debt Report -->
        <div class="card p-6 hover:shadow-xl transition-shadow border-t-4 border-t-indigo-500">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4">
                <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Hutang & Piutang</h3>
            <p class="text-sm text-slate-500 mt-2 mb-6">Daftar tagihan yang harus dibayar dan piutang pelanggan.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('debts.export') }}" class="w-full flex items-center justify-center gap-2 bg-slate-900 text-white py-2.5 rounded-xl font-bold text-sm hover:bg-slate-800 transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Ekspor PDF
                </a>
            </div>
        </div>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'owner']))
    <div class="mt-12 card p-6 border-t-4 border-t-rose-500 bg-rose-50/30">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Danger Zone</h3>
                <p class="text-sm text-slate-500">Tindakan berbahaya yang tidak dapat dibatalkan.</p>
            </div>
        </div>
        <div class="p-4 bg-white rounded-xl border border-rose-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h4 class="text-base font-bold text-slate-900">Hapus Semua Data Operasional</h4>
                <p class="text-xs text-slate-500 mt-1">Ini akan menghapus semua transaksi, inventaris, PO, invoice, hutang, dll.</p>
            </div>
            <form action="{{ route('reports.delete_all') }}" method="POST" class="shrink-0">
                @csrf
                <button type="button" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-rose-600 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-rose-700 transition-all delete-confirm-custom">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus Semua Data
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customDeleteBtn = document.querySelector('.delete-confirm-custom');
            if (customDeleteBtn) {
                customDeleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    
                    Swal.fire({
                        title: 'Apakah Anda YAKIN?',
                        text: "Semua data transaksi, inventaris, dan operasional akan DIHAPUS PERMANEN!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48', // rose-600
                        cancelButtonColor: '#64748b', // slate-500
                        confirmButtonText: 'Ya, Hapus Semuanya!',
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
                });
            }
        });
    </script>
    @endpush
    @endif
</div>
@endsection
