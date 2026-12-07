{{-- Modal konfirmasi "Ambil Paket" (Alpine.js). Variabel x-data: ambil, action, resi, penghuni, nama --}}
<div x-show="ambil" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="ambil = false">
    <div x-show="ambil" x-transition.opacity class="absolute inset-0 bg-slate-900/60" @click="ambil = false"></div>
    <div x-show="ambil" x-transition class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <form method="POST" :action="action" data-loading>
            @csrf @method('PATCH')
            <div class="flex items-center gap-3 bg-gradient-to-r from-success-700 to-secondary-600 px-6 py-4 text-white">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20"><i class="fa-solid fa-hand-holding-hand"></i></span>
                <div><h3 class="font-semibold">Konfirmasi Pengambilan Paket</h3><p class="text-xs text-white/80">Pastikan identitas pengambil sudah diperiksa</p></div>
            </div>
            <div class="space-y-4 p-6">
                <div class="rounded-lg bg-slate-50 p-3 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">No. Resi</span><strong class="font-mono" x-text="resi"></strong></div>
                    <div class="mt-1 flex justify-between"><span class="text-slate-500">Penghuni</span><strong x-text="penghuni"></strong></div>
                </div>
                <div>
                    <label class="label">Nama Pengambil <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pengambil" x-model="nama" class="input" required maxlength="100" placeholder="Nama orang yang mengambil">
                    <p class="mt-1 text-xs text-slate-400">Default nama penghuni. Ubah jika diwakilkan.</p>
                </div>
            </div>
            <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4">
                <button type="button" class="btn-light" @click="ambil = false">Batal</button>
                <button type="submit" class="btn-success"><i class="fa-solid fa-check"></i> Konfirmasi</button>
            </div>
        </form>
    </div>
</div>
