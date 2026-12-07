@extends('layouts.app', ['title' => $data['judul'], 'crumbs' => ['Laporan' => null, $data['judul'] => null]])

@section('actions')
    @can('laporan.export')
        @php $q = request()->query(); @endphp
        <a href="{{ route('laporan.export', array_merge(['jenis' => $jenis, 'format' => 'pdf'], $q)) }}" class="btn-danger"><i class="fa-solid fa-file-pdf"></i> Export PDF</a>
        <a href="{{ route('laporan.export', array_merge(['jenis' => $jenis, 'format' => 'excel'], $q)) }}" class="btn-success"><i class="fa-solid fa-file-excel"></i> Export Excel</a>
        <a href="{{ route('laporan.cetak', array_merge(['jenis' => $jenis], $q)) }}" target="_blank" class="btn-light"><i class="fa-solid fa-print"></i> Cetak</a>
    @endcan
@endsection

@section('content')
{{-- Tab jenis laporan --}}
<div class="mb-5 flex flex-wrap gap-2">
    @foreach (['belum' => ['Belum Diambil', 'fa-hourglass-half'], 'sudah' => ['Sudah Diambil', 'fa-circle-check'], 'rekap' => ['Rekap per Lantai', 'fa-building']] as $k => [$lbl, $ic])
        <a href="{{ route('laporan.show', $k) }}" class="{{ $jenis === $k ? 'btn-primary' : 'btn-light' }}"><i class="fa-solid {{ $ic }}"></i> {{ $lbl }}</a>
    @endforeach
</div>

{{-- Ringkasan --}}
<div class="mb-5 grid gap-4 sm:grid-cols-3">
    @foreach ($data['ringkas'] as [$lbl, $val])
        <div class="card flex items-center gap-4 p-5">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-100 text-lg text-primary"><i class="fa-solid fa-chart-pie"></i></div>
            <div><p class="text-xs uppercase tracking-wide text-slate-500">{{ $lbl }}</p><p class="text-2xl font-bold text-slate-800 font-['Poppins']">{{ number_format($val) }}</p></div>
        </div>
    @endforeach
    <div class="card flex items-center gap-4 p-5">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-100 text-lg text-secondary"><i class="fa-solid fa-calendar-days"></i></div>
        <div><p class="text-xs uppercase tracking-wide text-slate-500">Periode</p><p class="text-sm font-semibold text-slate-800">{{ $data['periode'] }}</p></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-table-list text-primary"></i> {{ $data['judul'] }}</div>
        @if ($jenis === 'sudah')
            <form method="GET" class="flex flex-wrap items-end gap-2">
                <div><label class="label !mb-0.5 text-xs">Dari</label><input type="date" name="dari" value="{{ $data['dari'] }}" class="input"></div>
                <div><label class="label !mb-0.5 text-xs">Sampai</label><input type="date" name="sampai" value="{{ $data['sampai'] }}" class="input"></div>
                <button class="btn-primary"><i class="fa-solid fa-filter"></i> Terapkan</button>
            </form>
        @endif
    </div>
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr>@foreach ($data['kolom'] as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse ($data['baris'] as $row)
                <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($data['kolom']) }}">@include('partials.empty', ['title' => 'Tidak ada data', 'text' => 'Tidak ada data laporan untuk kriteria ini.'])</td></tr>
            @endforelse
            </tbody>
            @if ($data['baris'])
            <tfoot>
                <tr class="bg-slate-50 font-semibold"><td colspan="{{ count($data['kolom']) - 1 }}" class="px-4 py-3 text-right">Total</td><td class="px-4 py-3">{{ number_format($data['total']) }}</td></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
