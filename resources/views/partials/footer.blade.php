<footer class="border-t border-slate-200 bg-white px-6 py-4 text-xs text-slate-500">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <span>&copy; {{ date('Y') }} <strong class="text-primary">SiPaket</strong> — Sistem Penerimaan Paket Apartemen</span>
        <span>{{ $namaApartemen }} &middot; Laravel {{ app()->version() }}</span>
    </div>
</footer>
