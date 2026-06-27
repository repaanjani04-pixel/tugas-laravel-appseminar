<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    protected $fillable = [
        'kategori_id', 'judul', 'pembicara',
        'tanggal', 'lokasi', 'kuota', 'poster'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriSeminar::class, 'kategori_id');
    }

    public function pesertas()
    {
        return $this->belongsToMany(Peserta::class, 'pendaftarans')
                    ->withPivot('tanggal_daftar')
                    ->withTimestamps();
    }
}
