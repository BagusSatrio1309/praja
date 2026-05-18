<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $pegawai = Pegawai::where('user_id', $user->id)->first();

        // Cek apakah user memiliki hak akses admin (1)
        if (!$pegawai || $pegawai->hak_akses != '1') {
            Auth::logout();
            return redirect()->route('login')->with('failed', 'Anda tidak memiliki akses ke halaman admin!');
        }

        return $next($request);
    }
}