<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    /**
     * Tampilkan jadwal pegawai berdasarkan jabatan
     */
    public function index(Request $request)
    {
        // Ambil data pegawai login
        $pegawai = Pegawai::with('jabatan')
            ->where('user_id', Auth::id())
            ->first();

        // Validasi pegawai
        if (!$pegawai) {
            return back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        // Validasi jabatan
        if (!$pegawai->jabatan_id) {
            return back()->with('error', 'Jabatan pegawai belum diatur.');
        }

        // Filter bulan & tahun
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        // Tanggal awal & akhir
        $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();

        // Ambil semua pegawai dalam jabatan yang sama
        $pegawaiSatuJabatan = Pegawai::where('jabatan_id', $pegawai->jabatan_id)
            ->pluck('no_id_card');

        // Ambil semua jadwal berdasarkan jabatan
        $jadwal = Jadwal::with([
                'pegawai.jabatan',
                'jenisShift',
                'kelompokShift'
            ])
            ->whereIn('pegawai_no_id_card', $pegawaiSatuJabatan)
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('tanggal', 'asc')
            ->get();

        // Group berdasarkan kelompok shift
        $jadwalByKelompok = $jadwal
            ->groupBy('kelompok_shift_id')
            ->sortKeys();

        // Jumlah hari dalam bulan
        $jumlahHari = $tanggalAwal->daysInMonth;

        // Dropdown bulan
        $bulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // Dropdown tahun
        $tahunList = range(now()->year - 5, now()->year + 1);

        return view('pegawai.jadwal.index', compact(
            'pegawai',
            'jadwal',
            'jadwalByKelompok',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList',
            'tanggalAwal',
            'tanggalAkhir',
            'jumlahHari'
        ));
    }
}