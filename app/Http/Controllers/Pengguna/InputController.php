<?php

namespace App\Http\Controllers\Pengguna;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Pengaduan;
use App\Models\DetailPengaduan;
use App\Models\Kategori;

class InputController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('pengguna.input_pengaduan', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'tgl_pengaduan' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pelapor = Auth::guard('pelapor')->user();

        $pengaduan = Pengaduan::create([
            'id_pelapor' => $pelapor->id_pelapor,
            'id_kategori' => $request->id_kategori,
            'tgl_pengaduan' => $request->tgl_pengaduan,
            'status' => 'menunggu_ditinjau',
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('upload/pengaduan'), $foto);
        }

        DetailPengaduan::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'status' => 'menunggu_ditinjau',
        ]);

        return redirect()->route('pengguna.history')->with('success', 'Pengaduan berhasil dikirim!');
    }

    public function history()
    {
        $pelaporId = Auth::guard('pelapor')->id();
        $pengaduan = Pengaduan::with(['kategori', 'detail'])
            ->where('id_pelapor', $pelaporId)
            ->orderBy('tgl_pengaduan', 'desc')
            ->get();

        return view('pengguna.riwayat_pengaduan', compact('pengaduan'));
    }

    public function detail($id)
    {
        $pengaduan = Pengaduan::with(['kategori', 'detail'])->findOrFail($id);

        if ($pengaduan->id_pelapor != Auth::guard('pelapor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $id_detail = $pengaduan->detail->id_detail ?? null;
        $tanggapan = [];
        if ($id_detail) {
            $tanggapan = DB::table('tanggapan')
                ->leftJoin('petugas', 'tanggapan.id_petugas', '=', 'petugas.id_petugas')
                ->leftJoin('pelapor', 'tanggapan.id_pelapor', '=', 'pelapor.id_pelapor')
                ->where('tanggapan.id_detail', $id_detail)
                ->orderBy('tanggapan.tgl_tanggapan', 'asc')
                ->select(
                    'tanggapan.*',
                    'petugas.nama as nama_petugas',
                    'pelapor.nama as nama_pelapor'
                )
                ->get();
        }

        return view('pengguna.detail', compact('pengaduan', 'tanggapan'));
    }

    public function storeTanggapan(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'tanggapan' => 'nullable|string',
        ]);

        $pengaduan = Pengaduan::with('detail')->findOrFail($id);

        if ($pengaduan->id_pelapor != Auth::guard('pelapor')->id()) {
            abort(403, 'Unauthorized action.');
        }

        $id_detail = $pengaduan->detail->id_detail ?? null;
        if (!$id_detail) {
            return back()->with('error', 'Detail pengaduan tidak ditemukan.');
        }

        $existing = \App\Models\Tanggapan::where('id_detail', $id_detail)
            ->where('id_pelapor', Auth::guard('pelapor')->id())
            ->where('rating', '>', 0)
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah memberikan apresiasi untuk pengaduan ini.');
        }

        $isi_tanggapan = $request->tanggapan ?: '(Memberikan Apresiasi)';

        \App\Models\Tanggapan::create([
            'id_detail' => $id_detail,
            'id_petugas' => null,
            'id_pelapor' => Auth::guard('pelapor')->id(),
            'pengirim' => 'pelapor',
            'isi_tanggapan' => $isi_tanggapan,
            'tgl_tanggapan' => now(),
            'link_foto' => null,
            'rating' => $request->rating,
        ]);

        return back()->with('success', 'Apresiasi berhasil dikirim!');
    }
}
