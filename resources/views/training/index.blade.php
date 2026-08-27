@extends('layouts.app')
@section('title', 'Training Model')
@section('page-title', 'Training Model Naive Bayes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Training Model</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <!-- Training Summary Card -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0"><i class="fas fa-microchip me-2 text-primary"></i>Status Model Naive Bayes</h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <ul class="list-group list-group-unbordered mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <b>Jumlah Data Latih (Dataset)</b>
                            <span class="badge bg-primary fs-6">{{ number_format($datasetCount) }} data</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <b>Status Pelatihan Model</b>
                            @if($latestEval)
                                <span class="badge bg-success fs-6"><i class="fas fa-check-circle me-1"></i>Telah Dilatih</span>
                            @else
                                <span class="badge bg-warning fs-6 text-dark"><i class="fas fa-exclamation-triangle me-1"></i>Belum Dilatih</span>
                            @endif
                        </li>
                        @if($latestEval)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <b>Pelatihan Terakhir</b>
                                <span class="font-weight-bold">{{ $latestEval->trained_at ? $latestEval->trained_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <b>Dilatih Oleh</b>
                                <span>{{ $latestEval->trainer->name ?? '-' }}</span>
                            </li>
                        @endif
                    </ul>
                </div>

                <div>
                    @if($datasetCount == 0)
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle me-2"></i><strong>Peringatan:</strong> Tidak ada data di dalam dataset. Harap import dataset terlebih dahulu sebelum memulai proses pelatihan model.
                        </div>
                    @endif

                    <form action="{{ route('admin.training.train') }}" method="POST" id="trainingForm">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-2 font-weight-bold" {{ $datasetCount == 0 ? 'disabled' : '' }} id="btnTrain">
                            <i class="fas fa-cog me-1" id="iconTrain"></i> <span id="textTrain">Mulai Latih / Train Model</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Summary (Trained Metrics) -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2 text-success"></i>Metrik Kinerja Terakhir</h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($latestEval)
                    @php
                        $aucScore = $latestEval->auc_score ?? ($latestEval->roc_curve['auc_weighted'] ?? ($latestEval->roc_curve['auc_macro'] ?? 1.0));
                    @endphp
                    <div class="row text-center g-2 mb-3">
                        <div class="col-4">
                            <div class="p-2 border rounded shadow-sm">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Accuracy</small>
                                <span class="fs-4 text-success font-weight-bold">{{ number_format($latestEval->accuracy * 100, 1) }}%</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded shadow-sm">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Precision</small>
                                <span class="fs-4 text-primary font-weight-bold">{{ number_format($latestEval->precision_score * 100, 1) }}%</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded shadow-sm">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Recall</small>
                                <span class="fs-4 text-info font-weight-bold">{{ number_format($latestEval->recall * 100, 1) }}%</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded shadow-sm">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">F1-Score</small>
                                <span class="fs-4 text-warning font-weight-bold">{{ number_format($latestEval->f1_score * 100, 1) }}%</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded shadow-sm">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">ROC-AUC</small>
                                <span class="fs-4 font-weight-bold" style="color: #8B5CF6;">{{ number_format($aucScore, 3) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.evaluation') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-chart-line me-1"></i> Lihat Evaluasi Lengkap, Confusion Matrix & Kurva ROC
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted p-4">
                        <i class="fas fa-chart-bar fa-3x mb-3 text-secondary"></i>
                        <h5>Belum Ada Metrik Kinerja</h5>
                        <p class="mb-0">Metrik evaluasi model (Akurasi, Presisi, dll.) akan dihitung dan ditampilkan di sini setelah Anda melatih model Naive Bayes.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#trainingForm').on('submit', function() {
        const btn = $('#btnTrain');
        const icon = $('#iconTrain');
        const text = $('#textTrain');
        
        btn.prop('disabled', true);
        icon.removeClass('fa-cog').addClass('fa-spinner fa-spin');
        text.text('Sedang Melatih Model, Mohon Tunggu...');
    });
});
</script>
@endpush
