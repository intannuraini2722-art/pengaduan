<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
     public function index()
     {
         $all = DB::table('pengaduan')
             ->join('pelapor', 'pengaduan.id_pelapor', '=', 'pelapor.id_pelapor')
             ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
             ->join('kategori', 'pengaduan.id_kategori', '=', 'kategori.id_kategori')
             ->select(
                 'pengaduan.*', 
                 'pelapor.nama', 
                 'lokasi.nama_lokasi', 
                 'kategori.nama_kategori'
             )
             ->where('pengaduan.status', '=', 'selesai_ditinjau')
             ->get();
         return view('admin2.pengaduan.tampil_riwayat', compact('all'));
     }

     public function detail($id_pengaduan)
     {
         $all = DB::table('detail_pengaduan')
             ->join('pengaduan', 'detail_pengaduan.id_pengaduan', '=', 'pengaduan.id_pengaduan')
             ->join('pelapor', 'pengaduan.id_pelapor', '=', 'pelapor.id_pelapor')
             ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
             ->join('kategori', 'pengaduan.id_kategori', '=', 'kategori.id_kategori')
             ->select(
                 'detail_pengaduan.*',
                 'pengaduan.id_pelapor',
                 'pengaduan.tgl_pengaduan',
                 'pengaduan.status',
                 'pelapor.nama as nama_pelapor',
                 'lokasi.nama_lokasi',
                 'kategori.nama_kategori'
             )
             ->where('pengaduan.id_pengaduan', $id_pengaduan)
             ->first();

         if (!$all) {
             abort(404);
         }

         $tanggapan = DB::table('tanggapan')
             ->leftJoin('petugas', 'tanggapan.id_petugas', '=', 'petugas.id_petugas')
             ->leftJoin('pelapor', 'tanggapan.id_pelapor', '=', 'pelapor.id_pelapor')
             ->select('tanggapan.*', 'petugas.nama as nama_petugas', 'pelapor.nama as nama_pelapor')
             ->where('tanggapan.id_detail', $all->id_detail)
             ->orderBy('tgl_tanggapan', 'asc')
             ->get();

         return view('admin2.pengaduan.detail_riwayat', compact('all', 'tanggapan'));
     }
}
