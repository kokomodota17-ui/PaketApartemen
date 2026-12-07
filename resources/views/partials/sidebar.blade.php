@php
    $on   = fn (...$p) => request()->routeIs(...$p);
    $base = 'group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition';
    $act  = 'bg-white/15 text-white shadow-inner';
    $idle = 'text-blue-100/80 hover:bg-white/10 hover:text-white';
    $jenis = request()->route('jenis');
@endphp

{{-- Overlay (mobile) --}}
<div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"></div>

<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full transform flex-col bg-gradient-to-b from-primary-900 via-primary-800 to-primary-900 transition-transform duration-200 lg:translate-x-0">

    {{-- Brand --}}
    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
        @include('partials.logo', ['size' => 42])
        <div class="leading-tight">
            <div class="text-lg font-bold text-white font-['Poppins']">SiPaket</div>
            <div class="text-[10px] uppercase tracking-wide text-blue-200/80">Sistem Penerimaan Paket Apartemen</div>
        </div>
    </div>

    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="{{ $base }} {{ $on('dashboard') ? $act : $idle }}">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i> Dashboard
            </a>
        </div>

        @canany(['paket.view', 'paket.create'])
        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Operasional</p>
            <div class="space-y-1">
                @can('paket.view')
                <a href="{{ route('paket.index') }}" class="{{ $base }} {{ $on('paket.index', 'paket.show') ? $act : $idle }}">
                    <i class="fa-solid fa-boxes-stacked w-5 text-center"></i> Daftar Paket
                    @if ($jumlahBelum > 0)
                        <span class="ml-auto rounded-full bg-warning px-2 py-0.5 text-[10px] font-bold text-white">{{ $jumlahBelum }}</span>
                    @endif
                </a>
                @endcan
                @can('paket.create')
                <a href="{{ route('paket.create') }}" class="{{ $base }} {{ $on('paket.create') ? $act : $idle }}">
                    <i class="fa-solid fa-box-open w-5 text-center"></i> Input Paket Masuk
                </a>
                @endcan
            </div>
        </div>
        @endcanany

        @can('penghuni.view')
        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Data Master</p>
            <a href="{{ route('penghuni.index') }}" class="{{ $base }} {{ $on('penghuni.*') ? $act : $idle }}">
                <i class="fa-solid fa-users w-5 text-center"></i> Penghuni
            </a>
        </div>
        @endcan

        @can('laporan.view')
        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Laporan</p>
            <div class="space-y-1">
                <a href="{{ route('laporan.show', 'belum') }}" class="{{ $base }} {{ $on('laporan.*') && $jenis === 'belum' ? $act : $idle }}">
                    <i class="fa-solid fa-hourglass-half w-5 text-center"></i> Belum Diambil
                </a>
                <a href="{{ route('laporan.show', 'sudah') }}" class="{{ $base }} {{ $on('laporan.*') && $jenis === 'sudah' ? $act : $idle }}">
                    <i class="fa-solid fa-circle-check w-5 text-center"></i> Sudah Diambil
                </a>
                <a href="{{ route('laporan.show', 'rekap') }}" class="{{ $base }} {{ $on('laporan.*') && $jenis === 'rekap' ? $act : $idle }}">
                    <i class="fa-solid fa-building w-5 text-center"></i> Rekap per Lantai
                </a>
            </div>
        </div>
        @endcan

        @canany(['user.view', 'role.view', 'setting.manage'])
        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Administrasi</p>
            <div class="space-y-1">
                @can('user.view')
                <a href="{{ route('users.index') }}" class="{{ $base }} {{ $on('users.*') ? $act : $idle }}">
                    <i class="fa-solid fa-user-gear w-5 text-center"></i> Manajemen User
                </a>
                @endcan
                @can('role.view')
                <a href="{{ route('roles.index') }}" class="{{ $base }} {{ $on('roles.*') ? $act : $idle }}">
                    <i class="fa-solid fa-user-shield w-5 text-center"></i> Role &amp; Permission
                </a>
                @endcan
                @can('setting.manage')
                <a href="{{ route('pengaturan.edit') }}" class="{{ $base }} {{ $on('pengaturan.*') ? $act : $idle }}">
                    <i class="fa-solid fa-sliders w-5 text-center"></i> Pengaturan
                </a>
                @endcan
            </div>
        </div>
        @endcanany

        <div>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-300/60">Akun</p>
            <a href="{{ route('profile.edit') }}" class="{{ $base }} {{ $on('profile.*') ? $act : $idle }}">
                <i class="fa-solid fa-id-card w-5 text-center"></i> Profil Saya
            </a>
        </div>
    </nav>

    <div class="border-t border-white/10 p-4">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary text-sm font-bold text-white">{{ auth()->user()->inisial }}</div>
            <div class="min-w-0 leading-tight">
                <div class="truncate text-sm font-semibold text-white">{{ auth()->user()->nama }}</div>
                <div class="text-[11px] capitalize text-blue-200/80">{{ auth()->user()->role_name }}</div>
            </div>
        </div>
    </div>
</aside>
