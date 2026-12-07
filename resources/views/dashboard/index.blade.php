@extends('layouts.app', ['title' => 'Dashboard', 'crumbs' => ['Dashboard' => null]])

@section('content')
@php
    $cards = [
        ['Total Paket',     $stat['total'],   'fa-boxes-stacked',  'from-primary-700 to-primary-500', 'Seluruh paket tercatat'],
        ['Belum Diambil',   $stat['belum'],   'fa-hourglass-half', 'from-warning-600 to-warning',        'Menunggu pengambilan'],
        ['Sudah Diambil',   $stat['sudah'],   'fa-circle-check',   'from-success-700 to-success-500',    'Telah diserahkan'],
        ['Paket Hari Ini',  $stat['hariIni'], 'fa-calendar-day',   'from-secondary-700 to-secondary-400','Masuk hari ini'],
    ];
@endphp

{{-- Kartu statistik --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($cards as [$label, $val, $icon, $grad, $hint])
    <div class="card flex items-center gap-4 p-5">
        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $grad }} text-xl text-white shadow-lg">
            <i class="fa-solid {{ $icon }}"></i>
        </div>
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
            <p class="text-3xl font-bold text-slate-800 font-['Poppins']">{{ number_format($val) }}</p>
            <p class="text-xs text-slate-400">{{ $hint }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Chart + peringatan --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="card lg:col-span-2">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-chart-line text-primary"></i> Paket Masuk 7 Hari Terakhir</div>
            <span class="badge-info">{{ array_sum($values) }} paket</span>
        </div>
        <div class="card-body"><div class="h-72"><canvas id="chartPaket"></canvas></div></div>
    </div>

    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fa-solid fa-triangle-exclamation text-warning"></i> Peringatan</div></div>
        <div class="card-body space-y-4">
            @if ($menumpuk > 0)
                <div class="rounded-xl border border-warning-200 bg-warning-50 p-4">
                    <p class="text-sm font-semibold text-warning-700"><i class="fa-solid fa-boxes-packing"></i> Paket menumpuk</p>
                    <p class="mt-1 text-3xl font-bold text-warning-600 font-['Poppins']">{{ $menumpuk }}</p>
                    <p class="text-xs text-warning-700">paket belum diambil lebih dari {{ $batas }} hari. Segera hubungi penghuni.</p>
                </div>
            @else
                <div class="rounded-xl border border-success-200 bg-success-50 p-4 text-sm text-success-700">
                    <i class="fa-solid fa-circle-check"></i> Tidak ada paket yang menumpuk. Kerja bagus!
                </div>
            @endif
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Tingkat pengambilan</span>
                    <strong>{{ $stat['total'] ? round($stat['sudah'] / $stat['total'] * 100) : 0 }}%</strong></div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-gradient-to-r from-secondary to-success" style="width: {{ $stat['total'] ? round($stat['sudah'] / $stat['total'] * 100) : 0 }}%"></div>
                </div>
            </div>
            @can('paket.create')
                <a href="{{ route('paket.create') }}" class="btn-primary w-full"><i class="fa-solid fa-plus"></i> Input Paket Masuk</a>
            @endcan
        </div>
    </div>
</div>

{{-- Dua tabel --}}
<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-clock-rotate-left text-primary"></i> 5 Paket Terbaru</div>
            @can('paket.view')<a href="{{ route('paket.index') }}" class="text-xs font-medium text-primary hover:underline">Lihat semua →</a>@endcan
        </div>
        <div class="overflow-x-auto">
            <table class="tbl">
                <thead><tr><th>No Resi</th><th>Penghuni</th><th>Rak</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($terbaru as $p)
                    <tr>
                        <td><div class="font-mono text-xs font-semibold text-slate-800">{{ $p->no_resi }}</div><div class="text-xs text-slate-400">{{ $p->ekspedisi }}</div></td>
                        <td><div class="font-medium">{{ $p->penghuni->nama }}</div><div class="text-xs text-slate-400">{{ $p->penghuni->unit }}</div></td>
                        <td>{{ $p->lokasi_rak }}</td>
                        <td>@if ($p->status === 'belum')<span class="badge-warning">Belum</span>@else<span class="badge-success">Sudah</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="4">@include('partials.empty', ['title' => 'Belum ada paket'])</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fa-solid fa-bell text-warning"></i> 5 Paket Belum Diambil Terlama</div>
            @can('paket.view')<a href="{{ route('paket.index', ['status' => 'belum']) }}" class="text-xs font-medium text-primary hover:underline">Lihat semua →</a>@endcan
        </div>
        <div class="overflow-x-auto">
            <table class="tbl">
                <thead><tr><th>No Resi</th><th>Penghuni</th><th>Rak</th><th>Lama</th></tr></thead>
                <tbody>
                @forelse ($terlama as $p)
                    <tr>
                        <td><div class="font-mono text-xs font-semibold text-slate-800">{{ $p->no_resi }}</div><div class="text-xs text-slate-400">{{ $p->tgl_datang->translatedFormat('d M Y') }}</div></td>
                        <td><div class="font-medium">{{ $p->penghuni->nama }}</div><div class="text-xs text-slate-400">{{ $p->penghuni->unit }}</div></td>
                        <td>{{ $p->lokasi_rak }}</td>
                        <td>
                            @if ($p->lama_hari > $batas)<span class="badge-danger"><i class="fa-solid fa-triangle-exclamation"></i> {{ $p->lama_hari }} hari</span>
                            @else<span class="badge-warning">{{ $p->lama_hari }} hari</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">@include('partials.empty', ['title' => 'Semua paket sudah diambil', 'text' => 'Tidak ada paket yang menunggu.'])</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('chartPaket');
    const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 280);
    grad.addColorStop(0, 'rgba(30,58,138,.28)');
    grad.addColorStop(1, 'rgba(13,148,136,.02)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @js($labels),
            datasets: [{
                label: 'Paket masuk',
                data: @js($values),
                borderColor: '#1e3a8a', backgroundColor: grad, fill: true, tension: .38,
                pointBackgroundColor: '#0d9488', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7,
            }],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f7' } },
                x: { grid: { display: false } },
            },
        },
    });
});
</script>
@endpush
