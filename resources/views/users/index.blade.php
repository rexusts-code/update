@extends('layouts.app', ['title' => 'Manajemen Pengguna'])

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Daftar Pengguna</h2>
            <p class="text-slate-500">Kelola hak akses dan akun karyawan Anda</p>
        </div>
        <button onclick="document.getElementById('modal-user').classList.remove('hidden')" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-blue-500/20">
            <i data-lucide="user-plus" class="w-5 h-5"></i>
            Tambah Pengguna
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($users as $user)
        <div class="card p-6 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $user->name }}</h3>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="px-2 py-1 {{ $user->role === 'admin' ? 'bg-rose-100 text-rose-600' : ($user->role === 'manager' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600') }} text-[10px] font-bold rounded uppercase tracking-wider">
                    {{ $user->role }}
                </span>
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-50 flex items-center justify-between">
                <span class="text-[10px] text-slate-400 font-medium italic">Terdaftar: {{ $user->created_at->format('d/m/Y') }}</span>
                <div class="flex items-center gap-3">
                    <button onclick="editUser({{ json_encode($user) }})" class="text-blue-600 hover:text-blue-800 text-xs font-bold">Edit</button>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-bold delete-confirm">Hapus</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Edit User -->
<div id="modal-edit-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Edit Akun Pengguna</h3>
            <button onclick="document.getElementById('modal-edit-user').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form id="edit-user-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="edit-name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="edit-email" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Peran (Role)</label>
                <select name="role" id="edit-role" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                    <option value="admin">Administrator</option>
                    <option value="owner">Owner / Pemilik</option>
                    <option value="manager">Manager Toko</option>
                    <option value="cashier">Kasir (Karyawan)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<!-- Modal User -->
<div id="modal-user" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
    <div class="card w-full max-w-md p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Tambah Akun Baru</h3>
            <button onclick="document.getElementById('modal-user').classList.add('hidden')" class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($errors->any())
                <div class="p-3 bg-rose-50 border border-rose-100 text-rose-600 text-xs rounded-xl">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Peran (Role)</label>
                <select name="role" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none">
                    <option value="admin">Administrator</option>
                    <option value="owner">Owner / Pemilik</option>
                    <option value="manager">Manager Toko</option>
                    <option value="cashier">Kasir (Karyawan)</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/20 transition-all mt-4">
                Buat Akun Sekarang
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editUser(user) {
        document.getElementById('edit-name').value = user.name;
        document.getElementById('edit-email').value = user.email;
        document.getElementById('edit-role').value = user.role;
        document.getElementById('edit-user-form').action = "/users/" + user.id;
        document.getElementById('modal-edit-user').classList.remove('hidden');
    }

    @if($errors->any())
        document.getElementById('modal-user').classList.remove('hidden');
    @endif
</script>
@endpush
