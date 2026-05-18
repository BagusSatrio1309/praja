<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\Dcu;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPegawai = Pegawai::count();
        $totalJabatan = Jabatan::count();
        
        // Data DCU hari ini
        $today = Carbon::today();
        $dcuHariIni = Dcu::whereDate('tanggal', $today)->count();
        $belumDcuHariIni = $totalPegawai - $dcuHariIni;

        // Recent activities berdasarkan data real (hanya 4 teratas untuk tampilan)
        $recentActivities = $this->getRecentActivities(4);

        // Data untuk grafik DCU bulanan (bulan ini, bukan bulan sebelumnya)
        $currentMonth = Carbon::now();
        $chartData = $this->getDcuMonthlyChart($currentMonth);

        return view('admin.dashboard_admin', compact(
            'totalPegawai',
            'totalJabatan', 
            'dcuHariIni',
            'belumDcuHariIni',
            'recentActivities',
            'chartData',
            'currentMonth'
        ));
    }

    private function getRecentActivities($limit = null)
    {
        $activities = [];

        // Aktivitas DCU terbaru
        $recentDcu = Dcu::with('pegawai')
            ->orderBy('created_at', 'desc')
            ->take(10) // Ambil lebih banyak untuk ditampilkan di modal
            ->get();

        foreach ($recentDcu as $dcu) {
            $activities[] = [
                'icon' => 'heartbeat',
                'message' => $dcu->pegawai->nama_pegawai . ' telah melakukan DCU',
                'time' => $dcu->created_at->diffForHumans(),
                'datetime' => $dcu->created_at,
                'status' => $dcu->status_hasil,
                'type' => 'dcu'
            ];
        }

        // Aktivitas pegawai baru
        $recentPegawai = Pegawai::with('jabatan')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($recentPegawai as $pegawai) {
            $activities[] = [
                'icon' => 'user-plus',
                'message' => 'Pegawai baru ' . $pegawai->nama_pegawai . ' (' . $pegawai->jabatan->nama_jabatan . ') telah ditambahkan',
                'time' => $pegawai->created_at->diffForHumans(),
                'datetime' => $pegawai->created_at,
                'status' => 'success',
                'type' => 'pegawai'
            ];
        }

        // Aktivitas jabatan baru
        $recentJabatan = Jabatan::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($recentJabatan as $jabatan) {
            $activities[] = [
                'icon' => 'briefcase',
                'message' => 'Jabatan baru "' . $jabatan->nama_jabatan . '" telah ditambahkan',
                'time' => $jabatan->created_at->diffForHumans(),
                'datetime' => $jabatan->created_at,
                'status' => 'info',
                'type' => 'jabatan'
            ];
        }

        // Sort berdasarkan waktu terbaru
        usort($activities, function($a, $b) {
            return $b['datetime']->timestamp - $a['datetime']->timestamp;
        });

        return $limit ? array_slice($activities, 0, $limit) : $activities;
    }

    private function getDcuMonthlyChart($month)
    {
        $startOfMonth = $month->copy()->startOfMonth();
        $endOfMonth = $month->copy()->endOfMonth();
        
        $dailyData = [];
        $labels = [];
        
        // Generate data untuk setiap hari dalam bulan
        for ($date = $startOfMonth->copy(); $date->lte($endOfMonth); $date->addDay()) {
            $count = Dcu::whereDate('tanggal', $date)->count();
            $dailyData[] = $count;
            $labels[] = $date->format('j'); // Tanggal tanpa leading zero
        }

        // Data berdasarkan status hasil DCU
        $statusData = Dcu::select('status_hasil', DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->groupBy('status_hasil')
            ->pluck('total', 'status_hasil')
            ->toArray();

        return [
            'labels' => $labels,
            'dailyData' => $dailyData,
            'statusData' => [
                'normal' => $statusData['normal'] ?? 0,
                'waspada' => $statusData['waspada'] ?? 0,
                'peringatan' => $statusData['peringatan'] ?? 0,
                'kritis' => $statusData['kritis'] ?? 0,
            ],
            'monthName' => $month->format('F Y'),
            'totalDcu' => array_sum($dailyData)
        ];
    }

    public function getChartData(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $chartMonth = Carbon::createFromFormat('Y-m', $month);
        $chartData = $this->getDcuMonthlyChart($chartMonth);
        
        return response()->json($chartData);
    }

    // Method baru untuk mengambil semua aktivitas
    public function getAllActivities(Request $request)
    {
        $activities = $this->getRecentActivities(); // Tanpa limit
        
        if ($request->ajax()) {
            return response()->json([
                'activities' => $activities
            ]);
        }
        
        return view('admin.activities', compact('activities'));
    }
}