@extends('layouts.app', ['title' => 'Input Paket Masuk', 'crumbs' => ['Paket' => route('paket.index'), 'Input Paket' => null]])

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
    <form method="POST" action="{{ route('paket.store') }}" data-loading class="card lg:col-span-2">
        @csrf
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-box-open text-primary"></i> Form Paket Masuk</div></div>
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="label" for="id_penghuni">Penghuni Penerima <span class="text-red-500">*</span></label>
                <select id="id_penghuni" name="id_penghuni" class="input" data-placeholder="Cari nama / lantai penghuni...">
                    <option value=""></option>
                    @foreach ($penghuni as $p)
                        <option value="{{ $p->id }}" @selected(old('id_penghuni') == $p->id)>{{ $p->nama }} — Lantai {{ $p->lantai }} / Pintu {{ $p->no_pintu }}</option>
                    @endforeach
                </select>
                @error('id_penghuni')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="ekspedisi">Ekspedisi <span class="text-red-500">*</span></label>
                <select id="ekspedisi" name="ekspedisi" class="input @error('ekspedisi') input-error @enderror">
                    <option value="">— Pilih ekspedisi —</option>
                    @foreach ($ekspedisi as $e)<option @selected(old('ekspedisi') === $e)>{{ $e }}</option>@endforeach
                </select>
                @error('ekspedisi')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="lokasi_rak">Lokasi Rak <span class="text-red-500">*</span></label>
                <input id="lokasi_rak" name="lokasi_rak" value="{{ old('lokasi_rak') }}" class="input @error('lokasi_rak') input-error @enderror" placeholder="Contoh: Rak B2">
                @error('lokasi_rak')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="no_resi">No. Resi <span class="text-red-500">*</span></label>
                <input id="no_resi" name="no_resi" value="{{ old('no_resi') }}" class="input font-mono @error('no_resi') input-error @enderror" placeholder="Contoh: JNE0012345678">
                @error('no_resi')<p class="err">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex justify-end gap-2 rounded-b-xl border-t border-slate-100 bg-slate-50/60 px-5 py-4">
            <a href="{{ route('paket.index') }}" class="btn-light">Batal</a>
            <button type="submit" class="btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Paket</button>
        </div>
    </form>

    <div class="card h-fit">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-circle-info text-secondary"></i> Informasi</div></div>
        <div class="card-body space-y-3 text-sm text-slate-600">
            <div class="flex gap-3"><i class="fa-solid fa-flag mt-0.5 text-warning"></i><span>Status awal paket akan otomatis: <span class="badge-warning">Belum diambil</span></span></div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#id_penghuni').select2({ width: '100%', placeholder: $('#id_penghuni').data('placeholder'), allowClear: true });
    });
</script>
@endpush