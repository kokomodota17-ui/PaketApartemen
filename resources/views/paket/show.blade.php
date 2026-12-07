@extends('layouts.app', ['title' => 'Detail Paket', 'crumbs' => ['Paket' => route('paket.index'), $paket->no_resi => null]])

@section('actions')
    <a href="{{ route('paket.index') }}" class="btn-light"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
@endsection

@section('content')
<div x-data="{ ambil: false, action: @js(route('paket.ambil', $paket)), resi: @js($paket->no_resi), penghuni: @js($paket->penghuni->nama), nama: @js($paket->penghuni->nama) }" class="grid gap-6 lg:grid-cols-3">

    <div class="card lg:col-span-2">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-box text-primary"></i> Informasi Paket</div>
            @if ($paket->status === 'belum')<span class="badge-warning"><i class="fa-solid fa-hourglass-half"></i> Belum diambil</span>
            @else<span class="badge-success"><i class="fa-solid fa-circle-check"></i> Sudah diambil</span>@endif
        </div>
        <dl class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2">
            @php
                $rows = [
                    ['No. Resi', $paket->no_resi, 'font-mono font-semibold'],
                    ['Ekspedisi', $paket->ekspedisi, ''],
                    ['Lokasi Rak', $paket->lokasi_rak, 'font-semibold'],
                    ['Tanggal Datang', $paket->tgl_datang->translatedFormat('l, d F Y · H:i') . ' WIB', ''],
                    ['Tanggal Diambil', $paket->tgl_ambil ? $paket->tgl_ambil->translatedFormat('l, d F Y · H:i') . ' WIB' : '—', ''],
                    ['Nama Pengambil', $paket->nama_pengambil ?? '—', ''],
                    ['Lama Tersimpan', $paket->lama_hari . ' hari', ''],
                ];
            @endphp
            @foreach ($rows as [$k, $v, $cls])
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $k }}</dt><dd class="mt-1 text-slate-800 {{ $cls }}">{{ $v }}</dd></div>
            @endforeach
        </dl>
        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-4 rounded-b-xl">
            @can('paket.ambil')
                @if ($paket->status === 'belum')
                    <button type="button" class="btn-success" @click="ambil = true"><i class="fa-solid fa-hand-holding-hand"></i> Tandai Diambil</button>
                @endif
            @endcan
            @can('paket.delete')
                <form method="POST" action="{{ route('paket.destroy', $paket) }}" data-confirm="Paket {{ $paket->no_resi }} akan dihapus permanen.">
                    @csrf @method('DELETE')
                    <button class="btn-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card h-fit">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-user text-secondary"></i> Penghuni Penerima</div></div>
        <div class="card-body text-center">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-primary to-secondary text-2xl font-bold text-white">{{ mb_strtoupper(mb_substr($paket->penghuni->nama, 0, 1)) }}</span>
            <h3 class="mt-3 font-semibold text-slate-800">{{ $paket->penghuni->nama }}</h3>
            <p class="text-sm text-slate-500">{{ $paket->penghuni->unit }}</p>
            <p class="mt-2 text-sm"><i class="fa-brands fa-whatsapp text-success"></i> {{ $paket->penghuni->no_hp }}</p>
        </div>
    </div>

    @can('paket.ambil') @include('paket.modal-ambil') @endcan
</div>
@endsection
