<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saran;
use Illuminate\Support\Facades\DB;

class SaranController extends Controller
{
    public function index(){
        $all = Saran::join('pelapor', 'saran_menu.id_pelapor', '=', 'pelapor.id_pelapor')
        ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
        ->select(
            'saran_menu.*',
            'pelapor.nama as nama_pelapor',
            'lokasi.nama_lokasi'
        )
        ->get();

        return view('admin2.saran.tampil_saran', compact('all'));
    }
    
    
}
