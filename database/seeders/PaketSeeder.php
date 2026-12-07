<?php

namespace Database\Seeders;

use App\Models\Paket;
use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class PaketSeeder extends Seeder
{
    public function run(): void
    {
        $penghuni = Penghuni::orderBy('id')->get();

        // [index penghuni, ekspedisi, resi, rak, hari lalu, sudah diambil?]
        $data = [
            [0, 'JNE',           'JNE0012345678', 'Rak A1', 0, false],
            [1, 'J&T',           'JT5012345001',  'Rak A2', 0, false],
            [2, 'SiCepat',       'SC0099887766',  'Rak B1', 1, false],
            [3, 'Pos Indonesia', 'POS220011334',  'Rak B2', 2, false],
            [4, 'AnterAja',      'AA10020030040', 'Rak C1', 3, false],
            [5, 'Ninja',         'NINJA7788991',  'Rak C2', 5, false],
            [6, 'JNE',           'JNE0098765432', 'Rak A3', 6, false],
            [7, 'J&T',           'JT5012345002',  'Rak B3', 4, true],
            [8, 'SiCepat',       'SC0011223344',  'Rak A1', 5, true],
            [9, 'Lainnya',       'LNY-20260001',  'Rak D1', 2, true],
        ];

        foreach ($data as [$i, $eks, $resi, $rak, $hari, $sudah]) {
            $p = $penghuni[$i];
            $datang = now()->subDays($hari)->setTime(rand(8, 17), rand(0, 59));

            Paket::create([
                'id_penghuni'    => $p->id,
                'ekspedisi'      => $eks,
                'no_resi'        => $resi,
                'lokasi_rak'     => $rak,
                'tgl_datang'     => $datang,
                'status'         => $sudah ? 'sudah' : 'belum',
                'tgl_ambil'      => $sudah ? $datang->copy()->addHours(rand(2, 20)) : null,
                'nama_pengambil' => $sudah ? $p->nama : null,
            ]);
        }
    }
}
