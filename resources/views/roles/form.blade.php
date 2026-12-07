@php $edit = $role->exists; $icons = ['penghuni' => 'fa-users', 'paket' => 'fa-boxes-stacked', 'laporan' => 'fa-chart-pie', 'user' => 'fa-user-gear', 'role' => 'fa-user-shield', 'setting' => 'fa-sliders']; @endphp
@extends('layouts.app', ['title' => $edit ? 'Atur Hak Akses Role' : 'Tambah Role', 'crumbs' => ['Administrasi' => null, 'Role & Permission' => route('roles.index'), ($edit ? 'Edit' : 'Tambah') => null]])

@section('content')
<form method="POST" action="{{ $edit ? route('roles.update', $role) : route('roles.store') }}" data-loading class="mx-auto max-w-4xl space-y-5"
      x-data="{ all(v){ document.querySelectorAll('.perm').forEach(c => c.checked = v) } }">
    @csrf @if ($edit) @method('PUT') @endif

    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-tag text-primary"></i> Nama Role</div></div>
        <div class="card-body">
            <input name="name" value="{{ old('name', $role->name) }}" @readonly($locked) class="input max-w-sm {{ $locked ? 'bg-slate-100' : '' }} @error('name') input-error @enderror" placeholder="contoh: supervisor">
            @if ($locked)<p class="mt-1 text-xs text-slate-400">Nama role bawaan tidak dapat diubah.</p>@endif
            @error('name')<p class="err">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-key text-primary"></i> Permission per Modul</div>
            <div class="flex gap-2">
                <button type="button" class="btn-light btn-sm" @click="all(true)">Pilih semua</button>
                <button type="button" class="btn-light btn-sm" @click="all(false)">Kosongkan</button>
            </div>
        </div>
        <div class="card-body grid gap-4 sm:grid-cols-2">
            @foreach ($grouped as $modul => $perms)
                <fieldset class="rounded-xl border border-slate-200 p-4">
                    <legend class="px-2 text-sm font-semibold capitalize text-slate-700"><i class="fa-solid {{ $icons[$modul] ?? 'fa-cube' }} text-primary"></i> {{ $modul }}</legend>
                    <div class="space-y-2">
                        @foreach ($perms as $p)
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="permissions[]" value="{{ $p->name }}" class="perm rounded border-slate-300 text-primary focus:ring-primary"
                                       @checked(in_array($p->name, old('permissions', $dimiliki)))>
                                <span class="font-mono text-xs">{{ $p->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>
        @if ($role->name === 'pengelola')<p class="px-5 pb-4 text-xs text-warning-700"><i class="fa-solid fa-triangle-exclamation"></i> Permission role.view, role.manage, user.view dan setting.manage selalu dipertahankan untuk Pengelola agar tidak terkunci.</p>@endif
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('roles.index') }}" class="btn-light">Batal</a>
        <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
    </div>
</form>
@endsection
