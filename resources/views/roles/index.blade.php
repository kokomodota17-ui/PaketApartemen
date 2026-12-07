@extends('layouts.app', ['title' => 'Role & Permission', 'crumbs' => ['Administrasi' => null, 'Role & Permission' => null]])

@section('actions')
    @can('role.manage')<a href="{{ route('roles.create') }}" class="btn-primary"><i class="fa-solid fa-plus"></i> Tambah Role</a>@endcan
@endsection

@section('content')
<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($roles as $r)
        @php $sys = in_array($r->name, $protected); @endphp
        <div class="card flex flex-col">
            <div class="card-header">
                <div class="card-title capitalize"><i class="fa-solid fa-user-shield text-primary"></i> {{ $r->name }}</div>
                @if ($sys)<span class="badge-gray"><i class="fa-solid fa-lock"></i> Bawaan</span>@else<span class="badge-teal">Kustom</span>@endif
            </div>
            <div class="card-body flex-1">
                <div class="mb-3 flex gap-4 text-sm">
                    <span><strong class="text-slate-800">{{ $r->users_count }}</strong> <span class="text-slate-500">user</span></span>
                    <span><strong class="text-slate-800">{{ $r->permissions_count }}</strong> <span class="text-slate-500">permission</span></span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($r->permissions->sortBy('name') as $p)<span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-600">{{ $p->name }}</span>
                    @empty<span class="text-sm text-slate-400">Belum ada permission.</span>@endforelse
                </div>
            </div>
            @can('role.manage')
            <div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-3">
                <a href="{{ route('roles.edit', $r) }}" class="btn-light btn-sm"><i class="fa-solid fa-key text-primary"></i> Atur Hak Akses</a>
                @unless ($sys)
                    <form method="POST" action="{{ route('roles.destroy', $r) }}" data-confirm="Role {{ $r->name }} akan dihapus.">
                        @csrf @method('DELETE')<button class="btn-light btn-sm"><i class="fa-solid fa-trash text-red-600"></i></button>
                    </form>
                @endunless
            </div>
            @endcan
        </div>
    @endforeach
</div>
@endsection
