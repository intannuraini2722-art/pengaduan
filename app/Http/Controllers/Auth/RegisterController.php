<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function prosesRegister(Request $request){
        $pesan = [
            'name.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin Anda.',
            'alamat.required' => 'Alamat tidak boleh kosong.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah digunakan, silakan pilih yang lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Pilih role akun Anda.',
            'role.in' => 'Role tidak valid.'
        ];
        $request->validate([
            'name' => 'required|string|max:255',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'username' => 'required|string|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,pengguna'
        ], $pesan);

        $user = User::create([
            'name' => $request->name,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if($user) {
            return redirect()->route('login')->with('sukses', 'Akun berhasil dibuat! Silakan masuk.');
        }

        return back()->with('error', 'Gagal menyimpan data.');
    }

}
