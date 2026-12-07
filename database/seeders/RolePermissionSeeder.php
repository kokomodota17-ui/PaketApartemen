<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'penghuni.view', 'penghuni.create', 'penghuni.edit', 'penghuni.delete',
            'paket.view', 'paket.create', 'paket.ambil', 'paket.delete',
            'laporan.view', 'laporan.export',
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'role.view', 'role.manage',
            'setting.manage',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // Pengelola: kelola sistem + monitoring paket (read-only) + laporan
        Role::firstOrCreate(['name' => 'pengelola', 'guard_name' => 'web'])->syncPermissions([
            'paket.view', 'laporan.view', 'laporan.export',
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'role.view', 'role.manage', 'setting.manage',
        ]);

        // Admin: penghuni, paket (input/ambil/hapus), laporan
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web'])->syncPermissions([
            'penghuni.view', 'penghuni.create', 'penghuni.edit', 'penghuni.delete',
            'paket.view', 'paket.create', 'paket.ambil', 'paket.delete',
            'laporan.view', 'laporan.export',
        ]);

        // Satpam: input paket, lihat daftar, tandai diambil
        Role::firstOrCreate(['name' => 'satpam', 'guard_name' => 'web'])->syncPermissions([
            'paket.view', 'paket.create', 'paket.ambil',
        ]);
    }
}
