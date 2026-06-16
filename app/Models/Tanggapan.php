<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;
    protected $table = "tanggapan";
    protected $primaryKey = "id_tanggapan";
    public $timestamps = false; // Menonaktifkan timestamps (created_at, updated_at)
    protected $fillable = [
        'id_detail',
        'id_petugas',
        'id_pelapor',
        'pengirim',
        'isi_tanggapan',
        'tgl_tanggapan',
        'link_foto',
        'rating',
    ];

    public function pelapor()
    {
        return $this->belongsTo(Pelapor::class, 'id_pelapor', 'id_pelapor');
    }
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }
    public function detail()
    {
        return $this->belongsTo(DetailPengaduan::class, 'id_detail', 'id_detail');
    }
}