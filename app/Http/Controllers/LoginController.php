<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcont;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $accounts = [
            'delima.admin' => [
                'password' => 'delima23',
                'subcont' => 'Delima',
            ],
            'mawar.admin' => [
                'password' => 'mawar23',
                'subcont' => 'Mawar',
            ],
        ];

        $username = $request->username;
        $password = $request->password;

        if (!isset($accounts[$username]) || $accounts[$username]['password'] !== $password) {
            return back()->with('error', 'Username atau password salah.');
        }

        $subcont = Subcont::where('nama_subcont', $accounts[$username]['subcont'])->first();

        if (!$subcont) {
            return back()->with('error', 'Data subcont tidak ditemukan.');
        }

        session([
            'login_status' => true,
            'username' => $username,
            'subcont_id' => $subcont->id,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }
}