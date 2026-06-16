<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('petugas')->attempt($credentials)) {

            // regenerate session
            $request->session()->regenerate();

            // redirect dashboard petugas
            return redirect()->route('admin2.dashboard');
        }
        if (Auth::guard('pelapor')->attempt($credentials)) {

            // regenerate session
            $request->session()->regenerate();

            // redirect dashboard pelapor
            return redirect()->route('pengguna.dashboard');
        }

        return back()
            ->with('error', 'username atau password yang anda masukan salah')
        ->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
         Auth::guard('petugas')->logout();
        Auth::guard('pelapor')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('landing.home');
    }
}
