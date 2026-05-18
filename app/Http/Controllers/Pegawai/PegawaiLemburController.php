<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Lembur;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PegawaiLemburController extends Controller
{
    public function index()
    {
        $pegawai = Auth::user()->pegawai;

        $lemburs = Lembur::where('pegawai_no_id_card', $pegawai->no_id_card)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pegawai.lembur.index', compact('lemburs'));
    }

    public function mulai($id)
    {
        DB::beginTransaction();
        try {
            $pegawai = Auth::user()->pegawai;

            $lembur = Lembur::where('id', $id)
                ->where('pegawai_no_id_card', $pegawai->no_id_card)
                ->firstOrFail();

            $sekarang = Carbon::now();
            $tanggalLembur = Carbon::parse($lembur->tanggal);

            Log::info("=== PEGAWAI MULAI LEMBUR ===");
            Log::info("Pegawai: {$pegawai->nama_pegawai}");
            Log::info("Tanggal Lembur: {$lembur->tanggal}");

            // Validasi 1: Status
            if ($lembur->status !== 'pending') {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Lembur ini sudah dimulai atau sudah selesai');
            }

            // Validasi 2: Harus hari ini
            if (!$tanggalLembur->isToday()) {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Anda hanya bisa mulai lembur pada tanggal ' . $tanggalLembur->format('d/m/Y'));
            }

            // Validasi 3: Tidak boleh masih jam kerja
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $pegawai->no_id_card)
                ->whereDate('tanggal', $tanggalLembur->format('Y-m-d'))
                ->first();

            if ($jadwal && $jadwal->jenisShift->kode_shift !== 'L') {
                $jamMulaiKerja = $jadwal->jenisShift->jam_mulai;
                $jamSelesaiKerja = $jadwal->jenisShift->jam_selesai;

                if ($jamMulaiKerja && $jamSelesaiKerja) {
                    $mulaiKerja = Carbon::parse($tanggalLembur->format('Y-m-d') . ' ' . $jamMulaiKerja);
                    $selesaiKerja = Carbon::parse($tanggalLembur->format('Y-m-d') . ' ' . $jamSelesaiKerja);

                    if ($selesaiKerja->lessThan($mulaiKerja)) {
                        $selesaiKerja->addDay();
                    }

                    if ($sekarang->between($mulaiKerja, $selesaiKerja)) {
                        DB::rollback();
                        return redirect()->route('pegawai.lembur.index')
                            ->with('error', "❌ Anda masih dalam jam kerja ({$jamMulaiKerja} - {$jamSelesaiKerja})");
                    }
                }
            }

            // Validasi 4: Tidak boleh ada lembur aktif
            $lemburBerjalan = Lembur::where('pegawai_no_id_card', $pegawai->no_id_card)
                ->where('status', 'sedang_lembur')
                ->exists();

            if ($lemburBerjalan) {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Anda masih memiliki lembur yang belum diselesaikan');
            }

            // Update
            $lembur->update([
                'mulai_lembur' => $sekarang->format('H:i:s'),
                'status' => 'sedang_lembur',
            ]);

            DB::commit();

            return redirect()->route('pegawai.lembur.index')
                ->with('success', "✅ Lembur dimulai pada pukul " . $sekarang->format('H:i'));

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error mulai lembur: ' . $e->getMessage());

            return redirect()->route('pegawai.lembur.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function selesai($id)
    {
        DB::beginTransaction();
        try {
            $pegawai = Auth::user()->pegawai;

            $lembur = Lembur::where('id', $id)
                ->where('pegawai_no_id_card', $pegawai->no_id_card)
                ->firstOrFail();

            $sekarang = Carbon::now();
            $tanggalLembur = Carbon::parse($lembur->tanggal);

            Log::info("=== PEGAWAI SELESAI LEMBUR ===");
            Log::info("Pegawai: {$pegawai->nama_pegawai}");
            Log::info("Tanggal Lembur: {$lembur->tanggal}");

            // Validasi 1: Status
            if ($lembur->status !== 'sedang_lembur') {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Lembur ini belum dimulai atau sudah selesai');
            }

            // Validasi 2: Harus hari ini
            if (!$tanggalLembur->isToday()) {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Anda hanya bisa menyelesaikan lembur pada tanggal ' . $tanggalLembur->format('d/m/Y'));
            }

            $mulai = Carbon::parse($tanggalLembur->format('Y-m-d') . ' ' . $lembur->mulai_lembur);

            // Validasi 3: Waktu selesai > mulai
            if ($sekarang->lessThanOrEqualTo($mulai)) {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Waktu selesai lembur harus lebih besar dari waktu mulai');
            }

            // Validasi 4: Minimal 2 jam
            $durasiMenit = $mulai->diffInMinutes($sekarang);

            if ($durasiMenit < 120) {
                DB::rollback();
                return redirect()->route('pegawai.lembur.index')
                    ->with('error', '❌ Lembur minimal 2 jam. Saat ini baru '
                        . floor($durasiMenit / 60) . ' jam '
                        . ($durasiMenit % 60) . ' menit');
            }

            // Validasi 5: Tidak bentrok jam kerja
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $pegawai->no_id_card)
                ->whereDate('tanggal', $tanggalLembur->format('Y-m-d'))
                ->first();

            if ($jadwal && $jadwal->jenisShift->kode_shift !== 'L') {
                $jamMulaiKerja = $jadwal->jenisShift->jam_mulai;
                $jamSelesaiKerja = $jadwal->jenisShift->jam_selesai;

                if ($jamMulaiKerja && $jamSelesaiKerja) {
                    $mulaiKerja = Carbon::parse($tanggalLembur->format('Y-m-d') . ' ' . $jamMulaiKerja);
                    $selesaiKerja = Carbon::parse($tanggalLembur->format('Y-m-d') . ' ' . $jamSelesaiKerja);

                    if ($selesaiKerja->lessThanOrEqualTo($mulaiKerja)) {
                        $selesaiKerja->addDay();
                    }

                    $bentrok = $mulai->lessThan($selesaiKerja) && $sekarang->greaterThan($mulaiKerja);

                    if ($bentrok) {
                        DB::rollback();
                        return redirect()->route('pegawai.lembur.index')
                            ->with('error', "❌ Waktu lembur ({$lembur->mulai_lembur} - {$sekarang->format('H:i:s')}) bentrok dengan jam kerja ({$jamMulaiKerja} - {$jamSelesaiKerja})");
                    }
                }
            }

            // Update
            $lembur->update([
                'selesai_lembur' => $sekarang->format('H:i:s'),
                'status' => 'selesai',
            ]);

            DB::commit();

            $durasi = $lembur->fresh()->durasi_lembur_format;

            return redirect()->route('pegawai.lembur.index')
                ->with('success', "✅ Lembur selesai pada pukul {$sekarang->format('H:i')} (Durasi: {$durasi})");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error selesai lembur: ' . $e->getMessage());

            return redirect()->route('pegawai.lembur.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}