{{-- Empty state. @include('partials.empty', ['title' => '', 'text' => '', 'url' => null, 'label' => null]) --}}
<div class="flex flex-col items-center justify-center px-6 py-14 text-center">
    <svg width="150" height="120" viewBox="0 0 150 120" fill="none" aria-hidden="true">
        <ellipse cx="75" cy="108" rx="48" ry="7" fill="#e2e8f0"/>
        <path d="M30 48l45-22 45 22v38l-45 22-45-22V48z" fill="#dbe6fe"/>
        <path d="M30 48l45 22 45-22" stroke="#93b0f8" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M75 70v38" stroke="#93b0f8" stroke-width="2.5"/>
        <path d="M52 37l45 22v14" stroke="#fff" stroke-width="2.5" stroke-linejoin="round"/>
        <circle cx="116" cy="30" r="12" fill="#ccfbf1"/><path d="M110 30h12M116 24v12" stroke="#0d9488" stroke-width="2.5" stroke-linecap="round"/>
        <circle cx="30" cy="22" r="5" fill="#fef3c7"/>
    </svg>
    <h3 class="mt-3 text-base font-semibold text-slate-700">{{ $title ?? 'Belum ada data' }}</h3>
    <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $text ?? 'Data akan tampil di sini setelah ditambahkan.' }}</p>
    @if (! empty($url))
        <a href="{{ $url }}" class="btn-primary mt-4"><i class="fa-solid fa-plus"></i> {{ $label ?? 'Tambah Data' }}</a>
    @endif
</div>
