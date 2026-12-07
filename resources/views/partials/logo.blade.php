{{-- Logo apartemen (SVG). Pemakaian: @include('partials.logo', ['size' => 40]) --}}
<svg width="{{ $size ?? 40 }}" height="{{ $size ?? 40 }}" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect width="48" height="48" rx="12" fill="url(#lg{{ $size ?? 40 }})"/>
    <path d="M13 38V12a2 2 0 012-2h12a2 2 0 012 2v26" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
    <path d="M29 20h4a2 2 0 012 2v16" stroke="#fff" stroke-width="2.2" stroke-linejoin="round"/>
    <path d="M10 38h28" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
    <rect x="17" y="15" width="3" height="3" rx=".6" fill="#fff"/><rect x="22" y="15" width="3" height="3" rx=".6" fill="#fff"/>
    <rect x="17" y="21" width="3" height="3" rx=".6" fill="#fff"/><rect x="22" y="21" width="3" height="3" rx=".6" fill="#fff"/>
    <rect x="17" y="27" width="3" height="3" rx=".6" fill="#fff"/>
    {{-- kotak paket --}}
    <rect x="23" y="29" width="8" height="9" rx="1" fill="#fbbf24"/><path d="M23 33h8" stroke="#92400e" stroke-width="1.2"/>
    <defs>
        <linearGradient id="lg{{ $size ?? 40 }}" x1="0" y1="0" x2="48" y2="48">
            <stop stop-color="#1e3a8a"/><stop offset="1" stop-color="#0d9488"/>
        </linearGradient>
    </defs>
</svg>
