@extends('layouts.app', ['title' => 'Pengaturan', 'crumbs' => ['Administrasi' => null, 'Pengaturan' => null]])

@section('content')
<div class="mx-auto max-w-3xl">
    <form method="POST" action="{{ route('pengaturan.update') }}" data-loading class="card">
        @csrf @method('PUT')
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-sliders text-primary"></i> Pengaturan Aplikasi</div></div>
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="label">Nama Apartemen <span class="text-red-500">*</span></label>
                <input name="nama_apartemen" value="{{ old('nama_apartemen', $setting['nama_apartemen']) }}" class="input @error('nama_apartemen') input-error @enderror">
                @error('nama_apartemen')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label">Alamat</label>
                <input name="alamat" value="{{ old('alamat', $setting['alamat']) }}" class="input">
            </div>
            <div>
                <label class="label">Kontak Resepsionis</label>
                <input name="kontak" value="{{ old('kontak', $setting['kontak']) }}" class="input">
            </div>
            <div>
                <label class="label">Batas Paket Menumpuk (hari) <span class="text-red-500">*</span></label>
                <input type="number" min="1" max="30" name="batas_hari" value="{{ old('batas_hari', $setting['batas_hari']) }}" class="input @error('batas_hari') input-error @enderror">
                @error('batas_hari')<p class="err">{{ $message }}</p>@else<p class="mt-1 text-xs text-slate-400">Dipakai pada peringatan di dashboard.</p>@enderror
            </div>
        </div>
        <div class="flex justify-end rounded-b-xl border-t border-slate-100 bg-slate-50/60 px-5 py-4">
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
