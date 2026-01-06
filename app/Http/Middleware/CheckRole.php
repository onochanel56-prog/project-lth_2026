<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // ຖ້າບໍ່ທັນ Login ໃຫ້ໄປໜ້າ Login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // ຖ້າ Role ບໍ່ກົງກັບທີ່ກຳນົດ ໃຫ້ດີດອອກໄປໜ້າ Dashboard ຂອງໂຕເອງ
        if (Auth::user()->role !== $role) {
            return redirect('/dashboard')->with('error', 'ທ່ານບໍ່ມີສິດເຂົ້າເຖິງ');
        }

        return $next($request);
    }
}