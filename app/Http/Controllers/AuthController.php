<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Model_user;

class AuthController extends Controller
{
    // Form login
    public function index()
    {
        return view('frontend.auth.form_login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;
            // debug cek 
            // dd($role);die();
            // dd([
            //     'username' => Auth::user()->username,
            //     'role'     => Auth::user()->role,
            //     'password_hash' => Auth::user()->password,
            // ]);die();

            if ($role === 'pelanggan') {
                return redirect()->route('pelanggan.dashboard')->with('success', 'Selamat datang Pelanggan!');
            } elseif ($role === 'cs1') {
                return redirect()->route('pembelian.index')->with('success', 'Selamat datang CS Layer 1!');
            } elseif ($role === 'cs2') {
                return redirect()->route('pengiriman.index')->with('success', 'Selamat datang CS Layer 2!');
            } elseif ($role === 'admin') {
                return redirect()->route('admin.index')->with('success', 'Selamat datang admin!');
            } else {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali!');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput();
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }

    // Form registrasi
    public function register()
    {
        return view('frontend.auth.form_register');
    }

    // Proses registrasi
    public function registerPost(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Buat user baru
        Model_user::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan', // default role
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
