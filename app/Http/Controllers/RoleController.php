<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /** Role bawaan: nama dikunci & tidak boleh dihapus */
    public const PROTECTED = ['pengelola', 'admin', 'satpam'];

    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->with('permissions')->orderBy('id')->get();

        return view('roles.index', ['roles' => $roles, 'protected' => self::PROTECTED]);
    }

    public function create()
    {
        return view('roles.form', $this->formData(new Role()));
    }

    public function store(RoleRequest $request)
    {
        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('roles.form', $this->formData($role));
    }

    public function update(RoleRequest $request, Role $role)
    {
        $locked = in_array($role->name, self::PROTECTED);
        if (! $locked) {
            $role->update(['name' => $request->name]);
        }

        $perms = $request->input('permissions', []);
        if ($role->name === 'pengelola') {
            // anti-lockout: pengelola harus selalu bisa mengelola role/user/pengaturan
            $perms = array_unique(array_merge($perms, ['role.view', 'role.manage', 'user.view', 'setting.manage']));
        }
        $role->syncPermissions($perms);

        return redirect()->route('roles.index')->with('success', "Hak akses role {$role->name} berhasil diperbarui.");
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, self::PROTECTED)) {
            return back()->with('error', 'Role bawaan sistem tidak dapat dihapus.');
        }
        if ($role->users()->exists()) {
            return back()->with('error', 'Role masih dipakai oleh user, pindahkan user terlebih dahulu.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }

    private function formData(Role $role): array
    {
        return [
            'role'      => $role,
            'locked'    => in_array($role->name, self::PROTECTED),
            // dikelompokkan per modul (penghuni, paket, laporan, ...)
            'grouped'   => Permission::orderBy('id')->get()->groupBy(fn ($p) => explode('.', $p->name)[0]),
            'dimiliki'  => $role->exists ? $role->permissions->pluck('name')->all() : [],
        ];
    }
}
