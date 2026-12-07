@php $edit = $user->exists; $roleNow = old('role', $edit ? $user->role_name : ''); @endphp
@extends('layouts.app', ['title' => $edit ? 'Edit User' : 'Tambah User', 'crumbs' => ['Administrasi' => null, 'User' => route('users.index'), ($edit ? 'Edit' : 'Tambah') => null]])

@section('content')
<div class="mx-auto max-w-3xl">
    <form method="POST" action="{{ $edit ? route('users.update', $user) : route('users.store') }}" data-loading class="card" autocomplete="off">
        @csrf @if ($edit) @method('PUT') @endif
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-user-gear text-primary"></i> Data Akun</div></div>
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="nama">Nama <span class="text-red-500">*</span></label>
                <input id="nama" name="nama" value="{{ old('nama', $user->nama) }}" class="input @error('nama') input-error @enderror">
                @error('nama')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="username">Username <span class="text-red-500">*</span></label>
                <input id="username" name="username" value="{{ old('username', $user->username) }}" class="input @error('username') input-error @enderror">
                @error('username')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="role">Role <span class="text-red-500">*</span></label>
                <select id="role" name="role" class="input @error('role') input-error @enderror" @disabled($edit && $user->id === auth()->id())>
                    <option value="">— Pilih role —</option>
                    @foreach ($roles as $r)<option value="{{ $r->name }}" @selected($roleNow === $r->name)>{{ ucfirst($r->name) }}</option>@endforeach
                </select>
                @if ($edit && $user->id === auth()->id())<input type="hidden" name="role" value="{{ $user->role_name }}"><p class="mt-1 text-xs text-slate-400">Role akun sendiri tidak dapat diubah.</p>@endif
                @error('role')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Password @unless($edit)<span class="text-red-500">*</span>@endunless</label>
                <input id="password" type="password" name="password" class="input @error('password') input-error @enderror" autocomplete="new-password">
                @error('password')<p class="err">{{ $message }}</p>@else<p class="mt-1 text-xs text-slate-400">{{ $edit ? 'Kosongkan jika tidak ingin mengganti.' : 'Minimal 6 karakter.' }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password">
            </div>
        </div>
        <div class="flex justify-end gap-2 rounded-b-xl border-t border-slate-100 bg-slate-50/60 px-5 py-4">
            <a href="{{ route('users.index') }}" class="btn-light">Batal</a>
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection
