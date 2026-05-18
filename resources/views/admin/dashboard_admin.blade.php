@extends('layouts.app')
@section('title', 'Dashboard - SiSO')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0 fw-bold">Dashboard</h2>
            </div>
            <div class="text-end">
                <small class="text-muted">{{ date('l, d F Y') }}</small>
            </div>
        </div>
    </div>
</div>
<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-gradient rounded-3 p-3">
                            <i class="fas fa-users text-white fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="mb-0 fw-bold">{{ $totalPegawai ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Pegawai</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-gradient rounded-3 p-3">
                            <i class="fas fa-briefcase text-white fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="mb-0 fw-bold">{{ $totalJabatan ?? 0 }}</h3>
                        <p class="text-muted mb-0">Total Jabatan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-gradient rounded-3 p-3">
                            <i class="fas fa-heartbeat text-white fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="mb-0 fw-bold text-info">{{ $dcuHariIni ?? 0 }}</h3>
                        <p class="text-muted mb-0">DCU Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-gradient rounded-3 p-3">
                            <i class="fas fa-user-clock text-white fa-2x"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="mb-0 fw-bold text-warning">{{ $belumDcuHariIni ?? 0 }}</h3>
                        <p class="text-muted mb-0">Belum DCU</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Quick Actions & Recent Activities -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-0 border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-bolt me-2 text-primary"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.pegawais.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <span class="small">Tambah Pegawai</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.jabatans.create') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <span class="small">Tambah Jabatan</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.dcus.create') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                            <i class="fas fa-heartbeat fa-2x mb-2"></i>
                            <span class="small">Input DCU</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.lembur.create') }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none">
                            <i class="fas fa-user-plus fa-2x mb-2"></i>
                            <span class="small">Buat Penugasan Lembur</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-success"></i>Aktivitas Terbaru</h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary" onclick="showAllActivities()">
                        <i class="fas fa-list me-1"></i>Lihat Semua
                    </button>
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshActivities()">
                        <i class="fas fa-refresh me-1"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="activity-list" id="activityList">
                    @if(isset($recentActivities) && count($recentActivities) > 0)
                        @foreach($recentActivities as $activity)
                        <div class="d-flex align-items-start mb-3 p-2 rounded-2 bg-light">
                            <div class="flex-shrink-0">
                                <div class="bg-white rounded-circle p-2 shadow-sm">
                                    @if($activity['icon'] == 'heartbeat')
                                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['status'] == 'kritis' ? 'danger' : ($activity['status'] == 'peringatan' ? 'warning' : ($activity['status'] == 'waspada' ? 'info' : 'success')) }}"></i>
                                    @else
                                        <i class="fas fa-{{ $activity['icon'] }} text-primary"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-1 small">{{ $activity['message'] }}</p>
                                <small class="text-muted">{{ $activity['time'] }}</small>
                                @if(isset($activity['status']) && in_array($activity['status'], ['kritis', 'peringatan', 'waspada']))
                                    <span class="badge bg-{{ $activity['status'] == 'kritis' ? 'danger' : ($activity['status'] == 'peringatan' ? 'warning' : 'info') }} ms-2">
                                        {{ ucfirst($activity['status']) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada aktivitas terbaru</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Chart Section -->
<d`iv class="row g-4 mt-2">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold" id="chartTitle">
                    <i class="fas fa-chart-line me-2 text-info"></i>Grafik DCU Bulanan - {{ $chartData['monthName'] ?? 'Loading...' }}
                </h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="monthSelector" onchange="changeChartMonth(this.value)">
                        @for($i = 0; $i < 12; $i++)
                            @php
                                $optionMonth = \Carbon\Carbon::now()->subMonths($i);
                            @endphp
                            <option value="{{ $optionMonth->format('Y-m') }}" 
                                {{ $optionMonth->format('Y-m') == ($currentMonth ?? \Carbon\Carbon::now())->format('Y-m') ? 'selected' : '' }}>
                                {{ $optionMonth->format('F Y') }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">`
                    <div class="col-12">
                        <div class="row text-center">
                            <div class="col-3">
                                <div class="border rounded p-2">
                                    <h6 class="text-success mb-0" id="normalCount">{{ $chartData['statusData']['normal'] ?? 0 }}</h6>
                                    <small class="text-muted">Normal</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded p-2">
                                    <h6 class="text-info mb-0" id="waspadaCount">{{ $chartData['statusData']['waspada'] ?? 0 }}</h6>
                                    <small class="text-muted">Waspada</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded p-2">
                                    <h6 class="text-warning mb-0" id="peringatanCount">{{ $chartData['statusData']['peringatan'] ?? 0 }}</h6>
                                    <small class="text-muted">Peringatan</small>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="border rounded p-2">
                                    <h6 class="text-danger mb-0" id="kritisCount">{{ $chartData['statusData']['kritis'] ?? 0 }}</h6>
                                    <small class="text-muted">Kritis</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="height: 400px;">
                    <canvas id="dcuChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal untuk menampilkan semua aktivitas -->
<div class="modal fade" id="allActivitiesModal" tabindex="-1" aria-labelledby="allActivitiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="allActivitiesModalLabel">
                    <i class="fas fa-history me-2 text-primary"></i>Semua Aktivitas Terbaru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="allActivitiesContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat aktivitas...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!-- Chart.js Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
let dcuChart;
// Initialize chart
document.addEventListener('DOMContentLoaded', function() {
    initializeDcuChart();
});

function initializeDcuChart() {
    const ctx = document.getElementById('dcuChart').getContext('2d');
    
    const chartData = @json($chartData ?? ['labels' => [], 'dailyData' => []]);
    
    if (dcuChart) {
        dcuChart.destroy();
    }
    
    dcuChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels || [],
            datasets: [{
                label: 'Jumlah DCU per Hari',
                data: chartData.dailyData || [],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
}

function changeChartMonth(month) {
    fetch(`{{ route('admin.dashboard.chart-data') }}?month=${month}`)
        .then(response => response.json())
        .then(data => {
            // Update chart data
            dcuChart.data.labels = data.labels;
            dcuChart.data.datasets[0].data = data.dailyData;
            dcuChart.update();
            
            // Update status summary dengan ID yang benar
            document.getElementById('normalCount').textContent = data.statusData.normal;
            document.getElementById('waspadaCount').textContent = data.statusData.waspada;
            document.getElementById('peringatanCount').textContent = data.statusData.peringatan;
            document.getElementById('kritisCount').textContent = data.statusData.kritis;
            
            // Update title dengan ID yang benar
            document.getElementById('chartTitle').innerHTML = 
                '<i class="fas fa-chart-line me-2 text-info"></i>Grafik DCU Bulanan - ' + data.monthName;
        })
        .catch(error => {
            console.error('Error fetching chart data:', error);
        });
}

function refreshActivities() {
    location.reload();
}

function showAllActivities() {
    const modal = new bootstrap.Modal(document.getElementById('allActivitiesModal'));
    modal.show();
    
    // Load all activities via AJAX
    fetch('{{ route("admin.dashboard.all-activities") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        let activitiesHtml = '';
        
        if (data.activities && data.activities.length > 0) {
            data.activities.forEach(activity => {
                let iconColor = 'text-primary';
                let badge = '';
                
                if (activity.icon === 'heartbeat') {
                    switch(activity.status) {
                        case 'kritis': iconColor = 'text-danger'; break;
                        case 'peringatan': iconColor = 'text-warning'; break;
                        case 'waspada': iconColor = 'text-info'; break;
                        default: iconColor = 'text-success';
                    }
                }
                
                if (['kritis', 'peringatan', 'waspada'].includes(activity.status)) {
                    let badgeColor = activity.status === 'kritis' ? 'danger' : 
                                   (activity.status === 'peringatan' ? 'warning' : 'info');
                    badge = `<span class="badge bg-${badgeColor} ms-2">${activity.status.charAt(0).toUpperCase() + activity.status.slice(1)}</span>`;
                }
                
                activitiesHtml += `
                    <div class="d-flex align-items-start mb-3 p-3 border rounded">
                        <div class="flex-shrink-0">
                            <div class="bg-light rounded-circle p-2">
                                <i class="fas fa-${activity.icon} ${iconColor}"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-1">${activity.message}</p>
                            <small class="text-muted">${activity.time}</small>
                            ${badge}
                        </div>
                    </div>
                `;
            });
        } else {
            activitiesHtml = `
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada aktivitas terbaru</p>
                </div>
            `;
        }
        
        document.getElementById('allActivitiesContent').innerHTML = activitiesHtml;
    })
    .catch(error => {
        console.error('Error fetching activities:', error);
        document.getElementById('allActivitiesContent').innerHTML = `
            <div class="text-center py-4">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <p class="text-muted">Gagal memuat aktivitas</p>
            </div>
        `;
    });
}

function showDcuForm() {
    // Implementasi untuk menampilkan form DCU
    alert('Fitur input DCU akan segera tersedia');
}

function exportDcuReport() {
    // Implementasi untuk export laporan DCU
    alert('Fitur export laporan akan segera tersedia');
}
</script>
@endsection