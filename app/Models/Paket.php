<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paket extends Model
{
    protected $table = 'paket';

    public const EKSPEDISI = ['JNE', 'J&T', 'SiCepat', 'Pos Indonesia', 'AnterAja', 'Ninja', 'Lainnya'];

    protected $fillable = [
        'id_penghuni', 'ekspedisi', 'no_resi', 'lokasi_rak',
        'tgl_datang', 'tgl_ambil', 'status', 'nama_pengambil',
    ];

    protected $casts = [
        'tgl_datang' => 'datetime',
        'tgl_ambil'  => 'datetime',
    ];

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni');
    }

    public function scopeBelum($q)
    {
        return $q->where('status', 'belum');
    }

    public function scopeSudah($q)
    {
        return $q->where('status', 'sudah');
    }

    /** Lama paket tersimpan (hari) */
    public function getLamaHariAttribute(): int
    {
        $akhir = $this->tgl_ambil ?? now();
        return (int) $this->tgl_datang->copy()->startOfDay()->diffInDays($akhir->copy()->startOfDay());
    }
}
