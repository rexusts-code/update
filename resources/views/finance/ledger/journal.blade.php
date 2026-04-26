@extends('layouts.app', ['title' => 'Jurnal Umum'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Jurnal Umum</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Pencatatan transaksi keuangan harian (Double-Entry).</p>
        </div>
        <button onclick="openJournalModal()" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-sm flex items-center gap-2 shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            INPUT JURNAL
        </button>
    </div>

    <!-- Journal List -->
    <div class="space-y-4">
        @foreach($journals as $journal)
        <div class="card overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="px-3 py-1 bg-white border border-slate-200 rounded-lg text-center">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ date('M', strtotime($journal->date)) }}</p>
                        <p class="text-sm font-black text-slate-900">{{ date('d', strtotime($journal->date)) }}</p>
                    </div>
                    <div>
                        <p class="font-black text-slate-800 text-sm">{{ $journal->description }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">REF: {{ $journal->reference ?? '-' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total</p>
                    <p class="font-black text-blue-600 text-sm">Rp {{ number_format($journal->entries->sum('debit'), 0, ',', '.') }}</p>
                </div>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[9px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50">
                        <th class="px-6 py-2">Akun</th>
                        <th class="px-6 py-2 text-right">Debit</th>
                        <th class="px-6 py-2 text-right">Credit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($journal->entries as $entry)
                    <tr class="text-xs">
                        <td class="px-6 py-3">
                            <span class="font-bold text-slate-500 mr-2">[{{ $entry->account->code }}]</span>
                            <span class="font-black text-slate-700 {{ $entry->credit > 0 ? 'ml-8' : '' }}">{{ $entry->account->name }}</span>
                        </td>
                        <td class="px-6 py-3 text-right font-black text-slate-900">
                            {{ $entry->debit > 0 ? 'Rp '.number_format($entry->debit, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-6 py-3 text-right font-black text-slate-900">
                            {{ $entry->credit > 0 ? 'Rp '.number_format($entry->credit, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Input Jurnal -->
<div id="journal-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeJournalModal()"></div>
    <div class="relative w-full max-w-3xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in duration-200">
        <form action="{{ route('ledger.journal.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Input Jurnal Umum</h3>
                <button type="button" onclick="closeJournalModal()" class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="x" class="w-5 h-5 text-slate-400"></i></button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Tanggal</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Referensi</label>
                    <input type="text" name="reference" placeholder="Contoh: INV-001" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                </div>
                <div class="md:col-span-2 space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Keterangan</label>
                    <input type="text" name="description" required placeholder="Masukkan keterangan transaksi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Item Jurnal</label>
                    <button type="button" onclick="addEntryRow()" class="text-blue-600 font-black text-[10px] uppercase tracking-widest hover:underline">+ Tambah Baris</button>
                </div>
                <div id="journal-entries-container" class="space-y-3">
                    <!-- Entry Rows -->
                    <div class="entry-row grid grid-cols-12 gap-3 items-center">
                        <div class="col-span-6">
                            <select name="entries[0][account_id]" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold outline-none">
                                <option value="">Pilih Akun</option>
                                @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-3">
                            <input type="number" name="entries[0][debit]" value="0" step="0.01" onchange="calculateBalance()" class="debit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                        </div>
                        <div class="col-span-3">
                            <input type="number" name="entries[0][credit]" value="0" step="0.01" onchange="calculateBalance()" class="credit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                        </div>
                    </div>
                    <div class="entry-row grid grid-cols-12 gap-3 items-center">
                        <div class="col-span-6">
                            <select name="entries[1][account_id]" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold outline-none">
                                <option value="">Pilih Akun</option>
                                @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-3">
                            <input type="number" name="entries[1][debit]" value="0" step="0.01" onchange="calculateBalance()" class="debit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                        </div>
                        <div class="col-span-3">
                            <input type="number" name="entries[1][credit]" value="0" step="0.01" onchange="calculateBalance()" class="credit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-slate-900 rounded-2xl flex items-center justify-between text-white">
                <span class="text-[10px] font-black uppercase tracking-widest opacity-60">Status Keseimbangan</span>
                <div class="flex items-center gap-8">
                    <div class="text-right">
                        <p class="text-[8px] uppercase tracking-widest opacity-60">Debit</p>
                        <p id="total-debit" class="font-black text-sm">Rp 0</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[8px] uppercase tracking-widest opacity-60">Credit</p>
                        <p id="total-credit" class="font-black text-sm text-emerald-400">Rp 0</p>
                    </div>
                    <div id="balance-status" class="w-8 h-8 rounded-full bg-rose-500 flex items-center justify-center">
                        <i data-lucide="unplug" class="w-4 h-4 text-white"></i>
                    </div>
                </div>
            </div>

            <button type="submit" id="submit-btn" disabled class="w-full bg-slate-200 text-slate-400 font-black py-4 rounded-2xl transition-all uppercase tracking-widest text-sm cursor-not-allowed">
                SIMPAN JURNAL
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openJournalModal() {
        document.getElementById('journal-modal').classList.remove('hidden');
    }

    function closeJournalModal() {
        document.getElementById('journal-modal').classList.add('hidden');
    }

    let rowIndex = 2;
    function addEntryRow() {
        const container = document.getElementById('journal-entries-container');
        const div = document.createElement('div');
        div.className = 'entry-row grid grid-cols-12 gap-3 items-center';
        div.innerHTML = `
            <div class="col-span-6">
                <select name="entries[${rowIndex}][account_id]" required class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold outline-none">
                    <option value="">Pilih Akun</option>
                    @foreach($accounts as $acc)
                        <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-3">
                <input type="number" name="entries[${rowIndex}][debit]" value="0" step="0.01" onchange="calculateBalance()" class="debit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
            </div>
            <div class="col-span-2">
                <input type="number" name="entries[${rowIndex}][credit]" value="0" step="0.01" onchange="calculateBalance()" class="credit-input w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
            </div>
            <div class="col-span-1">
                <button type="button" onclick="this.closest('.entry-row').remove(); calculateBalance();" class="text-rose-500 hover:text-rose-700">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
        lucide.createIcons();
        rowIndex++;
    }

    function calculateBalance() {
        let totalDebit = 0;
        let totalCredit = 0;

        document.querySelectorAll('.debit-input').forEach(input => {
            totalDebit += parseFloat(input.value) || 0;
        });

        document.querySelectorAll('.credit-input').forEach(input => {
            totalCredit += parseFloat(input.value) || 0;
        });

        document.getElementById('total-debit').innerText = 'Rp ' + totalDebit.toLocaleString('id-ID');
        document.getElementById('total-credit').innerText = 'Rp ' + totalCredit.toLocaleString('id-ID');

        const submitBtn = document.getElementById('submit-btn');
        const statusIcon = document.getElementById('balance-status');

        if (totalDebit > 0 && totalDebit === totalCredit) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('bg-slate-200', 'text-slate-400', 'cursor-not-allowed');
            submitBtn.classList.add('bg-blue-600', 'text-white', 'hover:bg-blue-700', 'shadow-xl', 'shadow-blue-500/20');
            statusIcon.classList.remove('bg-rose-500');
            statusIcon.classList.add('bg-emerald-500');
            statusIcon.innerHTML = '<i data-lucide="check" class="w-4 h-4 text-white"></i>';
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('bg-slate-200', 'text-slate-400', 'cursor-not-allowed');
            submitBtn.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-700', 'shadow-xl', 'shadow-blue-500/20');
            statusIcon.classList.remove('bg-emerald-500');
            statusIcon.classList.add('bg-rose-500');
            statusIcon.innerHTML = '<i data-lucide="unplug" class="w-4 h-4 text-white"></i>';
        }
        lucide.createIcons();
    }
</script>
@endpush
@endsection
