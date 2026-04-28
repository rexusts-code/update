@extends('layouts.app', ['title' => 'Riwayat Penjualan POS'])

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Penjualan</h2>
            <p class="text-slate-500 font-medium">Semua transaksi kasir (Online & Offline)</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('pos.export-pdf') }}" class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-rose-500/20">
                <i data-lucide="file-down" class="w-4 h-4"></i>
                Ekspor PDF
            </a>
            <a href="{{ route('pos.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-blue-500/20">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Buka Kasir
            </a>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">No. Referensi</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Waktu</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Metode</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Total Akhir</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($transactions as $ref => $items)
                    @php
                        $first = $items->first();
                        $totalVal = $items->sum('total_price');
                        $isReturned = $items->every(fn($i) => str_contains($i->note, 'DIRETUR TOTAL'));
                        $hasReturn = $items->contains(fn($i) => str_contains($i->note, 'DIRETUR'));
                    @endphp
                    <tr class="group hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <p class="font-black text-slate-900 tracking-tight">{{ $ref ?: 'N/A' }}</p>
                            <span class="inline-block px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest {{ str_contains($first->note, 'Online') ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-600' }}">
                                {{ str_contains($first->note, 'Online') ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-[11px] font-bold text-slate-600 tracking-tight">{{ $first->transaction_date->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $first->transaction_date->format('H:i') }} WIB</p>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest {{ $first->payment_method == 'cash' ? 'bg-emerald-50 text-emerald-600' : ($first->payment_method == 'qris' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600') }}">
                                {{ $first->payment_method ?? 'cash' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right font-black {{ $hasReturn ? 'text-rose-600' : 'text-emerald-600' }}">
                            Rp {{ number_format($totalVal, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6 text-center">
                            @if($isReturned)
                                <span class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-rose-100">Retur Total</span>
                            @elseif($hasReturn)
                                <span class="px-3 py-1.5 bg-amber-50 text-amber-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-amber-100">Retur Sebagian</span>
                            @else
                                <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-emerald-100">Sukses</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-center">
                            <button onclick='openDetailModal({{ json_encode($items) }}, "{{ $ref }}")' class="w-10 h-10 inline-flex items-center justify-center bg-slate-50 text-slate-400 hover:bg-blue-600 hover:text-white rounded-xl transition-all">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- History Detail Modal -->
<div id="history-detail-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-md" onclick="closeDetailModal()"></div>
    <div class="relative w-full max-w-2xl animate-in fade-in zoom-in duration-300">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">
            <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-900 text-white rounded-2xl flex items-center justify-center">
                        <i data-lucide="info" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900 tracking-tight" id="modal-ref-title">Detail Pesanan</h2>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Rincian produk dan status pembayaran</p>
                    </div>
                </div>
                <button type="button" onclick="closeDetailModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all border border-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-8 max-h-[60vh] overflow-y-auto space-y-4" id="modal-items-container">
                <!-- Items list injected here -->
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                <div class="text-left">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pembayaran</p>
                    <p class="text-2xl font-black text-slate-900" id="modal-total-display">Rp 0</p>
                </div>
                <button onclick="closeDetailModal()" class="px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-[1.5rem] font-black text-sm hover:bg-slate-100 transition-all">
                    TUTUP
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDetailModal(items, ref) {
        document.getElementById('modal-ref-title').innerText = 'Nota ' + ref;
        const container = document.getElementById('modal-items-container');
        container.innerHTML = '';
        
        let total = 0;

        items.forEach(item => {
            total += parseFloat(item.total_price);
            const isReturned = item.note.includes('DIRETUR');
            
            const itemHtml = `
                <div class="flex items-center justify-between p-5 bg-white border border-slate-100 rounded-3xl shadow-sm hover:shadow-md transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 ${isReturned ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600'} rounded-2xl flex items-center justify-center shrink-0">
                            <i data-lucide="${isReturned ? 'rotate-ccw' : 'package'}" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="font-black text-slate-900 tracking-tight">${item.item ? item.item.name : 'N/A'}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">${item.quantity} Unit x Rp ${parseFloat(item.total_price/item.quantity).toLocaleString('id-ID')}</p>
                            ${isReturned ? `
                                <div class="mt-2 p-3 bg-rose-50 rounded-xl border border-rose-100 space-y-2">
                                    <div>
                                        <p class="text-[9px] font-black text-rose-400 uppercase tracking-widest leading-none mb-1">Alasan Retur:</p>
                                        <p class="text-[10px] font-bold text-rose-600">${item.note.split('Alasan: ')[1]?.split('|')[0] || 'Tidak ada alasan'}</p>
                                    </div>
                                    ${item.note.includes('Refund ke:') ? `
                                        <div class="pt-2 border-t border-rose-100">
                                            <p class="text-[9px] font-black text-amber-500 uppercase tracking-widest leading-none mb-1">Informasi Refund:</p>
                                            <p class="text-[10px] font-bold text-amber-600">${item.note.split('Refund ke: ')[1]?.split(')')[0] || '-'}</p>
                                        </div>
                                    ` : ''}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-slate-900">Rp ${parseFloat(item.total_price).toLocaleString('id-ID')}</p>
                        <span class="text-[9px] font-black uppercase tracking-widest ${isReturned ? 'text-rose-500' : 'text-emerald-500'}">
                            ${isReturned ? 'DIRETUR' : 'SUKSES'}
                        </span>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
        });

        document.getElementById('modal-total-display').innerText = 'Rp ' + total.toLocaleString('id-ID');
        
        lucide.createIcons();
        document.getElementById('history-detail-modal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('history-detail-modal').classList.add('hidden');
    }
</script>
@endpush
@endsection
