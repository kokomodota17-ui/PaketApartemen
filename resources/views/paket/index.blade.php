@extends('layouts.app', ['title' => 'Daftar Paket', 'crumbs' => ['Paket' => null]])

@section('actions')
    @can('paket.create')
        <a href="{{ route('paket.create') }}" class="btn-primary"><i class="fa-solid fa-box-open"></i> Input Paket Masuk</a>
    @endcan
@endsection

@section('content')
<div x-data="{ ambil: false, action: '', resi: '', penghuni: '', nama: '' }">

    {{-- Filter --}}
    <form method="GET" class="card mb-5">
        <div class="card-body grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label class="label">Cari</label>
                <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="No. resi / nama penghuni">
            </div>
            <div>
                <label class="label">Status</label>
                <select name="status" class="input">
                    <option value="">Semua</option>
                    <option value="belum" @selected(request('status') === 'belum')>Belum diambil</option>
                    <option value="sudah" @selected(request('status') === 'sudah')>Sudah diambil</option>
                </select>
            </div>
            <div>
                <label class="label">Ekspedisi</label>
                <select name="ekspedisi" class="input">
                    <option value="">Semua</option>
                    @foreach ($ekspedisi as $e)<option @selected(request('ekspedisi') === $e)>{{ $e }}</option>@endforeach
                </select>
            </div>
            <div><label class="label">Dari tanggal</label><input type="date" name="dari" value="{{ request('dari') }}" class="input"></div>
            <div><label class="label">Sampai</label><input type="date" name="sampai" value="{{ request('sampai') }}" class="input"></div>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-6 lg:justify-end">
                <a href="{{ route('paket.index') }}" class="btn-light"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                <button class="btn-primary"><i class="fa-solid fa-filter"></i> Terapkan Filter</button>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-boxes-stacked text-primary"></i> Data Paket <span class="badge-gray">{{ $paket->total() }} data</span></div>
        </div>
        <div class="overflow-x-auto">
            <table class="tbl">
                <thead><tr><th>No Resi</th><th>Penghuni</th><th>Ekspedisi</th><th>Lokasi Rak</th><th>Tgl Datang</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @forelse ($paket as $p)
                    <tr>
                        <td class="font-mono text-xs font-semibold text-slate-800">{{ $p->no_resi }}</td>
                        <td><div class="font-medium text-slate-800">{{ $p->penghuni->nama }}</div><div class="text-xs text-slate-400">Lantai {{ $p->penghuni->lantai }} / Pintu {{ $p->penghuni->no_pintu }}</div></td>
                        <td><span class="badge-teal"><i class="fa-solid fa-truck-fast"></i> {{ $p->ekspedisi }}</span></td>
                        <td><span class="badge-gray"><i class="fa-solid fa-warehouse"></i> {{ $p->lokasi_rak }}</span></td>
                        <td><div>{{ $p->tgl_datang->translatedFormat('d M Y') }}</div><div class="text-xs text-slate-400">{{ $p->tgl_datang->format('H:i') }} WIB</div></td>
                        <td>
                            @if ($p->status === 'belum')<span class="badge-warning"><i class="fa-solid fa-hourglass-half"></i> Belum diambil</span>
                            @else<span class="badge-success"><i class="fa-solid fa-circle-check"></i> Sudah diambil</span>@endif
                        </td>
                        <td>
                            <div class="flex justify-end gap-1.5">
                                <a href="{{ route('paket.show', $p) }}" class="btn-light btn-sm" title="Detail"><i class="fa-solid fa-eye text-primary"></i></a>
                                @can('paket.ambil')
                                    @if ($p->status === 'belum')
                                        <button type="button" class="btn-success btn-sm" title="Ambil"
                                            @click="ambil = true; action = @js(route('paket.ambil', $p)); resi = @js($p->no_resi); penghuni = @js($p->penghuni->nama); nama = @js($p->penghuni->nama)">
                                            <i class="fa-solid fa-hand-holding-hand"></i> Ambil
                                        </button>
                                    @endif
                                @endcan
                                @can('paket.delete')
                                    <form method="POST" action="{{ route('paket.destroy', $p) }}" data-confirm="Paket {{ $p->no_resi }} akan dihapus permanen.">
                                        @csrf @method('DELETE')
                                        <button class="btn-light btn-sm" title="Hapus"><i class="fa-solid fa-trash text-red-600"></i></button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">@include('partials.empty', ['title' => 'Paket tidak ditemukan', 'text' => 'Tidak ada paket yang sesuai dengan filter.', 'url' => auth()->user()->can('paket.create') ? route('paket.create') : null, 'label' => 'Input Paket Masuk'])</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($paket->hasPages())<div class="border-t border-slate-100 px-5 py-3">{{ $paket->links() }}</div>@endif
    </div>

    @can('paket.ambil')
        @include('paket.modal-ambil')
    @endcan
</div>
@endsection
