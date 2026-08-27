@extends('layouts.app')
@section('title', 'Rekomendasi Pembelajaran')
@section('page-title', 'Rekomendasi Strategi Pembelajaran')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('teacher.classifications.index') }}">Klasifikasi</a></li>
    <li class="breadcrumb-item active">Rekomendasi</li>
@endsection

@section('content')
<!-- Student Profile summary -->
<div class="card mb-4 bg-light border-0 shadow-sm">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="mb-1 text-dark">Rekomendasi Belajar untuk: <strong>{{ $classification->student->nama }}</strong></h5>
                <p class="mb-0 text-muted small">
                    NIS: {{ $classification->student->nis }} | Kelas: {{ $classification->student->kelas }} | Jurusan: {{ $classification->student->jurusan }}
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                <span class="me-2 text-muted small">Kategori CT:</span>
                @if(strtolower($classification->kategori) === 'tinggi')
                    <span class="badge-tinggi fs-6">Tinggi</span>
                @elseif(strtolower($classification->kategori) === 'sedang')
                    <span class="badge-sedang fs-6">Sedang</span>
                @else
                    <span class="badge-rendah fs-6">Rendah</span>
                @endif
                <span class="badge bg-secondary ms-2">{{ number_format($classification->confidence * 100, 1) }}% Confidence</span>
            </div>
        </div>
    </div>
</div>

<!-- Strategy Recommendations -->
<h5 class="font-weight-bold mb-3 text-primary"><i class="fas fa-route me-2"></i>Rekomendasi Strategi Pembelajaran</h5>
<div class="row g-3 mb-4">
    @if($strategies->count() > 0)
        @foreach($strategies as $strategy)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 5px solid #2563eb !important;">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-3 bg-white text-primary rounded-3 shadow-sm">
                                <i class="fas fa-lightbulb fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="card-title font-weight-bold text-blue-900 mb-2">{{ $strategy->nama }}</h5>
                                <p class="card-text text-muted small mb-0" style="line-height: 1.5;">
                                    {{ $strategy->deskripsi }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> Tidak ada strategi pembelajaran yang direkomendasikan untuk kategori ini.
            </div>
        </div>
    @endif
</div>

<!-- Material Recommendations -->
<h5 class="font-weight-bold mb-3 text-success"><i class="fas fa-book-reader me-2"></i>Rekomendasi Aktivitas & Materi Pengayaan</h5>
<div class="row g-3 mb-4">
    @if($materials->count() > 0)
        @foreach($materials as $material)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 5px solid #10b981 !important;">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-3 bg-white text-success rounded-3 shadow-sm">
                                <i class="fas fa-graduation-cap fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="card-title font-weight-bold text-green-900 mb-2">{{ $material->nama }}</h5>
                                <p class="card-text text-muted small mb-0" style="line-height: 1.5;">
                                    {{ $material->deskripsi }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> Tidak ada materi pembelajaran yang direkomendasikan untuk kategori ini.
            </div>
        </div>
    @endif
</div>

<div class="mt-4 d-flex flex-wrap gap-2 no-print">
    @php
        $printRoute = '#';
        if (Auth::user()->isAdmin()) {
            $printRoute = route('admin.reports.single_pdf', $classification->id);
        } elseif (Auth::user()->isTeacher()) {
            $printRoute = route('teacher.reports.single_pdf', $classification->id);
        } elseif (Auth::user()->isStudent()) {
            $printRoute = route('student.reports.single_pdf', $classification->id);
        }
    @endphp
    @if($printRoute !== '#')
        <a href="{{ $printRoute }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Cetak Laporan PDF
        </a>
    @endif
    <button type="button" onclick="window.print()" class="btn btn-outline-dark">
        <i class="fas fa-print me-1"></i> Cetak Halaman
    </button>
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>
@endsection
