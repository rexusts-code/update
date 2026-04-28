@extends('layouts.app', ['title' => 'Profil Saya'])

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">Pengaturan Profil</h2>
        <p class="text-slate-500">Kelola informasi akun dan keamanan Anda</p>
    </div>

    <!-- Informasi Profil -->
    <div class="card p-8">
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>
</div>
@endsection
