<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Paket;
use App\Models\Penghuni;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function show(Request $request, string $jenis)
    {
        return view('laporan.index', ['jenis' => $jenis, 'data' => $this->dataset($jenis, $request)]);
    }

    /** Tampilan siap cetak (window.print) */
    public function cetak(Request $request, string $jenis)
    {
        return view('laporan.pdf', ['data' => $this->dataset($jenis, $request), 'cetak' => true]);
    }

    public function export(Request $request, string $jenis, string $format)
    {
        $data = $this->dataset($jenis, $request);
        $nama = "laporan-{$jenis}-" . now()->format('Ymd-His');

        if ($format === 'pdf') {
            return Pdf::loadView('laporan.pdf', ['data' => $data, 'cetak' => false])
                ->setPaper('a4', $jenis === 'rekap' ? 'portrait' : 'landscape')
                ->download("{$nama}.pdf");
        }

        return Excel::download(new LaporanExport($data), "{$nama}.xlsx");
    }

    /**
     * Dataset generik: dipakai oleh tampilan web, cetak, PDF, dan Excel
     * sehingga isi laporan selalu konsisten.
     */
    private function dataset(string $jenis, Request $request): array
    {
        return match ($jenis) {
            'belum' => $this->belumDiambil(),
            'sudah' => $this->sudahDiambil($request),
            'rekap' => $this->rekapLantai(),
            default => abort(404),
        };
    }

    private function belumDiambil(): array
    {
        $rows = Paket::with('penghuni')->belum()->oldest('tgl_datang')->get();

        return [
            'jenis'   => 'belum',
            'judul'   => 'Laporan Paket Belum Diambil',
            'periode' => 'Per ' . now()->translatedFormat('d F Y, H:i'),
            'kolom'   => ['No', 'No Resi', 'Penghuni', 'Unit', 'Ekspedisi', 'Lokasi Rak', 'Tgl Datang', 'Lama (hari)'],
            'baris'   => $rows->values()->map(fn ($p, $i) => [
                $i + 1, $p->no_resi, $p->penghuni->nama, $p->penghuni->unit, $p->ekspedisi,
                $p->lokasi_rak, $p->tgl_datang->format('d/m/Y H:i'), $p->lama_hari,
            ])->all(),
            'total'   => $rows->count(),
            'ringkas' => [['Total belum diambil', $rows->count()]],
        ];
    }

    private function sudahDiambil(Request $request): array
    {
        $dari   = $request->input('dari', now()->subDays(29)->toDateString());
        $sampai = $request->input('sampai', now()->toDateString());

        $rows = Paket::with('penghuni')->sudah()
            ->whereDate('tgl_ambil', '>=', $dari)
            ->whereDate('tgl_ambil', '<=', $sampai)
            ->latest('tgl_ambil')->get();

        return [
            'jenis'   => 'sudah',
            'judul'   => 'Laporan Paket Sudah Diambil',
            'periode' => 'Periode ' . date('d/m/Y', strtotime($dari)) . ' s.d. ' . date('d/m/Y', strtotime($sampai)),
            'dari'    => $dari,
            'sampai'  => $sampai,
            'kolom'   => ['No', 'No Resi', 'Penghuni', 'Unit', 'Ekspedisi', 'Tgl Datang', 'Tgl Ambil', 'Pengambil'],
            'baris'   => $rows->values()->map(fn ($p, $i) => [
                $i + 1, $p->no_resi, $p->penghuni->nama, $p->penghuni->unit, $p->ekspedisi,
                $p->tgl_datang->format('d/m/Y H:i'), $p->tgl_ambil->format('d/m/Y H:i'), $p->nama_pengambil,
            ])->all(),
            'total'   => $rows->count(),
            'ringkas' => [['Total sudah diambil', $rows->count()]],
        ];
    }

    private function rekapLantai(): array
    {
        $data = DB::table('penghuni')
            ->join('paket', 'paket.id_penghuni', '=', 'penghuni.id')
            ->where('paket.status', 'belum')
            ->groupBy('penghuni.lantai')
            ->selectRaw('penghuni.lantai, COUNT(paket.id) as total, COUNT(DISTINCT penghuni.id) as penerima')
            ->get()->keyBy('lantai');

        $baris = [];
        $total = 0;
        for ($l = 1; $l <= 20; $l++) {
            $jml = (int) ($data[$l]->total ?? 0);
            $total += $jml;
            $baris[] = [$l, 'Lantai ' . $l, (int) ($data[$l]->penerima ?? 0), $jml];
        }

        return [
            'jenis'   => 'rekap',
            'judul'   => 'Rekap Paket Belum Diambil per Lantai',
            'periode' => 'Per ' . now()->translatedFormat('d F Y, H:i'),
            'kolom'   => ['No', 'Lantai', 'Jumlah Penghuni Penerima', 'Paket Belum Diambil'],
            'baris'   => $baris,
            'total'   => $total,
            'ringkas' => [['Total paket belum diambil', $total], ['Lantai terdampak', count(array_filter($baris, fn ($b) => $b[3] > 0))]],
        ];
    }
}
