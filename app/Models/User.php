<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles; // role & permission via spatie/laravel-permission

    protected $fillable = ['username', 'password', 'nama'];

    protected $hidden = ['password', 'remember_token'];

    /** Nama role utama (satu user = satu role) */
    public function getRoleNameAttribute(): string
    {
        return $this->getRoleNames()->first() ?? '-';
    }

    public function getInisialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->nama, 0, 1));
    }
}
