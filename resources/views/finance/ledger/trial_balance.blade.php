@extends('layouts.app', ['title' => 'Neraca Saldo (Trial Balance)'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Neraca Saldo</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Laporan saldo akhir seluruh akun (Trial Balance).</p>
        </div>
        <div class="px-6 py-3 bg-white border border-slate-200 rounded-2xl flex items-center gap-4 shadow-sm">
            <div class="text-right">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Total Debit</p>
                <p class="text-sm font-black text-slate-900">Rp {{ number_format(collect($data)->sum('debit'), 0, ',', '.') }}</p>
            </div>
            <div class="w-px h-8 bg-slate-100"></div>
            <div class="text-right">
                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Total Credit</p>
                <p class="text-sm font-black text-slate-900">Rp {{ number_format(collect($data)->sum('credit'), 0, ',', '.') }}</p>
            </div>
            <div class="ml-2 w-8 h-8 rounded-full {{ collect($data)->sum('debit') == collect($data)->sum('credit') ? 'bg-emerald-500' : 'bg-rose-500' }} flex items-center justify-center">
                <i data-lucide="{{ collect($data)->sum('debit') == collect($data)->sum('credit') ? 'check' : 'alert-circle' }}" class="w-4 h-4 text-white"></i>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <th class="px-6 py-4">Kode Akun</th>
                        <th class="px-6 py-4">Nama Akun</th>
                        <th class="px-6 py-4 text-right">Debit</th>
                        <th class="px-6 py-4 text-right">Credit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($data as $row)
                    @if($row['debit'] > 0 || $row['credit'] > 0)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-lg font-black text-xs">{{ $row['code'] }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800 text-sm">{{ $row['name'] }}</td>
                        <td class="px-6 py-4 text-right font-black text-slate-900 text-sm">
                            {{ $row['debit'] > 0 ? 'Rp '.number_format($row['debit'], 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-right font-black text-slate-900 text-sm">
                            {{ $row['credit'] > 0 ? 'Rp '.number_format($row['credit'], 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-900 text-white">
                    <tr class="font-black text-sm uppercase tracking-widest">
                        <td colspan="2" class="px-6 py-4 text-right opacity-60">Total Balance</td>
                        <td class="px-6 py-4 text-right">Rp {{ number_format(collect($data)->sum('debit'), 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right">Rp {{ number_format(collect($data)->sum('credit'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if(collect($data)->sum('debit') != collect($data)->sum('credit'))
    <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3">
        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        <p class="text-xs font-bold uppercase tracking-tight">Peringatan: Laporan tidak seimbang (Unbalanced). Silakan periksa kembali input jurnal Anda.</p>
    </div>
    @endif
</div>
@endsection
