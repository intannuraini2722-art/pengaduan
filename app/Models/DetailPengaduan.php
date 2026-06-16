<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengaduan extends Model
{
    use HasFactory;
    protected $table = "detail_pengaduan";
    protected $primaryKey = "id_detail";
    public $timestamps = false; // Menonaktifkan timestamps (created_at, updated_at)
    protected $fillable = [
        'id_pengaduan',
        'deskripsi',
        'foto',
        'status',
    ];
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class, 'id_pengaduan', 'id_pengaduan');
    }
}