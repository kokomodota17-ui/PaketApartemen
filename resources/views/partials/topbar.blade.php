<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
    <button @click="sidebar = true" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
        <i class="fa-solid fa-bars text-lg"></i>
    </button>

    <div class="hidden items-center gap-2 sm:flex">
        @include('partials.logo', ['size' => 30])
        <span class="font-['Poppins'] text-sm font-semibold text-primary">{{ $namaApartemen }}</span>
    </div>

    {{-- Pencarian global (no resi / nama penghuni) --}}
    @can('paket.view')
    <form action="{{ route('paket.index') }}" method="GET" class="relative mx-auto hidden w-full max-w-md md:block">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. resi atau nama penghuni..."
               class="input !rounded-full bg-slate-50 pl-9">
    </form>
    @endcan

    <div class="ml-auto flex items-center gap-2">
        {{-- Notifikasi paket belum diambil --}}
        @can('paket.view')
        <a href="{{ route('paket.index', ['status' => 'belum']) }}" class="relative rounded-full p-2.5 text-slate-500 hover:bg-slate-100" title="Paket belum diambil">
            <i class="fa-solid fa-bell text-lg"></i>
            @if ($jumlahBelum > 0)
                <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-warning px-1 text-[10px] font-bold text-white ring-2 ring-white">{{ $jumlahBelum }}</span>
            @endif
        </a>
        @endcan

        {{-- Menu profil --}}
        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
            <button @click="open = !open" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-3 hover:bg-slate-100">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">{{ auth()->user()->inisial }}</span>
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block text-sm font-semibold text-slate-700">{{ auth()->user()->nama }}</span>
                    <span class="block text-[11px] capitalize text-slate-500">{{ auth()->user()->role_name }}</span>
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
            </button>
            <div x-show="open" x-cloak x-transition class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-user w-4 text-slate-400"></i> Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}"
                      data-confirm="Anda akan keluar dari aplikasi." data-confirm-title="Konfirmasi Logout"
                      data-confirm-btn="Ya, keluar" data-confirm-color="#1e3a8a" data-confirm-icon="question">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">
                        <i class="fa-solid fa-right-from-bracket w-4"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
