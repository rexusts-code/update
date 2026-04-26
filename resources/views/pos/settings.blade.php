@extends('layouts.app', ['title' => 'Pengaturan Metode Pembayaran'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Metode Pembayaran</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Kelola semua pilihan pembayaran untuk kasir Anda.</p>
        </div>
        <button onclick="openModal('add-payment-modal')" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-sm flex items-center gap-2 shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all">
            <i data-lucide="plus" class="w-5 h-5"></i>
            TAMBAH METODE
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($methods as $method)
        <div class="card overflow-hidden group">
            <div class="p-6 space-y-4">
                <div class="flex items-start justify-between">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg 
                        {{ $method->type == 'cash' ? 'bg-emerald-100 text-emerald-600' : '' }}
                        {{ $method->type == 'qris' ? 'bg-blue-100 text-blue-600' : '' }}
                        {{ $method->type == 'ewallet' ? 'bg-orange-100 text-orange-600' : '' }}
                        {{ $method->type == 'bank' ? 'bg-indigo-100 text-indigo-600' : '' }}">
                        @if($method->type == 'cash') <i data-lucide="banknote" class="w-7 h-7"></i>
                        @elseif($method->type == 'qris') <i data-lucide="qr-code" class="w-7 h-7"></i>
                        @elseif($method->type == 'ewallet') <i data-lucide="wallet" class="w-7 h-7"></i>
                        @elseif($method->type == 'bank') <i data-lucide="building-2" class="w-7 h-7"></i>
                        @endif
                    </div>
                    <form action="{{ route('pos.settings.toggle', $method) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="p-2 rounded-xl transition-colors {{ $method->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                            <i data-lucide="{{ $method->is_active ? 'eye' : 'eye-off' }}" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>

                <div>
                    <h4 class="font-black text-slate-900 tracking-tight">{{ $method->name }}</h4>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mt-1">{{ $method->type }} - {{ $method->provider }}</p>
                </div>

                @if($method->type == 'bank' || $method->type == 'ewallet')
                <div class="p-4 bg-slate-50 rounded-xl space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-bold text-slate-400 uppercase tracking-tighter">
                        <span>No. Rek/HP</span>
                        <span>Atas Nama</span>
                    </div>
                    <div class="flex items-center justify-between font-black text-slate-700 text-sm">
                        <span>{{ $method->account_number ?? '-' }}</span>
                        <span>{{ $method->account_name ?? '-' }}</span>
                    </div>
                </div>
                @endif

                @if($method->type == 'qris' && $method->image_path)
                <div class="mt-4">
                    <img src="{{ asset('storage/' . $method->image_path) }}" class="w-full h-32 object-contain rounded-xl bg-slate-50 border border-slate-100 p-2">
                </div>
                @endif

                <div class="pt-4 border-t border-slate-100 flex items-center gap-2">
                    <button onclick="editPaymentMethod({{ $method }})" class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-xl font-bold text-xs hover:bg-slate-200 transition-all">EDIT</button>
                    <form action="{{ route('pos.settings.destroy', $method) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-3 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-100 transition-all delete-confirm">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div id="add-payment-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('add-payment-modal')"></div>
    <div class="relative w-full max-w-lg bg-white rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in duration-200">
        <form id="payment-form" action="{{ route('pos.settings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="form-method"></div>
            <div class="p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 id="modal-title" class="text-xl font-black text-slate-900 tracking-tight">Tambah Metode</h3>
                    <button type="button" onclick="closeModal('add-payment-modal')" class="p-2 hover:bg-slate-100 rounded-full"><i data-lucide="x" class="w-5 h-5 text-slate-400"></i></button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Nama Tampilan</label>
                        <input type="text" name="name" id="field-name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Tipe</label>
                        <select name="type" id="field-type" onchange="toggleFields()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm appearance-none">
                            <option value="cash">Tunai / Cash</option>
                            <option value="qris">QRIS</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="bank">Transfer Bank</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Provider (BCA, OVO, dll)</label>
                        <input type="text" name="provider" id="field-provider" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                    </div>
                </div>

                <div id="extra-fields" class="space-y-4 pt-4 border-t border-slate-100 hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">No. Rekening / HP</label>
                            <input type="text" name="account_number" id="field-number" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Atas Nama</label>
                            <input type="text" name="account_name" id="field-account-name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                        </div>
                    </div>
                </div>

                <div id="qris-field" class="space-y-2 pt-4 border-t border-slate-100 hidden">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Gambar QRIS (Opsional)</label>
                    <input type="file" name="qris_image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-500/20 hover:bg-blue-700 transition-all uppercase tracking-widest text-sm">SIMPAN METODE</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        resetForm();
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function resetForm() {
        const form = document.getElementById('payment-form');
        form.action = "{{ route('pos.settings.store') }}";
        document.getElementById('form-method').innerHTML = '';
        document.getElementById('modal-title').innerText = 'Tambah Metode';
        form.reset();
        toggleFields();
    }

    function toggleFields() {
        const type = document.getElementById('field-type').value;
        const extra = document.getElementById('extra-fields');
        const qris = document.getElementById('qris-field');

        extra.classList.add('hidden');
        qris.classList.add('hidden');

        if (type === 'bank' || type === 'ewallet') {
            extra.classList.remove('hidden');
        } else if (type === 'qris') {
            qris.classList.remove('hidden');
        }
    }

    function editPaymentMethod(method) {
        openModal('add-payment-modal');
        const form = document.getElementById('payment-form');
        form.action = `/pos-settings/${method.id}`;
        document.getElementById('form-method').innerHTML = '@method("PUT")';
        document.getElementById('modal-title').innerText = 'Edit Metode';

        document.getElementById('field-name').value = method.name;
        document.getElementById('field-type').value = method.type;
        document.getElementById('field-provider').value = method.provider;
        document.getElementById('field-number').value = method.account_number || '';
        document.getElementById('field-account-name').value = method.account_name || '';
        
        toggleFields();
    }
</script>
@endpush
@endsection
