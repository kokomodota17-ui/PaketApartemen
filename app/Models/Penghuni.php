<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    protected $table = 'penghuni';

    protected $fillable = ['nama', 'lantai', 'no_pintu', 'no_hp'];

    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class, 'id_penghuni');
    }

    /** Pencarian nama / lantai / no pintu */
    public function scopeSearch($query, ?string $q)
    {
        return $query->when($q, function ($qr) use ($q) {
            $qr->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('lantai', $q)
                  ->orWhere('no_pintu', $q)
                  ->orWhere('no_hp', 'like', "%{$q}%");
            });
        });
    }

    public function getUnitAttribute(): string
    {
        return "Lt. {$this->lantai} / No. {$this->no_pintu}";
    }
}
