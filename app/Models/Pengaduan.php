<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;
    protected $table = "pengaduan";
    protected $primaryKey = "id_pengaduan";
    public $timestamps = false; // Menonaktifkan timestamps (created_at, updated_at)
    protected $fillable = [
        'id_pelapor',
        'id_kategori',
        'tgl_pengaduan',
        'status',
    ];
    public function pelapor()
    {
        return $this->belongsTo(Pelapor::class, 'id_pelapor', 'id_pelapor');
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
    public function detail()
    {
        return $this->hasOne(DetailPengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }
    
}