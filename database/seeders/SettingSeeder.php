<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put('nama_apartemen', 'Apartemen Griya Asri');
        Setting::put('alamat', 'Jl. Raya Serpong No. 88, Tangerang Selatan');
        Setting::put('kontak', '021-5551234');
        Setting::put('batas_hari', '3'); // paket dianggap menumpuk jika > N hari
    }
}
