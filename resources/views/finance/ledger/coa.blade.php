@extends('layouts.app', ['title' => 'Bagan Akun (Chart of Accounts)'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Bagan Akun (COA)</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Daftar klasifikasi akun untuk pencatatan keuangan global.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kode Akun</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Akun</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kategori</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Saldo Awal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($accounts as $account)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-lg font-black text-xs">{{ $account->code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800 text-sm">{{ $account->name }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tight
                                    {{ $account->category == 'Asset' ? 'bg-blue-50 text-blue-600' : '' }}
                                    {{ $account->category == 'Liability' ? 'bg-orange-50 text-orange-600' : '' }}
                                    {{ $account->category == 'Equity' ? 'bg-purple-50 text-purple-600' : '' }}
                                    {{ $account->category == 'Revenue' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                    {{ $account->category == 'Expense' ? 'bg-rose-50 text-rose-600' : '' }}
                                ">
                                    {{ $account->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <p class="font-black text-slate-900 text-sm">Rp {{ number_format($account->initial_balance, 0, ',', '.') }}</p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
