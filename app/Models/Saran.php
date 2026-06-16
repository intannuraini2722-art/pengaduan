<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saran extends Model
{
    use HasFactory;
    protected $table = "saran_menu";
    protected $primaryKey = "id_saran";
    public $timestamps = false; // Menonaktifkan timestamps (created_at, updated_at)
    protected $fillable = [
        'id_saran',
        'id_pelapor',
        'isi_saran',
        'tgl_saran',
    ];
}