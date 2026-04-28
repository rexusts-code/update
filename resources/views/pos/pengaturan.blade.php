@extends('layouts.app', ['title' => 'Pengaturan Pembayaran'])

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Metode Pembayaran</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Kelola cara pelanggan membayar pesanan mereka.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($methods as $method)
        <div class="card p-6 relative overflow-hidden group hover:border-blue-500 transition-all">
            <div class="flex items-start justify-between relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                    @if($method->type == 'cash') <i data-lucide="banknote" class="w-7 h-7"></i>
                    @elseif($method->type == 'qris') <i data-lucide="qr-code" class="w-7 h-7"></i>
                    @elseif($method->type == 'bank') <i data-lucide="building-2" class="w-7 h-7"></i>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="editPaymentMethod({{ json_encode($method) }})" class="p-2 hover:bg-blue-50 text-blue-600 rounded-lg transition-colors">
                        <i data-lucide="edit" class="w-4 h-4"></i>
                    </button>
                    <form action="{{ route('pos.settings.toggle', $method->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="p-2 {{ $method->is_active ? 'text-emerald-600 hover:bg-emerald-50' : 'text-slate-300 hover:bg-slate-50' }} rounded-lg transition-colors">
                            <i data-lucide="{{ $method->is_active ? 'toggle-right' : 'toggle-left' }}" class="w-6 h-6"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6 relative z-10">
                <h3 class="font-black text-lg text-slate-900 uppercase tracking-tight">{{ $method->name }}</h3>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">{{ $method->type == 'cash' ? 'Tunai' : ($method->type == 'qris' ? 'Non Tunai (QRIS)' : 'Non Tunai (Bank)') }}</p>
                
                @if($method->type != 'cash')
                <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Provider</p>
                        <p class="text-sm font-bold text-slate-600 truncate">{{ $method->provider }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">No. Rekening</p>
                        <p class="text-sm font-bold text-slate-600 truncate">{{ $method->account_number ?: '-' }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Decoration -->
            <div class="absolute -right-4 -bottom-4 opacity-[0.03] group-hover:opacity-[0.07] transition-opacity">
                @if($method->type == 'cash') <i data-lucide="banknote" class="w-32 h-32"></i>
                @elseif($method->type == 'qris') <i data-lucide="qr-code" class="w-32 h-32"></i>
                @elseif($method->type == 'bank') <i data-lucide="building-2" class="w-32 h-32"></i>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="add-payment-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('add-payment-modal')"></div>
    <div class="relative w-full max-w-lg bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">
        <form id="payment-form" action="{{ route('pos.settings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div id="form-method"></div>
            <div class="p-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h2 id="modal-title" class="text-2xl font-black text-slate-900 tracking-tight">Tambah Metode</h2>
                    <button type="button" onclick="closeModal('add-payment-modal')" class="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-400">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Nama Metode</label>
                        <input type="text" name="name" id="field-name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Tipe Pembayaran</label>
                        <select name="type" id="field-type" onchange="toggleFields()" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 font-bold text-sm appearance-none">
                            <option value="cash">Tunai (Cash)</option>
                            <option value="qris">QRIS</option>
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

        if (type !== 'cash') {
            extra.classList.remove('hidden');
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
