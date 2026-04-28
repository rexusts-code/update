@extends('layouts.app', ['title' => 'Manajemen Hutang & Piutang'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Catatan Hutang & Piutang</h2>
            <p class="text-slate-500">Pantau kewajiban ke supplier dan tagihan ke pelanggan</p>
        </div>
        <button onclick="document.getElementById('modal-debt').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            Tambah Catatan
        </button>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card p-6 border-l-4 border-l-rose-500">
            <p class="text-slate-500 text-sm font-medium">Total Hutang (Payable)</p>
            <h3 class="text-3xl font-black text-rose-600 mt-1">Rp {{ number_format(collect($debts)->where('type', 'hutang')->sum('amount'), 0, ',', '.') }}</h3>
        </div>
        <div class="card p-6 border-l-4 border-l-emerald-500">
            <p class="text-slate-500 text-sm font-medium">Total Piutang (Receivable)</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-1">Rp {{ number_format(collect($debts)->where('type', 'piutang')->sum('amount'), 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Debt Table -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Subjek</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Total</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Terbayar</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($debts as $debt)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 {{ $debt->type === 'hutang' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700' }} text-[10px] font-bold rounded uppercase">
                                {{ $debt->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-slate-900 font-bold">{{ $debt->subject_name }}</div>
                            <div class="text-xs text-slate-400">Jatuh Tempo: {{ $debt->due_date ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900">Rp {{ number_format($debt->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-emerald-600 font-medium">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($debt->status === 'paid')
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Lunas</span>
                            @else
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-3">
                                @if($debt->status !== 'paid')
                                    <button onclick="openPayModal({{ $debt->id }}, '{{ $debt->subject_name }}', {{ $debt->amount - $debt->paid_amount }})" class="text-blue-600 hover:text-blue-800 text-xs font-bold">
                                        Bayar
                                    </button>
                                @endif
                                <form action="{{ route('debts.destroy', $debt->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold delete-confirm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">Belum ada catatan hutang/piutang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Bayar Hutang/Piutang -->
<div id="modal-pay-debt" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Bayar <span id="pay-subject"></span></h3>
            <button onclick="document.getElementById('modal-pay-debt').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form id="form-pay-debt" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah Pembayaran (Rp)</label>
                <input type="number" name="amount" id="pay-amount" required min="1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                <p class="text-[10px] text-slate-400 mt-1">Sisa yang harus dibayar: <span id="pay-remaining"></span></p>
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-emerald-500/20 transition-all mt-4">
                Simpan Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
    function openPayModal(id, subject, remaining) {
        document.getElementById('pay-subject').innerText = subject;
        document.getElementById('pay-remaining').innerText = 'Rp ' + remaining.toLocaleString();
        document.getElementById('pay-amount').value = remaining;
        document.getElementById('form-pay-debt').action = '/debts/' + id + '/pay';
        document.getElementById('modal-pay-debt').classList.remove('hidden');
    }
</script>

<!-- Modal Tambah Catatan -->
<div id="modal-debt" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Tambah Catatan Baru</h3>
            <button onclick="document.getElementById('modal-debt').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('debts.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Tipe Catatan</label>
                <select name="type" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
                    <option value="hutang">Hutang Ke Supplier (Payable)</option>
                    <option value="piutang">Piutang Dari Pelanggan (Receivable)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Pihak Terkait</label>
                <input type="text" name="subject_name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jumlah Nominal (Rp)</label>
                <input type="number" name="amount" required value="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Tanggal Jatuh Tempo</label>
                <input type="date" name="due_date" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Keterangan (Opsional)</label>
                <input type="text" name="note" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Catatan
            </button>
        </form>
    </div>
</div>
@endsection
