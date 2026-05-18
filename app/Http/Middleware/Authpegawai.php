<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthPegawai
{
    /**
     * Cek apakah sudah login via guard 'pegawai'.
     * Digunakan sebagai pengganti middleware 'auth' bawaan Laravel
     * karena guard default diubah ke 'pegawai'.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('pegawai')->check()) {
            return redirect()->route('login')
                ->with('failed', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}