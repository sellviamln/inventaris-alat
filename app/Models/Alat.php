<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
     protected $table = 'alat';
     

    protected $fillable = [
        'kategori_id',
        'nama_alat',
        'kondisi',
        'status',
        'stock',
    ];

    public function peminjaman()
{
    return $this->hasMany(\App\Models\Peminjaman::class, 'alat_id');
}

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_alat');
    }

    
}
