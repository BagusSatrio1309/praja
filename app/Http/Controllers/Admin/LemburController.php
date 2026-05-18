<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembur;
use App\Models\Pegawai;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LemburController extends Controller
{
    /**
     * Tampilkan daftar lembur
     */
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        
        $lembur = Lembur::with('pegawai.jabatan')
            ->when($request->tanggal, function($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.lembur.index', compact('lembur', 'tanggal'));
    }

    /**
     * Form input lembur
     */
    public function create()
    {
        // Ambil semua pegawai aktif
        $pegawais = Pegawai::with('jabatan')
            ->whereIn('status_pekerja', ['shift', 'non_shift'])
            ->orderBy('nama_pegawai')
            ->get();

        return view('admin.lembur.create', compact('pegawais'));
    }

    /**
     * Simpan data lembur (Admin hanya input pegawai + tanggal)
     */
    public function store(Request $request)
    {
        Log::info('=== ADMIN INPUT LEMBUR ===');
        Log::info('Request:', $request->all());

        $request->validate([
            'pegawai_no_id_card' => 'required|exists:pegawais,no_id_card',
            'tanggal' => 'required|date',
        ], [
            'pegawai_no_id_card.required' => 'Pilih pegawai terlebih dahulu',
            'pegawai_no_id_card.exists' => 'Data pegawai tidak ditemukan',
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
        ]);

        DB::beginTransaction();
        try {
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $request->pegawai_no_id_card)->first();
            $tanggal = $request->tanggal;

            // Cek apakah pegawai sedang ada jadwal kerja di tanggal tersebut
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $pegawai->no_id_card)
                ->whereDate('tanggal', $tanggal)
                ->first();

            // Cek duplikasi: apakah pegawai sudah punya penugasan lembur di tanggal yang sama?
            $lemburExist = Lembur::where('pegawai_no_id_card', $pegawai->no_id_card)
                ->whereDate('tanggal', $tanggal)
                ->exists();

            if ($lemburExist) {
                DB::rollback();
                Log::warning("Pegawai sudah memiliki penugasan lembur di tanggal {$tanggal}");
                return redirect()->route('admin.lembur.create')
                    ->withInput()
                    ->with('error', "Pegawai {$pegawai->nama_pegawai} sudah memiliki penugasan lembur pada tanggal " . Carbon::parse($tanggal)->format('d/m/Y'));
            }

            // Simpan penugasan lembur (status: pending, jam masih NULL)
            Lembur::create([
                'pegawai_no_id_card' => $pegawai->no_id_card,
                'tanggal' => $tanggal,
                'mulai_lembur' => null,
                'selesai_lembur' => null,
                'status' => 'pending',
            ]);

            DB::commit();
            
            $infoJadwal = '';
            if ($jadwal) {
                $kodeShift = $jadwal->jenisShift->kode_shift;
                if ($kodeShift === 'L') {
                    $infoJadwal = ' (Pegawai sedang libur, bisa lembur kapan saja)';
                } else {
                    $jamKerja = $jadwal->jenisShift->jam_mulai . ' - ' . $jadwal->jenisShift->jam_selesai;
                    $infoJadwal = " (Pegawai kerja shift {$kodeShift}: {$jamKerja}, lembur harus di luar jam kerja)";
                }
            } else {
                $infoJadwal = ' (Tidak ada jadwal kerja, bisa lembur kapan saja)';
            }

            Log::info("lembur berhasil dibuat untuk {$pegawai->nama_pegawai} pada {$tanggal}");

            return redirect()->route('admin.lembur.index', ['tanggal' => $tanggal])
                ->with('success', "lembur berhasil dibuat untuk {$pegawai->nama_pegawai} pada tanggal " . Carbon::parse($tanggal)->format('d/m/Y') . $infoJadwal . "<br><small class='text-muted'>Pegawai akan melakukan presensi lembur secara mandiri pada tanggal tersebut.</small>");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error menyimpan penugasan lembur: ' . $e->getMessage());
            return redirect()->route('admin.lembur.create')
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data lembur
     */
    public function destroy($id)
    {
        try {
            $lembur = Lembur::with('pegawai')->findOrFail($id);
            $namaPegawai = $lembur->pegawai->nama_pegawai;
            $tanggal = Carbon::parse($lembur->tanggal)->format('d/m/Y');
            $status = $lembur->status;
            
            $lembur->delete();

            Log::info("Lembur dihapus untuk {$namaPegawai} pada {$tanggal} (Status: {$status})");

            return redirect()->route('admin.lembur.index')
                ->with('success', "Data lembur {$namaPegawai} pada {$tanggal} berhasil dihapus");

        } catch (\Exception $e) {
            Log::error('Error menghapus lembur: ' . $e->getMessage());
            return redirect()->route('admin.lembur.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}