<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PegawaiController extends Controller
{
    // Menampilkan pegawai aktif (shift & non_shift)
    public function index(): View
    {
        $pegawais = Pegawai::with(['jabatan', 'user'])
            ->whereIn('status_pekerja', ['shift', 'non_shift'])
            ->paginate(10);
        return view('admin.pegawais.index', compact('pegawais'));
    }

    // Menampilkan pegawai non-aktif (riwayat)
    public function riwayat(): View
    {
        $pegawais = Pegawai::with(['jabatan', 'user'])
            ->where('status_pekerja', 'non_aktif')
            ->paginate(10);
        return view('admin.pegawais.riwayat', compact('pegawais'));
    }

    public function create(): View
    {
        $jabatans = Jabatan::all();
        return view('admin.pegawais.create', compact('jabatans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'no_id_card' => 'required|string|unique:pegawais',
            'nama_pegawai' => 'required|string|max:255',
            'status_pekerja' => 'required|in:shift,non_shift',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan_id' => 'required|exists:jabatans,id',
            'kategori_pekerjaan' => 'nullable|string|max:255',
            'hak_akses' => 'required|in:1,2',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        DB::beginTransaction();
        
        try {
            // Create user first
            $user = User::create([
                'name' => $request->nama_pegawai,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Prepare pegawai data
            $data = $request->except(['photo', 'email', 'password', 'password_confirmation']);
            $data['user_id'] = $user->id;

            // Handle photo upload
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $originalName = $photo->getClientOriginalName();
                $stored = $photo->storeAs('photos', $originalName, 'public');
                
                if ($stored) {
                    $data['photo'] = $originalName;
                    Log::info('Photo uploaded successfully: ' . $originalName);
                } else {
                    Log::error('Failed to upload photo');
                }
            }

            // Create pegawai
            Pegawai::create($data);

            DB::commit();

            return redirect()->route('admin.pegawais.index')
                ->with('success', 'Pegawai berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error storing pegawai: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function show($no_id_card): View
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->with(['jabatan', 'user'])->firstOrFail();
        return view('admin.pegawais.show', compact('pegawai'));
    }

    public function edit($no_id_card): View
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->with('user')->firstOrFail();
        $jabatans = Jabatan::all();
        return view('admin.pegawais.edit', compact('pegawai', 'jabatans'));
    }

    public function update(Request $request, $no_id_card): RedirectResponse
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->with('user')->firstOrFail();
        
        $request->validate([
            'no_id_card' => 'required|string|unique:pegawais,no_id_card,' . $pegawai->no_id_card . ',no_id_card',
            'nama_pegawai' => 'required|string|max:255',
            'status_pekerja' => 'required|in:shift,non_shift',
            'email' => 'required|email|unique:users,email,' . ($pegawai->user_id ?? 0) . ',id',
            'password' => 'nullable|string|min:8|confirmed',
            'jenis_kelamin' => 'required|in:L,P',
            'jabatan_id' => 'required|exists:jabatans,id',
            'kategori_pekerjaan' => 'nullable|string|max:255',
            'hak_akses' => 'required|in:1,2',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        DB::beginTransaction();

        try {
            // Update or create user
            if ($pegawai->user_id) {
                $user = User::find($pegawai->user_id);
                if ($user) {
                    $userData = [
                        'name' => $request->nama_pegawai,
                        'email' => $request->email,
                    ];
                    
                    if ($request->filled('password')) {
                        $userData['password'] = Hash::make($request->password);
                    }
                    
                    $user->update($userData);
                } else {
                    $user = User::create([
                        'name' => $request->nama_pegawai,
                        'email' => $request->email,
                        'password' => Hash::make($request->password ?: 'defaultpassword'),
                    ]);
                    $pegawai->user_id = $user->id;
                }
            } else {
                $user = User::create([
                    'name' => $request->nama_pegawai,
                    'email' => $request->email,
                    'password' => Hash::make($request->password ?: 'defaultpassword'),
                ]);
                $pegawai->user_id = $user->id;
            }

            // Prepare pegawai data
            $data = $request->except(['photo', 'email', 'password', 'password_confirmation']);
            $data['user_id'] = $user->id;

            // Handle photo upload
            if ($request->hasFile('photo')) {
                if ($pegawai->photo && Storage::disk('public')->exists('photos/' . $pegawai->photo)) {
                    Storage::disk('public')->delete('photos/' . $pegawai->photo);
                    Log::info('Old photo deleted: ' . $pegawai->photo);
                }

                $photo = $request->file('photo');
                $originalName = $photo->getClientOriginalName();
                $stored = $photo->storeAs('photos', $originalName, 'public');
                
                if ($stored) {
                    $data['photo'] = $originalName;
                    Log::info('New photo uploaded successfully: ' . $originalName);
                } else {
                    Log::error('Failed to upload new photo');
                }
            }

            // Update pegawai
            $pegawai->update($data);

            DB::commit();

            return redirect()->route('admin.pegawais.index')
                ->with('success', 'Pegawai berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating pegawai: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()]);
        }
    }

    // Non-aktifkan pegawai
    public function nonaktifkan($no_id_card): RedirectResponse
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->firstOrFail();
        
        DB::beginTransaction();
        
        try {
            // Ubah status menjadi non_aktif dan hapus kelompok shift
            $pegawai->status_pekerja = 'non_aktif';
            $pegawai->kelompok_shift_id = null; // Hapus kelompok shift
            $pegawai->save();

            DB::commit();

            return redirect()->route('admin.pegawais.index')
                ->with('success', 'Pegawai berhasil dinonaktifkan dan dikeluarkan dari kelompok shift.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error menonaktifkan pegawai: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    // Aktifkan kembali pegawai dengan pilihan status
    public function aktifkan(Request $request, $no_id_card): RedirectResponse
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)
            ->where('status_pekerja', 'non_aktif')
            ->firstOrFail();
        
        DB::beginTransaction();
        
        try {
            // Ambil status dari request atau default shift
            $status = $request->input('status', 'shift');
            
            // Validasi status
            if (!in_array($status, ['shift', 'non_shift'])) {
                $status = 'shift';
            }
            
            $pegawai->status_pekerja = $status;
            $pegawai->save();

            DB::commit();

            return redirect()->route('admin.pegawais.riwayat')
                ->with('success', 'Pegawai berhasil diaktifkan kembali dengan status: ' . ($status === 'shift' ? 'Shift' : 'Non Shift'));
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error mengaktifkan pegawai: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function destroy($no_id_card): RedirectResponse
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->with('user')->firstOrFail();
        
        DB::beginTransaction();
        
        try {
            $user = $pegawai->user;
            $photoPath = $pegawai->photo;

            $pegawai->delete();

            if ($user) {
                $user->delete();
            }

            if ($photoPath && Storage::disk('public')->exists('photos/' . $photoPath)) {
                Storage::disk('public')->delete('photos/' . $photoPath);
                Log::info('Photo deleted: ' . $photoPath);
            }

            DB::commit();

            return redirect()->route('admin.pegawais.index')
                ->with('success', 'Pegawai berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error deleting pegawai: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()]);
        }
    }
}