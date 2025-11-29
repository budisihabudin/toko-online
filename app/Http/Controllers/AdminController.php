<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Model_user;

class AdminController extends Controller
{
    // List semua akun
    public function index(Request $request)
    {
        $query = Model_user::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%$search%")
                  ->orWhere('role', 'like', "%$search%");
            });
        }

        // Pagination: 10 data per halaman
        $akuns = $query->orderBy('id', 'desc')->paginate(10);

        // Pertahankan query pencarian saat pindah halaman
        $akuns->appends($request->all());

        return view('backend.akun.list_akun', compact('akuns'));
    }


    // Form tambah akun
    public function createakun()
    {
        return view('backend.akun.create_akun');
    }

     // Simpan akun 
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'nullable|email',
            'password' => 'required|string|min:6',
            'role'     => 'required|string|max:255',
        ]);

        Model_user::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.index')
                         ->with('success', 'Akun berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $akun = Model_user::findOrFail($id);
        return view('backend.akun.edit_akun', compact('akun'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email'    => 'nullable|email',
            'role'     => 'required|string|max:255',
        ]);

        $akun = Model_user::findOrFail($id);

        // jika input password tidak kosong → update password
        if ($request->password) {
            $akun->password = Hash::make($request->password);
        }

        $akun->username = $request->username;
        $akun->email = $request->email;
        $akun->role = $request->role;
        $akun->save();

        return redirect()->route('admin.index')->with('success', 'Akun berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Model_user::destroy($id);
        return redirect()->route('admin.index')->with('success', 'Akun berhasil dihapus!');
    }
    
}
