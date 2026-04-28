@extends('layouts.app', ['title' => 'Retur Penjualan'])

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Retur Penjualan</h1>
            <p class="text-slate-500 font-medium">Kelola pengembalian barang per transaksi</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="bg-white px-6 py-3 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-3">
                <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Grup Transaksi</p>
                    <p class="text-lg font-black text-slate-900 leading-none">{{ count($transactions) }}</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-6 py-4 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Search & Filter -->
    <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col md:flex-row gap-4">
        <div class="relative flex-1">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5"></i>
            <input type="text" id="return-search" placeholder="Cari No. Referensi (POS-XXXX)..." class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-sm">
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">No. Referensi</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Waktu</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Total Item</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Total Nilai</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($transactions as $ref => $items)
                    @php
                        $first = $items->first();
                        $totalVal = $items->sum('total_price');
                        $totalQty = $items->sum('quantity');
                        $isReturned = $items->every(fn($i) => str_contains($i->note, 'DIRETUR TOTAL'));
                    @endphp
                    <tr class="group hover:bg-slate-50/50 transition-colors duration-300 transaction-row" data-search="{{ strtolower($ref) }}">
                        <td class="px-8 py-6">
                            <p class="font-black text-slate-900 tracking-tight text-lg">{{ $ref ?: 'N/A' }}</p>
                            <span class="inline-block px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-widest {{ str_contains($first->note, 'Online') ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-600' }}">
                                {{ str_contains($first->note, 'Online') ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-[11px] font-bold text-slate-600 tracking-tight">{{ $first->transaction_date->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $first->transaction_date->format('H:i') }} WIB</p>
                        </td>
                        <td class="px-8 py-6">
                            <span class="font-black text-slate-700">{{ $totalQty }}</span>
                            <span class="text-[10px] text-slate-400 font-black uppercase ml-1">Pcs</span>
                        </td>
                        <td class="px-8 py-6 font-black text-blue-600">
                            Rp {{ number_format($totalVal, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6">
                            @if($isReturned)
                                <span class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-rose-100">Retur Total</span>
                            @elseif($items->contains(fn($i) => str_contains($i->note, 'DIRETUR SEBAGIAN')))
                                <span class="px-3 py-1.5 bg-amber-50 text-amber-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-amber-100">Retur Sebagian</span>
                            @else
                                <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-emerald-100">Selesai</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <button onclick='openDetailModal({{ json_encode($items) }}, "{{ $ref }}")' class="bg-white border-2 border-slate-100 text-slate-600 hover:border-blue-600 hover:text-blue-600 px-5 py-2.5 rounded-xl text-xs font-black tracking-widest transition-all flex items-center gap-2">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                DETAIL / RETUR
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detail & Return Modal -->
<div id="detail-modal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-md" onclick="closeDetailModal()"></div>
    <div class="relative w-full max-w-2xl animate-in fade-in zoom-in duration-300">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">
            <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-600 text-white rounded-2xl flex items-center justify-center">
                        <i data-lucide="receipt" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900 tracking-tight" id="modal-ref-title">Detail Transaksi</h2>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Pilih barang yang ingin dikembalikan</p>
                    </div>
                </div>
                <button type="button" onclick="closeDetailModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-white text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all border border-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-8 max-h-[60vh] overflow-y-auto space-y-4" id="modal-items-container">
                <!-- Items list will be injected here -->
            </div>

            <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button onclick="closeDetailModal()" class="px-8 py-4 bg-white border border-slate-200 text-slate-600 rounded-[1.5rem] font-black text-sm hover:bg-slate-100 transition-all">
                    TUTUP
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Actual Return Action Modal (Small) -->
<div id="action-modal" class="fixed inset-0 z-[10000] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeActionModal()"></div>
    <div class="relative w-full max-w-md animate-in fade-in zoom-in duration-300">
        <form action="{{ route('pos.returns.store') }}" method="POST" class="bg-white rounded-[2rem] shadow-2xl overflow-hidden border border-slate-100">
            @csrf
            <input type="hidden" name="transaction_id" id="action-transaction-id">
            
            <div class="p-6 bg-amber-50 border-b border-amber-100">
                <h3 class="text-lg font-black text-amber-900 tracking-tight flex items-center gap-2">
                    <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
                    Konfirmasi Retur
                </h3>
                <p id="action-item-name" class="text-xs font-bold text-amber-700 mt-1 uppercase opacity-70">Item Name</p>
            </div>

            <div class="p-8 space-y-6">
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block px-1">Jumlah Retur</label>
                    <div class="relative">
                        <input type="number" name="quantity" id="action-qty" min="1" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500/20 outline-none font-black text-xl transition-all">
                        <span class="absolute right-6 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase tracking-widest">PCS</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block px-1">Alasan</label>
                    <textarea name="reason" placeholder="Kenapa barang dikembalikan?" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-amber-500/20 outline-none font-medium text-sm h-24 resize-none transition-all"></textarea>
                </div>

                <div id="refund-bank-fields" class="hidden space-y-4 pt-4 border-t border-slate-100">
                    <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest px-1">Informasi Refund (Non-Tunai)</p>
                    <div class="grid grid-cols-1 gap-3">
                        <input type="text" name="refund_bank_name" placeholder="Nama Bank (BCA, Mandiri, dll)" class="w-full px-5 py-3 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-xs transition-all">
                        <input type="text" name="refund_bank_account" placeholder="Nomor Rekening" class="w-full px-5 py-3 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-xs transition-all">
                        <input type="text" name="refund_bank_owner" placeholder="Atas Nama" class="w-full px-5 py-3 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-blue-500/20 outline-none font-bold text-xs transition-all">
                    </div>
                </div>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                <button type="button" onclick="closeActionModal()" class="flex-1 px-6 py-4 bg-white border border-slate-200 text-slate-600 rounded-xl font-black text-xs hover:bg-slate-100 transition-all">BATAL</button>
                <button type="submit" class="flex-[2] bg-amber-600 hover:bg-amber-700 text-white font-black py-4 rounded-xl shadow-lg shadow-amber-500/20 transition-all text-xs uppercase tracking-widest">PROSES RETUR</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openDetailModal(items, ref) {
        document.getElementById('modal-ref-title').innerText = ref;
        const container = document.getElementById('modal-items-container');
        container.innerHTML = '';

        items.forEach(item => {
            const isAlreadyReturned = item.note.includes('DIRETUR TOTAL');
            const itemHtml = `
                <div class="flex items-center justify-between p-5 bg-white border border-slate-100 rounded-3xl shadow-sm hover:shadow-md transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 ${isAlreadyReturned ? 'bg-slate-50 text-slate-300' : 'bg-blue-50 text-blue-600'} rounded-2xl flex items-center justify-center shrink-0">
                            <i data-lucide="package" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="font-black text-slate-900 tracking-tight ${isAlreadyReturned ? 'line-through opacity-40' : ''}">${item.item ? item.item.name : 'N/A'}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">${item.quantity} Unit Terjual</span>
                                ${item.note.includes('DIRETUR') ? `<span class="text-[9px] font-black text-rose-500 bg-rose-50 px-2 py-0.5 rounded-lg border border-rose-100">DIRETUR</span>` : ''}
                            </div>
                        </div>
                    </div>
                    <div>
                        ${!isAlreadyReturned ? `
                            <button onclick='openActionModal(${JSON.stringify(item)}, "${item.item ? item.item.name : 'N/A'}")' class="bg-amber-600 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-amber-700 transition-all shadow-lg shadow-amber-500/20">
                                PILIH RETUR
                            </button>
                        ` : `
                            <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest">Selesai</span>
                        `}
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
        });
        
        lucide.createIcons();
        document.getElementById('detail-modal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detail-modal').classList.add('hidden');
    }

    function openActionModal(item, name) {
        document.getElementById('action-transaction-id').value = item.id;
        document.getElementById('action-item-name').innerText = name;
        document.getElementById('action-qty').value = item.quantity;
        document.getElementById('action-qty').max = item.quantity;
        
        // Show bank fields if payment method is NOT cash
        const bankFields = document.getElementById('refund-bank-fields');
        if (item.payment_method && item.payment_method !== 'cash') {
            bankFields.classList.remove('hidden');
        } else {
            bankFields.classList.add('hidden');
        }
        
        document.getElementById('action-modal').classList.remove('hidden');
    }

    function closeActionModal() {
        document.getElementById('action-modal').classList.add('hidden');
    }

    // Search
    document.getElementById('return-search').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.transaction-row').forEach(row => {
            const text = row.getAttribute('data-search');
            row.classList.toggle('hidden', !text.includes(query));
        });
    });
</script>
@endpush
@endsection
