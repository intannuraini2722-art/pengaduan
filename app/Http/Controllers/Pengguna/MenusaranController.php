<?php

namespace App\Http\Controllers\Pengguna;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Saran;

class MenusaranController extends Controller
{
     public function index()
    {
        return view('pengguna.input_saran');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_saran' => 'required|date',
            'isi_saran' => 'required',
        ]);

        $pelapor = Auth::guard('pelapor')->user();

        Saran::create([
            'id_pelapor' => $pelapor->id_pelapor,
            'tgl_saran' => $request->tgl_saran,
            'isi_saran' => $request->isi_saran,
        ]);

        return redirect()->route('pengguna.riwayat')->with('success', 'Saran menu berhasil dikirim');
    }

    public function riwayat()
    {
        $saran = Saran::where('id_pelapor', Auth::guard('pelapor')->id())->get();
        return view('pengguna.riwayat_saran', compact('saran'));
    }
}
