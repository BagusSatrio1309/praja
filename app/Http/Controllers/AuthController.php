<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    // Fungsi Login dengan pengecekan hak akses
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required|max:50',
        ]);

        if(Auth::attempt($request->only('email','password'), $request->remember)) {
            $user = Auth::user();
            
            // Cari data pegawai berdasarkan user_id
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            
            if($pegawai) {
                // Cek hak akses dari tabel pegawais
                if($pegawai->hak_akses == '1') {
                    // Admin - redirect ke dashboard admin
                    return redirect()->route('admin.dashboard_admin');
                } else {
                    // Pegawai - redirect ke dashboard pegawai
                    return redirect()->route('pegawai.presensi.index');
                }
            } else {
                // Jika tidak ada data pegawai, logout dan beri pesan error
                Auth::logout();
                return back()->with('failed', 'Data pegawai tidak ditemukan');
            }
        }

        return back()->with('failed','Email atau password salah');
    }

    // Fungsi Register
    public function register(Request $request)
    {
        $request->validate([
            'no_id_card' => 'required|string|max:255|unique:pegawais,no_id_card',
            'nama_pegawai' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan_id' => 'required|exists:jabatans,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            DB::beginTransaction();

            // Simpan foto jika ada
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '_' . $photo->getClientOriginalName();
                $photoPath = $photo->storeAs('photos', $photoName, 'public');
                $photoPath = $photoName; // Simpan nama file saja
            }

            // Buat user baru
            $user = User::create([
                'name' => $request->nama_pegawai,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Buat pegawai baru dengan hak_akses default = '2' (pegawai)
            Pegawai::create([
                'no_id_card' => $request->no_id_card,
                'nama_pegawai' => $request->nama_pegawai,
                'jenis_kelamin' => $request->jenis_kelamin,
                'jabatan_id' => $request->jabatan_id,
                'hak_akses' => '2', // Default pegawai
                'photo' => $photoPath,
                'user_id' => $user->id
            ]);

            DB::commit();

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('failed', 'Registrasi gagal: ' . $e->getMessage())->withInput();
        }
    }
    
    public function forgot()
    {
        return redirect()->back()->with('info', 'Silakan hubungi admin untuk reset password.');
    }

    // Fungsi Forgot Password - Kirim reset link
    // public function forgotPassword(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email'
    //     ]);

    //     $token = Str::random(60);

    //     // Simpan token reset password ke database
    //     DB::table('password_resets')->updateOrInsert(
    //         ['email' => $request->email],
    //         [
    //             'email' => $request->email,
    //             'token' => Hash::make($token),
    //             'created_at' => now()
    //         ]
    //     );

    //     // Kirim email dengan link reset (dalam implementasi nyata)
    //     // Mail::send('emails.password_reset', ['token' => $token], function($message) use ($request) {
    //     //     $message->to($request->email);
    //     //     $message->subject('Reset Password');
    //     // });

    //     return back()->with('success', 'Link reset password telah dikirim ke email Anda!');
    // }

    // // Fungsi Reset Password
    // public function resetPassword(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email',
    //         'password' => 'required|min:6|confirmed',
    //         'token' => 'required'
    //     ]);

    //     // Cek token reset password
    //     $passwordReset = DB::table('password_resets')
    //         ->where('email', $request->email)
    //         ->first();

    //     if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
    //         return back()->with('failed', 'Token reset password tidak valid!');
    //     }

    //     // Update password user
    //     $user = User::where('email', $request->email)->first();
    //     $user->update([
    //         'password' => Hash::make($request->password)
    //     ]);

    //     // Hapus token reset password
    //     DB::table('password_resets')->where('email', $request->email)->delete();

    //     return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    // }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout');
    }
}