<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPetugas extends Model
{
    protected $table = 'detail_petugas';
    protected $primaryKey = 'iddetail_petugas';
    public $timestamps = false;

    protected $fillable = [
        'id_petugas',
        'id_kategori',
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}
