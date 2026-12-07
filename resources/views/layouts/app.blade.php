<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — SiPaket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data="{ sidebar: false }" class="min-h-screen">

    @include('partials.sidebar')

    <div class="lg:pl-64 flex flex-col min-h-screen">
        @include('partials.topbar')

        <main class="flex-1 p-4 sm:p-6">
            {{-- Breadcrumb + judul halaman --}}
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold text-slate-800 font-['Poppins']">{{ $title ?? 'Dashboard' }}</h1>
                    <nav class="mt-1 flex items-center gap-2 text-xs text-slate-500" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="hover:text-primary"><i class="fa-solid fa-house"></i> Beranda</a>
                        @foreach (($crumbs ?? []) as $label => $url)
                            <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                            @if ($url)
                                <a href="{{ $url }}" class="hover:text-primary">{{ $label }}</a>
                            @else
                                <span class="font-medium text-slate-700">{{ $label }}</span>
                            @endif
                        @endforeach
                    </nav>
                </div>
                <div class="flex flex-wrap items-center gap-2">@yield('actions')</div>
            </div>

            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @include('partials.alert')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    @stack('scripts')
</body>
</html>
