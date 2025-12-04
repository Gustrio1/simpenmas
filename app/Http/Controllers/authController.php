<?php

namespace App\Http\Controllers;

use App\Models\dosenModel;
use App\Models\DosenModel as ModelsDosenModel;
use App\Models\usersModel;
use App\Models\UsersModel as ModelsUsersModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected $dosen;
    protected $user;

    public function __construct(dosenModel $dosen, usersModel $user)
    {
        $this->dosen = $dosen;
        $this->user = $user;
    }

    public function show()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'nidn' => 'required',
            'password' => 'required'
        ]);

        // Cari dosen berdasarkan NIDN
        $dosen = ModelsDosenModel::where('nidn', $request->nidn)->first();

        if (!$dosen) {
            return back()->withErrors(['nidn' => 'NIDN tidak ditemukan']);
        }

        // Cari user berdasarkan dosen_id
        $user = ModelsUsersModel::where('user_id', $dosen->id)->first();

        if (!$user) {
            return back()->withErrors(['password' => 'Akun user belum dibuat']);
        }

        // Cek password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah']);
        }

        // Login Laravel
        Auth::login($user);

        return redirect()->route('dashboard-admin')->with('success', 'Login berhasil');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logout berhasil');
    }
}
