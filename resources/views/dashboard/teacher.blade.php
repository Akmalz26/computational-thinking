@extends('layouts.app')
@section('title','Dashboard Guru')
@section('page-title','Dashboard Guru')
@section('breadcrumb')<li class="breadcrumb-item active">Dashboard</li>@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="border-left-color:#2563eb">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="stat-value text-primary">{{ $stats['total_students'] }}</div><div class="stat-label mt-1">Total Siswa</div></div>
                <i class="fas fa-user-graduate fa-2x text-primary opacity-25"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="border-left-color:#10b981">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="stat-value text-success">{{ $stats['total_classifications'] }}</div><div class="stat-label mt-1">Total Klasifikasi</div></div>
                <i class="fas fa-project-diagram fa-2x text-success opacity-25"></i>
            </div>
        </div>
    </div>
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Distribusi Kategori CT</h5></div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="ctPie"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100"><div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Trend Klasifikasi Bulanan</h5></div>
            <div class="card-body">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card"><div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h5></div>
    <div class="card-body">
        <a href="{{ route('teacher.students.create') }}" class="btn btn-outline-primary me-2"><i class="fas fa-plus me-1"></i>Tambah Siswa</a>
        <a href="{{ route('teacher.ct-scores.create') }}" class="btn btn-outline-success me-2"><i class="fas fa-pencil-alt me-1"></i>Input Nilai CT</a>
        <a href="{{ route('teacher.classifications.index') }}" class="btn btn-outline-info me-2"><i class="fas fa-list me-1"></i>Hasil Klasifikasi</a>
        <a href="{{ route('teacher.reports') }}" class="btn btn-outline-secondary"><i class="fas fa-file-pdf me-1"></i>Laporan</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
const cd=@json($stats['classification_distribution']);
new Chart(document.getElementById('ctPie'),{type:'doughnut',data:{labels:['Rendah','Sedang','Tinggi'],datasets:[{data:[cd.Rendah||0,cd.Sedang||0,cd.Tinggi||0],backgroundColor:['#ef4444','#f59e0b','#10b981'],borderWidth:3,borderColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:false,cutout:'60%',plugins:{legend:{position:'bottom'}}}});
const mt=@json($stats['monthly_classification_trend']);
new Chart(document.getElementById('trendChart'),{type:'line',data:{labels:Object.keys(mt),datasets:[{label:'Klasifikasi',data:Object.values(mt),borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,.1)',fill:true,tension:.4,pointRadius:4}]},options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,grid:{color:'#f1f5f9'}},x:{grid:{display:false}}}}});
</script>
@endpush
