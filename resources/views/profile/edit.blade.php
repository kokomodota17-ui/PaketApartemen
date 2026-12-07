@extends('layouts.app', ['title' => 'Profil Saya', 'crumbs' => ['Akun' => null, 'Profil' => null]])

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <div class="card h-fit">
        <div class="card-body text-center">
            <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-primary to-secondary text-3xl font-bold text-white">{{ $user->inisial }}</span>
            <h3 class="mt-3 text-lg font-semibold text-slate-800">{{ $user->nama }}</h3>
            <p class="font-mono text-xs text-slate-500">&#64;{{ $user->username }}</p>
            <span class="badge-info mt-3 capitalize"><i class="fa-solid fa-user-shield"></i> {{ $user->role_name }}</span>
            <p class="mt-4 text-xs text-slate-400">Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" data-loading class="card lg:col-span-2" autocomplete="off">
        @csrf @method('PUT')
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-id-card text-primary"></i> Ubah Profil &amp; Password</div></div>
        <div class="card-body space-y-5">
            <div>
                <label class="label">Nama <span class="text-red-500">*</span></label>
                <input name="nama" value="{{ old('nama', $user->nama) }}" class="input @error('nama') input-error @enderror">
                @error('nama')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="border-t border-slate-100 pt-5">
                <p class="mb-3 text-sm font-semibold text-slate-700">Ganti Password <span class="font-normal text-slate-400">(opsional)</span></p>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="label">Password Lama</label><input type="password" name="current_password" class="input @error('current_password') input-error @enderror" autocomplete="current-password">@error('current_password')<p class="err">{{ $message }}</p>@enderror</div>
                    <div><label class="label">Password Baru</label><input type="password" name="password" class="input @error('password') input-error @enderror" autocomplete="new-password">@error('password')<p class="err">{{ $message }}</p>@enderror</div>
                    <div><label class="label">Konfirmasi</label><input type="password" name="password_confirmation" class="input" autocomplete="new-password"></div>
                </div>
            </div>
        </div>
        <div class="flex justify-end rounded-b-xl border-t border-slate-100 bg-slate-50/60 px-5 py-4">
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
