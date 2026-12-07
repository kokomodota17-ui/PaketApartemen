@extends('layouts.auth', ['title' => 'Masuk'])

@section('content')
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- Kiri: branding --}}
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-primary-900 via-primary-700 to-secondary-600 p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <svg class="absolute inset-0 h-full w-full opacity-10" aria-hidden="true"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#fff" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(#grid)"/></svg>
        <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -left-16 top-1/3 h-64 w-64 rounded-full bg-secondary-400/20 blur-2xl"></div>

        <div class="relative flex items-center gap-3">
            @include('partials.logo', ['size' => 52])
            <div class="leading-tight">
                <div class="text-2xl font-bold font-['Poppins']">SiPaket</div>
                <div class="text-xs text-blue-100">Sistem Penerimaan Paket Apartemen</div>
            </div>
        </div>

        <div class="relative">
            <h1 class="text-4xl font-bold leading-tight font-['Poppins']">Kelola paket penghuni<br>lebih rapi</h1>
            <ul class="mt-8 space-y-3 text-sm">
                <li class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15"><i class="fa-solid fa-box-open"></i></span> Catat Paket Masuk</li>
                <li class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15"><i class="fa-solid fa-chart-line"></i></span> Peringatan paket menumpuk</li>
            </ul>
        </div>

        <p class="relative text-xs text-blue-200">&copy; {{ date('Y') }} SiPaket &middot; {{ $namaApartemen }}</p>
    </div>

    {{-- Kanan: form login --}}
    <div class="flex items-center justify-center bg-slate-50 p-6 sm:p-12">
        <div class="w-full max-w-md">
            <div class="mb-6 flex items-center gap-3 lg:hidden">
                @include('partials.logo', ['size' => 44])
                <div class="text-xl font-bold text-primary font-['Poppins']">SiPaket</div>
            </div>

            <div class="card p-8" x-data="{ show: false, u: '{{ old('username') }}', p: '' }">
                <h2 class="text-2xl font-bold text-slate-800 font-['Poppins']">Selamat Datang</h2>
                <p class="mt-1 text-sm text-slate-500">Masuk menggunakan akun yang diberikan pengelola.</p>

                @if ($errors->any())
                    <div class="mt-5 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                        <div>@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" data-loading class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="label" for="username">Username</label>
                        <div class="relative">
                            <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input id="username" name="username" x-model="u" class="input pl-10 @error('username') input-error @enderror" placeholder="Masukkan username" autofocus required>
                        </div>
                    </div>
                    <div>
                        <label class="label" for="password">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input id="password" name="password" x-model="p" :type="show ? 'text' : 'password'" class="input pl-10 pr-10" placeholder="Masukkan password" required>
                            <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" tabindex="-1">
                                <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-primary focus:ring-primary"> Ingat saya
                    </label>
                    <button type="submit" class="btn-primary w-full py-2.5"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
