<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Support\Facades\DB;

class LokasiController extends Controller
{
    public function index(){
        $all = Lokasi::all();
        return view('admin2.lokasi.tampil_lokasi', compact('all'));
    }

    public function store(Request $request){
        $validasi = $request->validate([
            'nama_lokasi' => 'required|string|min:3|max:100',
            'alamat' => 'required|string|min:3|max:255',
        ]);

        $save ['nama_lokasi'] = $request->nama_lokasi;
        $save ['alamat'] = $request->alamat;

        Lokasi::create($save);

        return redirect()->back()->with('success', 'Data Lokasi berhasil ditambahkan');
    }

    public function update(Request $request, $id_lokasi)
    {
        $validasi = $request->validate([
            'nama_lokasi' => 'required|string|min:3|max:100',
            'alamat' => 'required|string|min:3|max:255',
        ]);

        $save ['nama_lokasi'] = $request->nama_lokasi;
        $save ['alamat'] = $request->alamat;

        Lokasi::where('id_lokasi', $id_lokasi)->update($save);

        return redirect()->back()->with('success', 'Data Lokasi berhasil diupdate');
    }

    public function destroy($id_lokasi)
    {
        $delete = Lokasi::where('id_lokasi', $id_lokasi)->delete();
        return redirect()->back()->with('success', 'Data Lokasi berhasil dihapus');
    }
}
