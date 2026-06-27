<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $fillable = ['nama', 'email', 'no_hp'];

    public function seminars()
    {
        return $this->belongsToMany(Seminar::class, 'pendaftarans')
                    ->withPivot('tanggal_daftar')
                    ->withTimestamps();
    }
}
