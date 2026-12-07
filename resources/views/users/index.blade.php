@extends('layouts.app', ['title' => 'Manajemen User', 'crumbs' => ['Administrasi' => null, 'User' => null]])

@section('actions')
    @can('user.create')<a href="{{ route('users.create') }}" class="btn-primary"><i class="fa-solid fa-user-plus"></i> Tambah User</a>@endcan
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa-solid fa-user-gear text-primary"></i> Daftar User <span class="badge-gray">{{ $users->total() }} akun</span></div>
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ request('q') }}" class="input w-52" placeholder="Cari nama / username">
            <select name="role" class="input w-40" onchange="this.form.submit()">
                <option value="">Semua role</option>
                @foreach ($roles as $r)<option value="{{ $r->name }}" @selected(request('role') === $r->name)>{{ ucfirst($r->name) }}</option>@endforeach
            </select>
            <button class="btn-light"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead><tr><th class="w-14">No</th><th>Nama</th><th>Username</th><th>Role</th><th>Dibuat</th><th class="text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($users as $i => $u)
                @php $badge = ['pengelola' => 'badge-info', 'admin' => 'badge-teal', 'satpam' => 'badge-warning'][$u->role_name] ?? 'badge-gray'; @endphp
                <tr>
                    <td class="text-slate-400">{{ $users->firstItem() + $i }}</td>
                    <td><div class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">{{ $u->inisial }}</span>
                        <div><div class="font-medium text-slate-800">{{ $u->nama }}</div>@if ($u->id === auth()->id())<span class="text-[11px] text-secondary">(Anda)</span>@endif</div></div></td>
                    <td class="font-mono text-xs">{{ $u->username }}</td>
                    <td><span class="{{ $badge }} capitalize"><i class="fa-solid fa-user-shield"></i> {{ $u->role_name }}</span></td>
                    <td class="text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M Y') }}</td>
                    <td>
                        <div class="flex justify-end gap-1.5">
                            @can('user.edit')<a href="{{ route('users.edit', $u) }}" class="btn-light btn-sm" title="Edit"><i class="fa-solid fa-pen text-primary"></i></a>@endcan
                            @can('user.delete')
                                @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="Akun {{ $u->username }} akan dihapus permanen.">
                                    @csrf @method('DELETE')<button class="btn-light btn-sm" title="Hapus"><i class="fa-solid fa-trash text-red-600"></i></button>
                                </form>
                                @endif
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.empty', ['title' => 'User tidak ditemukan'])</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())<div class="border-t border-slate-100 px-5 py-3">{{ $users->links() }}</div>@endif
</div>
@endsection
