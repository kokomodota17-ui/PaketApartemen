<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'total'    => Paket::count(),
            'belum'    => Paket::belum()->count(),
            'sudah'    => Paket::sudah()->count(),
            'hariIni'  => Paket::whereDate('tgl_datang', today())->count(),
        ];

        // Paket masuk 7 hari terakhir (termasuk hari ini)
        $mulai = today()->subDays(6);
        $perHari = Paket::where('tgl_datang', '>=', $mulai)
            ->selectRaw('DATE(tgl_datang) as tgl, COUNT(*) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');

        $labels = $values = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $mulai->copy()->addDays($i);
            $labels[] = $d->translatedFormat('D, d M');
            $values[] = (int) ($perHari[$d->toDateString()] ?? 0);
        }

        $batas = (int) Setting::get('batas_hari', 3);

        return view('dashboard.index', [
            'stat'      => $stat,
            'labels'    => $labels,
            'values'    => $values,
            'terbaru'   => Paket::with('penghuni')->latest('tgl_datang')->take(5)->get(),
            'terlama'   => Paket::with('penghuni')->belum()->oldest('tgl_datang')->take(5)->get(),
            'batas'     => $batas,
            'menumpuk'  => Paket::belum()->where('tgl_datang', '<', now()->subDays($batas))->count(),
        ]);
    }
}
