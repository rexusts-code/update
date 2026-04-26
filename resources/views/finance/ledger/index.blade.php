@extends('layouts.app', ['title' => 'Buku Besar (General Ledger)'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Buku Besar</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Rincian mutasi transaksi per akun perkiraan.</p>
        </div>
        <form action="{{ route('ledger.index') }}" method="GET" class="flex items-center gap-2">
            <select name="account_id" onchange="this.form.submit()" class="px-6 py-3 bg-white border border-slate-200 rounded-2xl font-black text-xs outline-none focus:ring-2 focus:ring-blue-500/20">
                <option value="">Pilih Akun Perkiraan</option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>
                        [{{ $acc->code }}] {{ $acc->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($account)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card p-6 bg-blue-600 text-white shadow-xl shadow-blue-500/20">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Total Debit</p>
            <h4 class="text-2xl font-black tracking-tight">Rp {{ number_format($entries->sum('debit'), 0, ',', '.') }}</h4>
        </div>
        <div class="card p-6 bg-rose-600 text-white shadow-xl shadow-rose-500/20">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Total Credit</p>
            <h4 class="text-2xl font-black tracking-tight">Rp {{ number_format($entries->sum('credit'), 0, ',', '.') }}</h4>
        </div>
        <div class="card p-6 bg-slate-900 text-white shadow-xl">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Saldo Akhir</p>
            @php
                $balance = $initialBalance + ($entries->sum('debit') - $entries->sum('credit'));
                if (!in_array($account->category, ['Asset', 'Expense'])) {
                    $balance = $initialBalance + ($entries->sum('credit') - $entries->sum('debit'));
                }
            @endphp
            <h4 class="text-2xl font-black tracking-tight {{ $balance < 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </h4>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center border border-slate-200">
                    <i data-lucide="book" class="w-5 h-5 text-slate-600"></i>
                </div>
                <div>
                    <h3 class="font-black text-slate-900 tracking-tight">{{ $account->name }}</h3>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $account->code }} - {{ $account->category }}</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100">
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4 text-right">Debit</th>
                        <th class="px-6 py-4 text-right">Credit</th>
                        <th class="px-6 py-4 text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr class="bg-slate-50/30">
                        <td class="px-6 py-4 text-xs font-bold text-slate-400 italic">-</td>
                        <td class="px-6 py-4 text-xs font-black text-slate-700">SALDO AWAL</td>
                        <td class="px-6 py-4 text-right">-</td>
                        <td class="px-6 py-4 text-right">-</td>
                        <td class="px-6 py-4 text-right font-black text-slate-900 text-sm">Rp {{ number_format($initialBalance, 0, ',', '.') }}</td>
                    </tr>
                    @php $runningBalance = $initialBalance; @endphp
                    @foreach($entries as $entry)
                        @php
                            if (in_array($account->category, ['Asset', 'Expense'])) {
                                $runningBalance += ($entry->debit - $entry->credit);
                            } else {
                                $runningBalance += ($entry->credit - $entry->debit);
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-xs font-bold text-slate-500">{{ date('d M Y', strtotime($entry->journal->date)) }}</td>
                            <td class="px-6 py-4">
                                <p class="text-xs font-black text-slate-700">{{ $entry->journal->description }}</p>
                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">{{ $entry->journal->reference }}</p>
                            </td>
                            <td class="px-6 py-4 text-right font-black text-slate-900 text-sm">
                                {{ $entry->debit > 0 ? 'Rp '.number_format($entry->debit, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-slate-900 text-sm">
                                {{ $entry->credit > 0 ? 'Rp '.number_format($entry->credit, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-blue-600 text-sm">
                                Rp {{ number_format($runningBalance, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card p-20 text-center space-y-4">
        <div class="w-20 h-20 bg-slate-100 text-slate-300 rounded-[2rem] flex items-center justify-center mx-auto">
            <i data-lucide="book-open" class="w-10 h-10"></i>
        </div>
        <div>
            <h3 class="text-xl font-black text-slate-900 tracking-tight">Buku Besar Per Akun</h3>
            <p class="text-sm text-slate-500 font-medium">Silakan pilih akun perkiraan terlebih dahulu untuk melihat rincian mutasi.</p>
        </div>
    </div>
    @endif
</div>
@endsection
