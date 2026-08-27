@extends('layouts.app')
@section('title','Dashboard Siswa')
@section('page-title','Dashboard Siswa')
@section('breadcrumb')<li class="breadcrumb-item active">Dashboard</li>@endsection

@section('content')
@if(!$student)
<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Akun Anda belum terhubung dengan data siswa. Hubungi guru atau admin.</div>
@elseif(!$classification)
<div class="card"><div class="card-body text-center py-5">
    <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
    <h4 class="text-muted">Belum Ada Hasil Klasifikasi</h4>
    <p class="text-muted">Guru belum melakukan penilaian Computational Thinking untuk Anda.</p>
</div></div>
@else
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header bg-white"><h6 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Siswa</h6></div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted" width="100">NIS</td><td><strong>{{ $student->nis }}</strong></td></tr>
                    <tr><td class="text-muted">Nama</td><td><strong>{{ $student->nama }}</strong></td></tr>
                    <tr><td class="text-muted">Kelas</td><td>{{ $student->kelas }}</td></tr>
                    <tr><td class="text-muted">Jurusan</td><td>{{ $student->jurusan }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-header bg-white"><h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Nilai CT</h6></div>
            <div class="card-body">
                @if($score)
                @php $items = [['Decomposition',$score->decomposition],['Pattern Recognition',$score->pattern_recognition],['Abstraction',$score->abstraction],['Algorithmic Thinking',$score->algorithmic_thinking]]; @endphp
                @foreach($items as $it)
                <div class="mb-3"><div class="d-flex justify-content-between mb-1"><small class="fw-bold">{{ $it[0] }}</small><small>{{ $it[1] }}</small></div>
                    <div class="progress" style="height:8px"><div class="progress-bar bg-primary" style="width:{{ $it[1] }}%"></div></div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0" style="background:linear-gradient(135deg,#1e3a5f,#2563eb)">
            <div class="card-body text-center text-white py-4">
                <p class="mb-2 small text-white-50">Hasil Klasifikasi</p>
                <h2 class="mb-3"><span class="badge badge-{{ strtolower($classification->kategori) }} fs-4 px-4 py-2">{{ $classification->kategori }}</span></h2>
                <p class="mb-1 small text-white-50">Confidence</p>
                <h3 class="fw-bold">{{ round($classification->confidence * 100, 1) }}%</h3>
                <div class="progress mt-2 mx-auto" style="height:6px;max-width:200px;background:rgba(255,255,255,.2)">
                    <div class="progress-bar bg-white" style="width:{{ $classification->confidence*100 }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($strategies && $strategies->count())
<div class="card mb-4"><div class="card-header bg-white"><h6 class="mb-0"><i class="fas fa-lightbulb text-warning me-2"></i>Strategi Pembelajaran yang Direkomendasikan</h6></div>
    <div class="card-body"><div class="row g-3">
        @foreach($strategies as $s)
        <div class="col-md-4"><div class="p-3 rounded-3" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1px solid #bfdbfe">
            <h6 class="fw-bold text-primary mb-2"><i class="fas fa-chess-knight me-1"></i>{{ $s->nama }}</h6>
            <p class="small text-muted mb-0">{{ $s->deskripsi }}</p>
        </div></div>
        @endforeach
    </div></div>
</div>
@endif

@if($materials && $materials->count())
<div class="card mb-4"><div class="card-header bg-white"><h6 class="mb-0"><i class="fas fa-book text-success me-2"></i>Materi Pembelajaran yang Direkomendasikan</h6></div>
    <div class="card-body"><div class="row g-3">
        @foreach($materials as $m)
        <div class="col-md-4"><div class="p-3 rounded-3" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0">
            <h6 class="fw-bold text-success mb-2"><i class="fas fa-file-code me-1"></i>{{ $m->nama }}</h6>
            <p class="small text-muted mb-0">{{ $m->deskripsi }}</p>
        </div></div>
        @endforeach
    </div></div>
</div>
@endif

<div class="d-flex flex-wrap gap-2 no-print">
    <a href="{{ route('student.reports.single_pdf', $classification->id) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-1"></i> Download Laporan Resmi (PDF)
    </a>
    <a href="{{ route('student.classification') }}" class="btn btn-primary">
        <i class="fas fa-chart-pie me-1"></i> Detail Klasifikasi
    </a>
    <button type="button" onclick="window.print()" class="btn btn-outline-dark">
        <i class="fas fa-print me-1"></i> Cetak Halaman
    </button>
</div>
@endif
@endsection
