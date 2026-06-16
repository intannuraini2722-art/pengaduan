<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaduan;
use App\Models\Kategori;
use App\Models\DetailPengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        $all = Pengaduan::join('pelapor', 'pengaduan.id_pelapor', '=', 'pelapor.id_pelapor')
            ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
            ->join('kategori', 'pengaduan.id_kategori', '=', 'kategori.id_kategori')
            ->select(
                'pengaduan.*', 
                'pelapor.nama', 
                'lokasi.nama_lokasi', 
                'kategori.nama_kategori'
            )
            ->where('pengaduan.status', '!=', 'selesai_ditinjau')
            ->get();
        return view('admin2.pengaduan.tampil_pengaduan', compact('all'));
    }

    public function detail($id_pengaduan)
    {
        $all = DetailPengaduan::join('pengaduan', 'detail_pengaduan.id_pengaduan', '=', 'pengaduan.id_pengaduan')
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

        $id_detail = $all->id_detail;

        $tanggapan = DB::table('tanggapan')
            ->leftJoin('petugas', 'tanggapan.id_petugas', '=', 'petugas.id_petugas')
            ->leftJoin('pelapor', 'tanggapan.id_pelapor', '=', 'pelapor.id_pelapor')
            ->select('tanggapan.*', 'petugas.nama as nama_petugas', 'pelapor.nama as nama_pelapor')
            ->where('tanggapan.id_detail', $id_detail)
            ->orderBy('tgl_tanggapan', 'asc')
            ->get();
                
        return view('admin2.pengaduan.detail_pengaduan', compact('all', 'tanggapan', 'id_detail'));
    }

    public function storeTanggapan(Request $request, $id_detail)
    {
        $request->validate([
            'isi_tanggapan' => 'required',
            'tgl_tanggapan' => 'required',
            'status'        => 'required',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $detail = DB::table('detail_pengaduan')
            ->join('pengaduan','detail_pengaduan.id_pengaduan','=', 'pengaduan.id_pengaduan')
            ->select(
                'detail_pengaduan.id_detail',
                'pengaduan.id_pengaduan',
                'pengaduan.id_pelapor'
            )
            ->where('detail_pengaduan.id_detail', $id_detail)
            ->first();

        $foto = '';
        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('upload/tanggapan'), $fotoName);
            $foto = 'upload/tanggapan/' . $fotoName;
        }

        DB::table('tanggapan')->insert([
            'id_detail'      => $detail->id_detail,
            'id_petugas'     => Auth::user()->id_petugas,
            'id_pelapor'     => $detail->id_pelapor,
            'pengirim'       => 'petugas',
            'isi_tanggapan'  => $request->isi_tanggapan,
            'tgl_tanggapan'  => $request->tgl_tanggapan,
            'link_foto'      => $foto,
        ]);

        DB::table('pengaduan')
            ->where('id_pengaduan', $detail->id_pengaduan)
            ->update([
                'status' => $request->status
            ]);

        DB::table('detail_pengaduan')
            ->where('id_detail', $detail->id_detail)
            ->update([
                'status' => $request->status
            ]);

        return back()->with(
            'success',
            'Tanggapan berhasil dikirim'
        );
    }
}
