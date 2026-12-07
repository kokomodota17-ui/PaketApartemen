<?php

namespace Database\Seeders;

use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class PenghuniSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Andi Prasetyo', 1, 3], ['Bunga Lestari', 2, 5], ['Chandra Wijaya', 3, 8],
            ['Dewi Anggraini', 4, 2], ['Eko Saputra', 5, 11], ['Fitri Handayani', 6, 6],
            ['Gilang Ramadhan', 7, 14], ['Hana Permata', 8, 1], ['Irfan Maulana', 9, 9],
            ['Jihan Aulia', 10, 4], ['Kevin Santoso', 11, 17], ['Lestari Ningsih', 12, 7],
            ['Mario Gunawan', 13, 12], ['Nadia Putri', 14, 20], ['Oscar Hartono', 15, 15],
            ['Putri Rahayu', 16, 10], ['Qori Fadilah', 17, 13], ['Rizky Firmansyah', 18, 18],
            ['Sinta Maharani', 19, 16], ['Tegar Pradipta', 20, 19],
        ];

        foreach ($data as $i => [$nama, $lantai, $pintu]) {
            Penghuni::create([
                'nama' => $nama, 'lantai' => $lantai, 'no_pintu' => $pintu,
                'no_hp' => '08121' . str_pad((string) (100000 + $i * 7311), 6, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
