@extends('layouts.app')
@section('title', 'Hasil Klasifikasi')
@section('page-title', 'Detail Hasil Klasifikasi')
@section('breadcrumb')
    @if(Auth::user()->isTeacher())
        <li class="breadcrumb-item"><a href="{{ route('teacher.classifications.index') }}">Klasifikasi</a></li>
    @endif
    <li class="breadcrumb-item active">Hasil</li>
@endsection

@section('content')
<!-- Student & Classification Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-primary card-outline h-100">
            <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-user-graduate me-2 text-primary"></i>Profil Siswa</h5></div>
            <div class="card-body text-center">
                <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>
                <h5 class="font-weight-bold mb-1">{{ $classification->student->nama }}</h5>
                <p class="text-muted mb-0">NIS: {{ $classification->student->nis }}</p>
                <p class="text-muted mb-0">{{ $classification->student->kelas }} — {{ $classification->student->jurusan }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100" style="border-left: 5px solid {{ strtolower($classification->kategori) === 'tinggi' ? '#10B981' : (strtolower($classification->kategori) === 'sedang' ? '#F59E0B' : '#EF4444') }};">
            <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-brain me-2 text-primary"></i>Hasil Klasifikasi</h5></div>
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <div class="mb-3">
                    @if(strtolower($classification->kategori) === 'tinggi')
                        <span class="badge-tinggi fs-3 px-4 py-2">Tinggi</span>
                    @elseif(strtolower($classification->kategori) === 'sedang')
                        <span class="badge-sedang fs-3 px-4 py-2">Sedang</span>
                    @else
                        <span class="badge-rendah fs-3 px-4 py-2">Rendah</span>
                    @endif
                </div>
                <p class="text-muted mb-1">Tingkat Keyakinan (Confidence)</p>
                <h3 class="font-weight-bold text-dark">{{ number_format($classification->confidence * 100, 2) }}%</h3>
                <small class="text-muted">Metode: Gaussian Naive Bayes</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><h5 class="card-title mb-0"><i class="fas fa-chart-pie me-2 text-primary"></i>Probabilitas Kelas</h5></div>
            <div class="card-body">
                @php
                    $probs = $classification->probabilities ?? [];
                @endphp
                @foreach(['Rendah', 'Sedang', 'Tinggi'] as $kls)
                    @php
                        $pval = ($probs[$kls] ?? 0) * 100;
                        $barColor = $kls === 'Tinggi' ? '#10B981' : ($kls === 'Sedang' ? '#F59E0B' : '#EF4444');
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="font-weight-bold">{{ $kls }}</span>
                            <span>{{ number_format($pval, 2) }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $pval }}%; background-color: {{ $barColor }};" aria-valuenow="{{ $pval }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @endforeach
                <small class="text-muted d-block mt-2">Tanggal: {{ $classification->classified_at ? $classification->classified_at->format('d M Y H:i') : $classification->created_at->format('d M Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- CT Scores -->
<div class="card mb-4">
    <div class="card-header bg-light"><h5 class="card-title mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Nilai Aspek Computational Thinking</h5></div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            @php
                $scoreItems = [
                    'Decomposition' => $classification->ctScore->decomposition ?? 0,
                    'Pattern Recognition' => $classification->ctScore->pattern_recognition ?? 0,
                    'Abstraction' => $classification->ctScore->abstraction ?? 0,
                    'Algorithmic Thinking' => $classification->ctScore->algorithmic_thinking ?? 0,
                ];
            @endphp
            @foreach($scoreItems as $label => $val)
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded">
                        <small class="text-muted text-uppercase d-block mb-1">{{ $label }}</small>
                        <span class="fs-2 font-weight-bold text-primary">{{ $val }}</span>
                        <span class="text-muted small">/ 100</span>
                    </div>
                </div>
            @endforeach
        </div>
        <div style="position: relative; height: 250px; width: 100%;">
            <canvas id="radarChart"></canvas>
        </div>
    </div>
</div>

<!-- Learning Recommendations -->
<h5 class="font-weight-bold mb-3 text-primary"><i class="fas fa-route me-2"></i>Rekomendasi Strategi Pembelajaran</h5>
<div class="row g-3 mb-4">
    @if($strategies->count() > 0)
        @foreach($strategies as $strategy)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 5px solid #2563eb !important;">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-3 bg-white text-primary rounded-3 shadow-sm"><i class="fas fa-lightbulb fa-2x"></i></div>
                            <div>
                                <h5 class="card-title font-weight-bold mb-2">{{ $strategy->nama }}</h5>
                                <p class="card-text text-muted small mb-0" style="line-height: 1.5;">{{ $strategy->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12"><div class="alert alert-info"><i class="fas fa-info-circle me-2"></i> Tidak ada strategi pembelajaran yang direkomendasikan.</div></div>
    @endif
</div>

<h5 class="font-weight-bold mb-3 text-success"><i class="fas fa-book-reader me-2"></i>Rekomendasi Aktivitas & Materi Pengayaan</h5>
<div class="row g-3 mb-4">
    @if($materials->count() > 0)
        @foreach($materials as $material)
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 5px solid #10b981 !important;">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-3">
                            <div class="p-3 bg-white text-success rounded-3 shadow-sm"><i class="fas fa-graduation-cap fa-2x"></i></div>
                            <div>
                                <h5 class="card-title font-weight-bold mb-2">{{ $material->nama }}</h5>
                                <p class="card-text text-muted small mb-0" style="line-height: 1.5;">{{ $material->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12"><div class="alert alert-info"><i class="fas fa-info-circle me-2"></i> Tidak ada materi pengayaan yang direkomendasikan.</div></div>
    @endif
</div>

<div class="d-flex flex-wrap gap-2 mt-4 no-print">
    @php
        $pdfRoute = '#';
        if (Auth::user()->isAdmin()) {
            $pdfRoute = route('admin.reports.single_pdf', $classification->id);
        } elseif (Auth::user()->isTeacher()) {
            $pdfRoute = route('teacher.reports.single_pdf', $classification->id);
        } elseif (Auth::user()->isStudent()) {
            $pdfRoute = route('student.reports.single_pdf', $classification->id);
        }
    @endphp
    @if($pdfRoute !== '#')
        <a href="{{ $pdfRoute }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Download Laporan PDF
        </a>
    @endif
    <button type="button" onclick="window.print()" class="btn btn-outline-dark">
        <i class="fas fa-print me-1"></i> Cetak Halaman
    </button>
    @if(Auth::user()->isTeacher())
        <a href="{{ route('teacher.classifications.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar</a>
    @elseif(Auth::user()->isStudent())
        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    @else
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
    @endif
</div>
@endsection

@push('scripts')
<script>
const radarCtx = document.getElementById('radarChart').getContext('2d');
new Chart(radarCtx, {
    type: 'radar',
    data: {
        labels: ['Decomposition', 'Pattern Recognition', 'Abstraction', 'Algorithmic Thinking'],
        datasets: [{
            label: 'Skor CT',
            data: [
                {{ $classification->ctScore->decomposition ?? 0 }},
                {{ $classification->ctScore->pattern_recognition ?? 0 }},
                {{ $classification->ctScore->abstraction ?? 0 }},
                {{ $classification->ctScore->algorithmic_thinking ?? 0 }}
            ],
            backgroundColor: 'rgba(37, 99, 235, 0.15)',
            borderColor: '#2563EB',
            borderWidth: 2,
            pointBackgroundColor: '#2563EB',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            r: {
                beginAtZero: true,
                max: 100,
                ticks: { stepSize: 20 }
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>
@endpush
