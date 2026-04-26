@extends('layouts.app', ['title' => 'Buku Besar (General Ledger)'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buku Besar</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Sistem pencatatan keuangan terpusat (Double-Entry).</p>
        </div>
    </div>

    <!-- Unified Tabs Navigation -->
    <div class="flex items-center gap-2 p-1.5 bg-slate-100 rounded-2xl w-fit">
        <a href="{{ route('ledger.index', ['tab' => 'journal']) }}" 
           class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $tab == 'journal' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            Jurnal Umum
        </a>
        <a href="{{ route('ledger.index', ['tab' => 'ledger']) }}" 
           class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $tab == 'ledger' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            Buku Besar
        </a>
        <a href="{{ route('ledger.index', ['tab' => 'coa']) }}" 
           class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $tab == 'coa' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            Bagan Akun (COA)
        </a>
        <a href="{{ route('ledger.index', ['tab' => 'trial_balance']) }}" 
           class="px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $tab == 'trial_balance' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            Neraca Saldo
        </a>
    </div>

    @if($tab == 'journal')
        <!-- TAB: Jurnal Umum -->
        <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-black text-slate-800">Daftar Jurnal Umum</h3>
                <button onclick="openJournalModal()" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-black text-xs flex items-center gap-2 shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
                    <i data-lucide="plus" class="w-4 h-4"></i> INPUT JURNAL
                </button>
            </div>
            <div class="space-y-4">
                @forelse($journals as $journal)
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
                            <p class="font-black text-blue-600 text-sm">Rp {{ number_format($journal->entries->sum('debit'), 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <table class="w-full text-left">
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
                @empty
                <div class="card p-12 text-center text-slate-400 font-bold italic text-sm">Belum ada transaksi jurnal.</div>
                @endforelse
            </div>
        </div>

    @elseif($tab == 'ledger')
        <!-- TAB: Buku Besar -->
        <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h3 class="text-lg font-black text-slate-800">Mutasi Per Akun</h3>
                <form action="{{ route('ledger.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="tab" value="ledger">
                    <select name="account_id" onchange="this.form.submit()" class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl font-black text-xs outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Pilih Akun Perkiraan</option>
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>
                                [{{ $acc->code }}] {{ $acc->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($selectedAccount)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card p-6 bg-blue-600 text-white">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Total Debit</p>
                    <h4 class="text-2xl font-black">Rp {{ number_format($ledgerEntries->sum('debit'), 0, ',', '.') }}</h4>
                </div>
                <div class="card p-6 bg-rose-600 text-white">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Total Credit</p>
                    <h4 class="text-2xl font-black">Rp {{ number_format($ledgerEntries->sum('credit'), 0, ',', '.') }}</h4>
                </div>
                <div class="card p-6 bg-slate-900 text-white">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Saldo Akhir</p>
                    @php
                        $balance = $initialBalance + ($ledgerEntries->sum('debit') - $ledgerEntries->sum('credit'));
                        if (!in_array($selectedAccount->category, ['Asset', 'Expense'])) {
                            $balance = $initialBalance + ($ledgerEntries->sum('credit') - $ledgerEntries->sum('debit'));
                        }
                    @endphp
                    <h4 class="text-2xl font-black {{ $balance < 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h4>
                </div>
            </div>

            <div class="card overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4 text-right">Debit</th>
                            <th class="px-6 py-4 text-right">Credit</th>
                            <th class="px-6 py-4 text-right">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-xs">
                        <tr class="bg-slate-50/30">
                            <td class="px-6 py-4 italic text-slate-400">-</td>
                            <td class="px-6 py-4 font-black text-slate-700">SALDO AWAL</td>
                            <td class="px-6 py-4 text-right">-</td>
                            <td class="px-6 py-4 text-right">-</td>
                            <td class="px-6 py-4 text-right font-black text-slate-900">Rp {{ number_format($initialBalance, 0, ',', '.') }}</td>
                        </tr>
                        @php $runningBalance = $initialBalance; @endphp
                        @foreach($ledgerEntries as $entry)
                            @php
                                if (in_array($selectedAccount->category, ['Asset', 'Expense'])) {
                                    $runningBalance += ($entry->debit - $entry->credit);
                                } else {
                                    $runningBalance += ($entry->credit - $entry->debit);
                                }
                            @endphp
                            <tr>
                                <td class="px-6 py-4 text-slate-500 font-bold">{{ date('d/m/y', strtotime($entry->journal->date)) }}</td>
                                <td class="px-6 py-4 font-black text-slate-700">{{ $entry->journal->description }}</td>
                                <td class="px-6 py-4 text-right font-black">
                                    {{ $entry->debit > 0 ? 'Rp '.number_format($entry->debit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-black">
                                    {{ $entry->credit > 0 ? 'Rp '.number_format($entry->credit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-black text-blue-600">
                                    Rp {{ number_format($runningBalance, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card p-20 text-center text-slate-400 font-bold italic">Pilih akun perkiraan untuk melihat mutasi.</div>
            @endif
        </div>

    @elseif($tab == 'coa')
        <!-- TAB: Bagan Akun -->
        <div class="card overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-500">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <th class="px-6 py-4">Kode Akun</th>
                        <th class="px-6 py-4">Nama Akun</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-right">Saldo Awal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @foreach($accounts as $account)
                    <tr>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-lg font-black text-xs">{{ $account->code }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800">{{ $account->name }}</td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-black uppercase tracking-tight 
                                {{ $account->category == 'Asset' ? 'text-blue-600' : '' }}
                                {{ $account->category == 'Liability' ? 'text-orange-600' : '' }}
                                {{ $account->category == 'Equity' ? 'text-purple-600' : '' }}
                                {{ $account->category == 'Revenue' ? 'text-emerald-600' : '' }}
                                {{ $account->category == 'Expense' ? 'text-rose-600' : '' }}
                            ">{{ $account->category }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-black">Rp {{ number_format($account->initial_balance, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($tab == 'trial_balance')
        <!-- TAB: Neraca Saldo -->
        <div class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
            <div class="flex items-center justify-between px-2">
                <h3 class="text-lg font-black text-slate-800">Laporan Neraca Saldo</h3>
                <div class="text-right">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Balance Status</p>
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ collect($trialBalanceData)->sum('debit') == collect($trialBalanceData)->sum('credit') ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                        {{ collect($trialBalanceData)->sum('debit') == collect($trialBalanceData)->sum('credit') ? 'Balanced' : 'Unbalanced' }}
                    </span>
                </div>
            </div>
            <div class="card overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <th class="px-6 py-4">Kode Akun</th>
                            <th class="px-6 py-4">Nama Akun</th>
                            <th class="px-6 py-4 text-right">Debit</th>
                            <th class="px-6 py-4 text-right">Credit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50 text-sm font-black">
                        @foreach($trialBalanceData as $row)
                            @if($row['debit'] > 0 || $row['credit'] > 0)
                            <tr>
                                <td class="px-6 py-4 font-bold text-slate-400">{{ $row['code'] }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $row['name'] }}</td>
                                <td class="px-6 py-4 text-right">
                                    {{ $row['debit'] > 0 ? 'Rp '.number_format($row['debit'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    {{ $row['credit'] > 0 ? 'Rp '.number_format($row['credit'], 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-900 text-white font-black text-sm uppercase tracking-widest">
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-right opacity-60">Total</td>
                            <td class="px-6 py-4 text-right">Rp {{ number_format(collect($trialBalanceData)->sum('debit'), 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">Rp {{ number_format(collect($trialBalanceData)->sum('credit'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Modal Input Jurnal (Shared) -->
<div id="journal-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeJournalModal()"></div>
    <div class="relative w-full max-w-2xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in duration-200">
        <form action="{{ route('ledger.journal.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Input Jurnal Umum</h3>
                <button type="button" onclick="closeJournalModal()" class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="x" class="w-5 h-5 text-slate-400"></i></button>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Tanggal</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Keterangan</label>
                    <input type="text" name="description" required placeholder="Ket. Transaksi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                </div>
            </div>
            <div id="journal-entries-container" class="space-y-3">
                @for($i=0; $i<2; $i++)
                <div class="entry-row grid grid-cols-12 gap-2 items-center">
                    <div class="col-span-6">
                        <select name="entries[{{$i}}][account_id]" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                            <option value="">Pilih Akun</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="entries[{{$i}}][debit]" value="0" onchange="calculateBalance()" class="debit-input w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="entries[{{$i}}][credit]" value="0" onchange="calculateBalance()" class="credit-input w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
                    </div>
                </div>
                @endfor
            </div>
            <button type="button" onclick="addEntryRow()" class="text-blue-600 font-black text-[10px] uppercase tracking-widest">+ Tambah Baris</button>
            
            <div class="p-4 bg-slate-900 rounded-2xl flex items-center justify-between text-white">
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <p class="text-[8px] uppercase tracking-widest opacity-60">Debit</p>
                        <p id="total-debit" class="font-black text-xs">Rp 0</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[8px] uppercase tracking-widest opacity-60">Credit</p>
                        <p id="total-credit" class="font-black text-xs text-emerald-400">Rp 0</p>
                    </div>
                </div>
                <div id="balance-status" class="w-8 h-8 rounded-full bg-rose-500 flex items-center justify-center">
                    <i data-lucide="unplug" class="w-4 h-4 text-white"></i>
                </div>
            </div>
            <button type="submit" id="submit-btn" disabled class="w-full bg-slate-200 text-slate-400 font-black py-4 rounded-2xl transition-all uppercase tracking-widest text-sm">
                SIMPAN JURNAL
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openJournalModal() { document.getElementById('journal-modal').classList.remove('hidden'); }
    function closeJournalModal() { document.getElementById('journal-modal').classList.add('hidden'); }
    
    let rowIndex = 2;
    function addEntryRow() {
        const container = document.getElementById('journal-entries-container');
        const div = document.createElement('div');
        div.className = 'entry-row grid grid-cols-12 gap-2 items-center';
        div.innerHTML = `
            <div class="col-span-6">
                <select name="entries[${rowIndex}][account_id]" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold">
                    <option value="">Pilih Akun</option>
                    @foreach($accounts as $acc) <option value="{{ $acc->id }}">[{{ $acc->code }}] {{ $acc->name }}</option> @endforeach
                </select>
            </div>
            <div class="col-span-3">
                <input type="number" name="entries[${rowIndex}][debit]" value="0" onchange="calculateBalance()" class="debit-input w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
            </div>
            <div class="col-span-2">
                <input type="number" name="entries[${rowIndex}][credit]" value="0" onchange="calculateBalance()" class="credit-input w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-black text-right outline-none">
            </div>
            <div class="col-span-1 text-center">
                <button type="button" onclick="this.closest('.entry-row').remove(); calculateBalance();" class="text-rose-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
            </div>
        `;
        container.appendChild(div);
        lucide.createIcons();
        rowIndex++;
    }

    function calculateBalance() {
        let deb = 0, cre = 0;
        document.querySelectorAll('.debit-input').forEach(i => deb += parseFloat(i.value) || 0);
        document.querySelectorAll('.credit-input').forEach(i => cre += parseFloat(i.value) || 0);
        document.getElementById('total-debit').innerText = 'Rp ' + deb.toLocaleString('id-ID');
        document.getElementById('total-credit').innerText = 'Rp ' + cre.toLocaleString('id-ID');
        const s = document.getElementById('submit-btn');
        const i = document.getElementById('balance-status');
        if(deb > 0 && deb === cre) {
            s.disabled = false; s.className = 'w-full bg-blue-600 text-white font-black py-4 rounded-2xl transition-all uppercase tracking-widest text-sm shadow-lg shadow-blue-500/20';
            i.className = 'w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center';
            i.innerHTML = '<i data-lucide="check" class="w-4 h-4 text-white"></i>';
        } else {
            s.disabled = true; s.className = 'w-full bg-slate-200 text-slate-400 font-black py-4 rounded-2xl transition-all uppercase tracking-widest text-sm cursor-not-allowed';
            i.className = 'w-8 h-8 rounded-full bg-rose-500 flex items-center justify-center';
            i.innerHTML = '<i data-lucide="unplug" class="w-4 h-4 text-white"></i>';
        }
        lucide.createIcons();
    }
</script>
@endpush
@endsection
