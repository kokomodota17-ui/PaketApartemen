<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $data['judul'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; margin: 18px; }
        .head { border-bottom: 3px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 12px; }
        .head h1 { margin: 0; font-size: 17px; color: #1e3a8a; }
        .head p { margin: 2px 0 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3a8a; color: #fff; text-align: left; padding: 6px 7px; font-size: 10px; }
        td { padding: 5px 7px; border-bottom: 1px solid #e2e8f0; }
        tbody tr:nth-child(even) td { background: #f8fafc; }
        tfoot td { font-weight: bold; background: #eef2ff; border-top: 2px solid #1e3a8a; }
        .foot { margin-top: 14px; color: #94a3b8; font-size: 9px; }
        .noprint { margin-bottom: 12px; }
        @media print { .noprint { display: none; } }
    </style>
</head>
<body @if (! empty($cetak)) onload="window.print()" @endif>
    @if (! empty($cetak))
        <div class="noprint"><button onclick="window.print()">🖨️ Cetak</button> <button onclick="window.close()">Tutup</button></div>
    @endif

    <div class="head">
        <h1>SiPaket — {{ $data['judul'] }}</h1>
        <p>{{ \App\Models\Setting::get('nama_apartemen', 'Apartemen') }} &middot; {{ $data['periode'] }}</p>
    </div>

    <table>
        <thead><tr>@foreach ($data['kolom'] as $k)<th>{{ $k }}</th>@endforeach</tr></thead>
        <tbody>
        @forelse ($data['baris'] as $row)
            <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
        @empty
            <tr><td colspan="{{ count($data['kolom']) }}" style="text-align:center;padding:20px">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
        <tfoot><tr><td colspan="{{ count($data['kolom']) - 1 }}" style="text-align:right">Total</td><td>{{ number_format($data['total']) }}</td></tr></tfoot>
    </table>

    <p class="foot">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WIB oleh {{ auth()->user()->nama ?? '-' }} &middot; &copy; {{ date('Y') }} SiPaket</p>
</body>
</html>
