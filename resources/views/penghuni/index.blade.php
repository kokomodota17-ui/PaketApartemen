@extends('layouts.app', ['title' => 'Data Penghuni', 'crumbs' => ['Penghuni' => null]])

@section('actions')
    @can('penghuni.create')
        <a href="{{ route('penghuni.create') }}" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Tambah Penghuni</a>
    @endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-users text-primary"></i> Daftar Penghuni <span class="badge-gray">{{ $penghuni->total() }} data</span></div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / lantai / pintu..." class="input w-56 pl-8">
            </div>
            <select name="lantai" class="input w-36" onchange="this.form.submit()">
                <option value="">Semua lantai</option>
                @for ($i = 1; $i <= 20; $i++)<option value="{{ $i }}" @selected(request('lantai') == $i)>Lantai {{ $i }}</option>@endfor
            </select>
            <button class="btn-light"><i class="fa-solid fa-filter"></i> Cari</button>
            @if (request()->hasAny(['q', 'lantai']))<a href="{{ route('penghuni.index') }}" class="btn-light" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>@endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th class="w-14">No</th><th>Nama</th><th>Lantai</th><th>No. Pintu</th><th>No. HP</th><th class="text-center">Paket Aktif</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($penghuni as $i => $p)
                <tr>
                    <td class="text-slate-400">{{ $penghuni->firstItem() + $i }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary">{{ mb_strtoupper(mb_substr($p->nama, 0, 1)) }}</span>
                            <span class="font-medium text-slate-800">{{ $p->nama }}</span>
                        </div>
                    </td>
                    <td><span class="badge-info">Lantai {{ $p->lantai }}</span></td>
                    <td>{{ $p->no_pintu }}</td>
                    <td><i class="fa-brands fa-whatsapp text-success"></i> {{ $p->no_hp }}</td>
                    <td class="text-center">
                        @if ($p->paket_aktif_count > 0)<span class="badge-warning">{{ $p->paket_aktif_count }} paket</span>
                        @else<span class="badge-gray">0</span>@endif
                    </td>
                    <td>
                        <div class="flex justify-end gap-1.5">
                            @can('penghuni.edit')
                                <a href="{{ route('penghuni.edit', $p) }}" class="btn-light btn-sm" title="Edit"><i class="fa-solid fa-pen text-primary"></i></a>
                            @endcan
                            @can('penghuni.delete')
                                <form method="POST" action="{{ route('penghuni.destroy', $p) }}" data-confirm="Data penghuni {{ $p->nama }} akan dihapus permanen.">
                                    @csrf @method('DELETE')
                                    <button class="btn-light btn-sm" title="Hapus"><i class="fa-solid fa-trash text-red-600"></i></button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.empty', ['title' => 'Data penghuni tidak ditemukan', 'text' => 'Coba ubah kata kunci pencarian atau tambahkan penghuni baru.', 'url' => auth()->user()->can('penghuni.create') ? route('penghuni.create') : null, 'label' => 'Tambah Penghuni'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($penghuni->hasPages())<div class="border-t border-slate-100 px-5 py-3">{{ $penghuni->links() }}</div>@endif
</div>
@endsection
