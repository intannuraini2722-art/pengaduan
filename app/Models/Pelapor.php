<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelapor extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pelapor';

    protected $primaryKey = 'id_pelapor';
    public $timestamps = false;
    protected $fillable = [
        'id_lokasi',
        'nama',
        'no_hp',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function getRoleAttribute()
    {
        return 'pengguna';
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }
}