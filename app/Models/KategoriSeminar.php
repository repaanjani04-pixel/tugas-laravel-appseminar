<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriSeminar extends Model
{
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function seminars()
    {
        return $this->hasMany(Seminar::class, 'kategori_id');
    }
}