@php $edit = $penghuni->exists; @endphp
@extends('layouts.app', ['title' => $edit ? 'Edit Penghuni' : 'Tambah Penghuni', 'crumbs' => ['Penghuni' => route('penghuni.index'), ($edit ? 'Edit' : 'Tambah') => null]])

@section('content')
<div class="mx-auto max-w-3xl">
    <form method="POST" action="{{ $edit ? route('penghuni.update', $penghuni) : route('penghuni.store') }}" data-loading class="card">
        @csrf @if ($edit) @method('PUT') @endif
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-id-badge text-primary"></i> Data Penghuni</div></div>
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="label" for="nama">Nama Lengkap <span class="text-red-500">*</span></label>
                <input id="nama" name="nama" value="{{ old('nama', $penghuni->nama) }}" class="input @error('nama') input-error @enderror" placeholder="Contoh: Andi Prasetyo">
                @error('nama')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="lantai">Lantai <span class="text-red-500">*</span></label>
                <select id="lantai" name="lantai" class="input @error('lantai') input-error @enderror">
                    <option value="">— Pilih lantai —</option>
                    @for ($i = 1; $i <= 20; $i++)<option value="{{ $i }}" @selected(old('lantai', $penghuni->lantai) == $i)>Lantai {{ $i }}</option>@endfor
                </select>
                @error('lantai')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="no_pintu">No. Pintu <span class="text-red-500">*</span></label>
                <select id="no_pintu" name="no_pintu" class="input @error('no_pintu') input-error @enderror">
                    <option value="">— Pilih no. pintu —</option>
                    @for ($i = 1; $i <= 20; $i++)<option value="{{ $i }}" @selected(old('no_pintu', $penghuni->no_pintu) == $i)>Pintu {{ $i }}</option>@endfor
                </select>
                @error('no_pintu')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="no_hp">No. HP <span class="text-red-500">*</span></label>
                <input id="no_hp" name="no_hp" inputmode="numeric" value="{{ old('no_hp', $penghuni->no_hp) }}" class="input @error('no_hp') input-error @enderror" placeholder="081234567890">
                @error('no_hp')<p class="err">{{ $message }}</p>@else<p class="mt-1 text-xs text-slate-400">Hanya angka, 8–15 digit.</p>@enderror
            </div>
        </div>
        <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-4 rounded-b-xl">
            <a href="{{ route('penghuni.index') }}" class="btn-light">Batal</a>
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
        </div>
    </form>
</div>
@endsection
