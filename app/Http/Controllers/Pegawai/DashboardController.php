<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use App\Models\Pegawai;
use App\Models\Dcu;

class DashboardController extends Controller
{
    /**
     * Display pegawai dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Cari data pegawai berdasarkan user_id dengan relasi jabatan
        $pegawai = Pegawai::where('user_id', $user->id)->with('jabatan')->first();
        
        if (!$pegawai) {
            return redirect()->route('login')->with('error', 'Data pegawai tidak ditemukan.');
        }

        // Get latest DCU data berdasarkan no_id_card pegawai
        $latestDcu = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
            ->latest('tanggal')
            ->latest('jam')
            ->first();
        
        // Get DCU history (5 latest)
        $dcuHistory = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
            ->latest('tanggal')
            ->latest('jam')
            ->limit(5)
            ->get();

        // Get total DCU count
        $totalDcu = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)->count();

        // Statistik DCU berdasarkan status
        $dcuStats = [
            'normal' => Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                          ->where('status_hasil', 'normal')->count(),
            'waspada' => Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                           ->where('status_hasil', 'waspada')->count(),
            'peringatan' => Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                              ->where('status_hasil', 'peringatan')->count(),
            'kritis' => Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                          ->where('status_hasil', 'kritis')->count(),
        ];

        return view('pegawai.dashboard_pegawai', compact(
            'user',
            'pegawai',
            'latestDcu', 
            'dcuHistory',
            'totalDcu',
            'dcuStats'
        ));
    }

    /**
     * Update pegawai profile from dashboard modal.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $pegawai = Pegawai::where('user_id', $user->id)->first();
        
        if (!$pegawai) {
            return redirect()->route('pegawai.dashboard_pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $request->validate([
            'nama_pegawai' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        try {
            // Update user data (email)
            $user->update([
                'email' => $request->email,
            ]);

            // Update pegawai data
            $pegawaiData = [
                'nama_pegawai' => $request->nama_pegawai,
                'jenis_kelamin' => $request->jenis_kelamin,
            ];

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($pegawai->photo && Storage::exists('public/photos/' . $pegawai->photo)) {
                    Storage::delete('public/photos/' . $pegawai->photo);
                }

                // Store new photo
                $photoName = time() . '_' . $pegawai->no_id_card . '.' . $request->photo->extension();
                $request->photo->storeAs('public/photos', $photoName);
                $pegawaiData['photo'] = $photoName;
            }

            $pegawai->update($pegawaiData);

            return redirect()->route('pegawai.dashboard_pegawai')
                ->with('success', 'Profil berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui profil: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update password from dashboard modal.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'current_password.required' => 'Password lama harus diisi.',
            'password.required' => 'Password baru harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->with('error', 'Password lama tidak sesuai.');
        }

        try {
            // Update password
            Auth::user()->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('pegawai.dashboard_pegawai')
                ->with('success', 'Password berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengubah password: ' . $e->getMessage());
        }
    }
}