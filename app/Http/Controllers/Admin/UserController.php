<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Petugas;
use App\Models\pelapor;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function pelapor()
    {
        $all = DB::table('pelapor')
        ->join('lokasi', 'pelapor.id_lokasi', '=', 'lokasi.id_lokasi')
        ->select(
            'pelapor.*',
            'lokasi.nama_lokasi'
        )
        ->get();
        $lokasi = DB::table('lokasi')->get();
        return view('admin2.user.tampil_pelapor', compact('all', 'lokasi'));
    }

    public function storePelapor(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi',
            'no_hp' => 'required|string|max:15',
            'username' => 'required|string|min:3|max:50|unique:pelapor,username',
            'password' => 'required|string|min:6',
        ]);

        $save['nama'] = $request->nama;
        $save['id_lokasi'] = $request->id_lokasi;
        $save['no_hp'] = $request->no_hp;
        $save['username'] = $request->username;
        $save['password'] = Hash::make($request->password);

        Pelapor::create($save);

        return redirect()->back()->with('success', 'Data Pelapor berhasil ditambahkan');
    }

    public function updatePelapor(Request $request, $id_pelapor)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi',
            'no_hp' => 'required|string|max:15',
            'username' => 'required|string|min:3|max:50|unique:pelapor,username,' . $id_pelapor . ',id_pelapor',
            'password' => 'nullable|string|min:6',
        ]);

        $save['nama'] = $request->nama;
        $save['id_lokasi'] = $request->id_lokasi;
        $save['no_hp'] = $request->no_hp;
        $save['username'] = $request->username;

        if ($request->filled('password')) {
            $save['password'] = Hash::make($request->password);
        }

        Pelapor::where('id_pelapor', $id_pelapor)->update($save);

        return redirect()->back()->with('success', 'Data Pelapor berhasil diupdate');

    }

    public function destroyPelapor($id_pelapor)
    {
        $delete = Pelapor::where('id_pelapor', $id_pelapor)->delete();
        return redirect()->back()->with('success', 'Data Pelapor berhasil dihapus');
    }

    public function petugas()
    {
        $all = DB::table('petugas')->get();
        return view('admin2.user.tampil_petugas', compact('all'));
    }

    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'no_hp' => 'required|string|max:15',
            'username' => 'required|string|min:3|max:50|unique:petugas,username',
            'password' => 'required|string|min:6',
        ]);

        $save['nama'] = $request->nama;
        $save['no_hp'] = $request->no_hp;
        $save['username'] = $request->username;
        $save['password'] = Hash::make($request->password);

        Petugas::create($save);

        return redirect()->back()->with('success', 'Data Petugas berhasil ditambahkan');

    }

    public function updatePetugas(Request $request, $id_petugas)
    {
        $validated = $request->validate([
            'nama' => 'required|string|min:2|max:100',
            'no_hp' => 'required|string|max:15',
            'username' => 'required|string|min:3|max:50|unique:petugas,username,' . $id_petugas . ',id_petugas',
            'password' => 'nullable|string|min:6',
        ]);

        $save['nama'] = $request->nama;
        $save['no_hp'] = $request->no_hp;
        $save['username'] = $request->username;

        if ($request->filled('password')) {
            $save['password'] = Hash::make($request->password);
        }

        Petugas::where('id_petugas', $id_petugas)->update($save);

        return redirect()->back()->with('success', 'Data Petugas berhasil diupdate');
    }

    public function destroyPetugas($id_petugas)    
    {
        $delete = Petugas::where('id_petugas', $id_petugas)->delete();
        return redirect()->back()->with('success', 'Data Petugas berhasil dihapus');
    }
}
