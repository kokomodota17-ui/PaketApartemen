<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['pengelola', 'pengelola123', 'Budi Pengelola', 'pengelola'],
            ['admin',     'admin123',     'Siti Administrator', 'admin'],
            ['satpam',    'satpam123',    'Joko Satpam', 'satpam'],
        ];

        foreach ($akun as [$username, $password, $nama, $role]) {
            $user = User::updateOrCreate(
                ['username' => $username],
                ['nama' => $nama, 'password' => Hash::make($password)] // bcrypt
            );
            $user->syncRoles([$role]);
        }
    }
}
