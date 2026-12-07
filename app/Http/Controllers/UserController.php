<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('roles')
            ->when($request->q, fn ($q, $kw) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$kw}%")->orWhere('username', 'like', "%{$kw}%")))
            ->when($request->role, fn ($q, $r) => $q->role($r))
            ->orderBy('nama')->paginate(10)->withQueryString();

        return view('users.index', ['users' => $users, 'roles' => Role::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(), 'roles' => Role::orderBy('name')->get()]);
    }

    public function store(UserRequest $request)
    {
        $user = User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        $user->syncRoles([$request->role]); // assign role via dropdown

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user, 'roles' => Role::orderBy('name')->get()]);
    }

    public function update(UserRequest $request, User $user)
    {
        // Jangan biarkan pengelola menurunkan role-nya sendiri (mencegah terkunci)
        if ($user->id === auth()->id() && $request->role !== $user->role_name) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.')->withInput();
        }

        $user->nama = $request->nama;
        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
