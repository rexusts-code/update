<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-rose-600">Hapus Akun</h2>
        <p class="mt-1 text-sm text-slate-500">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>
    </header>

    <button onclick="document.getElementById('modal-delete-account').classList.remove('hidden')" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-lg shadow-rose-500/20 transition-all">Hapus Akun Saya</button>

    <div id="modal-delete-account" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm hidden p-6">
        <div class="card w-full max-w-md p-8 shadow-2xl">
            <h2 class="text-lg font-bold text-slate-900">Apakah Anda yakin ingin menghapus akun?</h2>
            <p class="mt-1 text-sm text-slate-500">Tindakan ini tidak dapat dibatalkan. Silakan masukkan kata sandi Anda untuk mengonfirmasi.</p>

            <form method="post" action="{{ route('profile.destroy') }}" class="mt-6">
                @csrf
                @method('delete')

                <div>
                    <label for="password" class="sr-only">Kata Sandi</label>
                    <input id="password" name="password" type="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none" placeholder="Kata Sandi Anda" />
                    @error('password', 'userDeletion') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modal-delete-account').classList.add('hidden')" class="px-6 py-2.5 text-slate-600 font-bold hover:bg-slate-100 rounded-xl transition-all">Batal</button>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-lg shadow-rose-500/20 transition-all">Hapus Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</section>
