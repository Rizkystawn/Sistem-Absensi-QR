<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginAdmin(Request $request)
    {
        // Dummy login (contoh saja)
        if ($request->username === 'admin' && $request->password === '123') {
            return redirect()->route('admin.dashboard');
        }
        return back()->with('error', 'Login admin gagal');
    }

    public function loginKaryawan(Request $request)
    {
        if ($request->username === 'karyawan' && $request->password === '123') {
            return redirect()->route('karyawan.dashboard');
        }
        return back()->with('error', 'Login karyawan gagal');
    }
}

