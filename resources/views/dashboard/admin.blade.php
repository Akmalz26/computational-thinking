@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="border-left-color:#2563eb">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value text-primary">{{ $stats['total_users'] }}</div>
                    <div class="stat-label mt-1">Total Pengguna</div>
                </div>
                <i class="fas fa-users fa-2x text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="border-left-color:#10b981">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value text-success">{{ $stats['total_students'] }}</div>
                    <div class="stat-label mt-1">Total Siswa</div>
                </div>
                <i class="fas fa-user-graduate fa-2x text-success opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="border-left-color:#f59e0b">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value text-warning">{{ number_format($stats['total_dataset']) }}</div>
                    <div class="stat-label mt-1">Total Dataset</div>
                </div>
                <i class="fas fa-database fa-2x text-warning opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="border-left-color:#8b5cf6">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    @if($stats['model_accuracy'])
                        <div class="stat-value" style="color:#8b5cf6">{{ round($stats['model_accuracy']*100,1) }}%</div>
                    @else
                        <div class="stat-value" style="color:#8b5cf6">—</div>
                    @endif
                    <div class="stat-label mt-1">Akurasi Model</div>
                </div>
                <i class="fas fa-brain fa-2x opacity-25" style="color:#8b5cf6"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Distribusi Dataset</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="datasetDistChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar text-primary me-2"></i>Distribusi Klasifikasi CT</h5>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="classDistChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-auto">
                        <a href="{{ route('admin.datasets.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-upload me-1"></i>Import Dataset
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('admin.training') }}" class="btn btn-outline-success">
                            <i class="fas fa-cogs me-1"></i>Training Model
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('admin.evaluation') }}" class="btn btn-outline-info">
                            <i class="fas fa-chart-bar me-1"></i>Evaluasi Model
                        </a>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-pdf me-1"></i>Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const datasetDist = @json($stats['dataset_distribution']);
const classDist   = @json($stats['classification_distribution']);

// Pie: dataset distribution
new Chart(document.getElementById('datasetDistChart'), {
    type: 'doughnut',
    data: {
        labels: ['Rendah', 'Sedang', 'Tinggi'],
        datasets: [{
            data: [datasetDist.Rendah||0, datasetDist.Sedang||0, datasetDist.Tinggi||0],
            backgroundColor: ['#ef4444','#f59e0b','#10b981'],
            borderWidth: 3, borderColor: '#fff',
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, cutout:'60%', plugins:{ legend:{ position:'bottom' } } }
});

// Bar: classification distribution
new Chart(document.getElementById('classDistChart'), {
    type: 'bar',
    data: {
        labels: ['Rendah', 'Sedang', 'Tinggi'],
        datasets: [{
            label: 'Jumlah Klasifikasi',
            data: [classDist.Rendah||0, classDist.Sedang||0, classDist.Tinggi||0],
            backgroundColor: ['rgba(239,68,68,.8)','rgba(245,158,11,.8)','rgba(16,185,129,.8)'],
            borderRadius: 8, borderWidth: 0,
        }]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ display:false } },
        scales:{ y:{ beginAtZero:true, grid:{ color:'#f1f5f9' } }, x:{ grid:{ display:false } } }
    }
});
</script>
@endpush
