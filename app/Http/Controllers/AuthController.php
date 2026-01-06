<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // ກວດສອບຄວາມຖືກຕ້ອງຂອງຂໍ້ມູນທີ່ສົ່ງມາ
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // ກວດສອບການ Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ກວດສອບ Role ແລ້ວສົ່ງໄປໜ້າທີ່ຖືກຕ້ອງ
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            return redirect()->intended('/user/dashboard');
        }

        // ຖ້າຂໍ້ມູນບໍ່ຖືກຕ້ອງ ໃຫ້ສົ່ງກັບໄປໜ້າ Login ພ້ອມຂໍ້ຄວາມເຕືອນ
        return back()->withErrors([
            'username' => 'ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ.',
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}