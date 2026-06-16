<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        $all = Kategori::all();
        return view('admin2.kategori.tampil_kategori', compact('all'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:100',
            'deskripsi' => 'required|string|min:3',
        ]);

        $save ['nama_kategori'] = $request->nama_kategori;
        $save ['deskripsi'] = $request->deskripsi;

        Kategori::create($save);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id_kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|min:3|max:100',
            'deskripsi' => 'required|string|min:3',
        ]);

        $save ['nama_kategori'] = $request->nama_kategori;
        $save ['deskripsi'] = $request->deskripsi;

        Kategori::where('id_kategori', $id_kategori)->update($save);

        return redirect()->back()->with('success', 'Data Kategori berhasil diupdate');
    }

    public function destroy($id_kategori)
    {
        $delete = Kategori::where('id_kategori', $id_kategori)->delete();

        return redirect()->back()->with('success', 'Data Kategori berhasil dihapus');
    }
}
