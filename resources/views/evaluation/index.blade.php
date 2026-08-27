@extends('layouts.app')
@section('title', 'Evaluasi Model')
@section('page-title', 'Evaluasi Kinerja Model Naive Bayes')
@section('breadcrumb')
    <li class="breadcrumb-item active">Evaluasi Model</li>
@endsection

@section('content')
@if(!$evaluation)
    <div class="card card-warning card-outline mb-4">
        <div class="card-body text-center p-5">
            <i class="fas fa-chart-bar fa-4x text-warning mb-4"></i>
            <h4>Model Belum Tersedia / Belum Dilatih</h4>
            <p class="text-muted mb-4">Harap lakukan pelatihan model terlebih dahulu di menu Training Model.</p>
            <a href="{{ route('admin.training') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-cogs me-1"></i> Pergi ke Menu Training
            </a>
        </div>
    </div>
@else
    @php
        $rocData = $evaluation->roc_curve;
        $aucScore = $evaluation->auc_score ?? ($rocData['auc_weighted'] ?? $rocData['auc_macro'] ?? 1.0);
        $rocClasses = $rocData['classes'] ?? [];
    @endphp

    <!-- Metrics Cards (5 Cards) -->
    <div class="row g-3 mb-4">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card" style="border-left-color: #2563EB;">
                <div class="stat-label">Accuracy</div>
                <div class="stat-value text-primary">{{ number_format($evaluation->accuracy * 100, 2) }}%</div>
                <small class="text-muted small d-block mt-1">Akurasi total</small>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card" style="border-left-color: #10B981;">
                <div class="stat-label">Precision</div>
                <div class="stat-value text-success">{{ number_format($evaluation->precision_score * 100, 2) }}%</div>
                <small class="text-muted small d-block mt-1">Presisi terbobot</small>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card" style="border-left-color: #3B82F6;">
                <div class="stat-label">Recall</div>
                <div class="stat-value text-info">{{ number_format($evaluation->recall * 100, 2) }}%</div>
                <small class="text-muted small d-block mt-1">Recall terbobot</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-sm-6">
            <div class="stat-card" style="border-left-color: #F59E0B;">
                <div class="stat-label">F1-Score</div>
                <div class="stat-value text-warning">{{ number_format($evaluation->f1_score * 100, 2) }}%</div>
                <small class="text-muted small d-block mt-1">Harmonic mean P & R</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-sm-12">
            <div class="stat-card" style="border-left-color: #8B5CF6;">
                <div class="stat-label">AUC (Area Under Curve)</div>
                <div class="stat-value" style="color: #8B5CF6;">{{ number_format($aucScore, 3) }} <span class="fs-6 text-muted">({{ number_format($aucScore * 100, 1) }}%)</span></div>
                <small class="text-muted small d-block mt-1">Kemampuan diskriminasi kelas</small>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- Confusion Matrix Card -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0"><i class="fas fa-th me-2 text-primary"></i>Confusion Matrix</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        Confusion matrix membandingkan label aktual kelas uji (baris) dengan label hasil prediksi model Naive Bayes (kolom).
                    </p>
                    
                    @php
                        $matrix = $evaluation->confusion_matrix;
                        $classes = ['Rendah', 'Sedang', 'Tinggi'];
                    @endphp

                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle mb-0">
                            <thead>
                                <tr>
                                    <th rowspan="2" colspan="2" class="bg-light">Aktual \ Prediksi</th>
                                    <th colspan="3" class="bg-light text-primary">Prediksi Model</th>
                                </tr>
                                <tr>
                                    @foreach($classes as $c)
                                        <th class="bg-light">{{ $c }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classes as $i => $actualClass)
                                    <tr>
                                        @if($i == 0)
                                            <th rowspan="3" class="bg-light text-success text-center align-middle" style="writing-mode: vertical-lr; transform: rotate(180deg); width: 30px;">Aktual</th>
                                        @endif
                                        <th class="bg-light">{{ $actualClass }}</th>
                                        @foreach($classes as $j => $predClass)
                                            @php
                                                $val = $matrix[$i][$j] ?? 0;
                                                $isDiagonal = ($i === $j);
                                                $bgClass = '';
                                                if ($isDiagonal) {
                                                    $bgClass = $val > 0 ? 'bg-success bg-opacity-25 font-weight-bold text-success' : 'bg-light';
                                                } else {
                                                    $bgClass = $val > 0 ? 'bg-danger bg-opacity-10 text-danger' : '';
                                                }
                                            @endphp
                                            <td class="{{ $bgClass }} py-3" style="font-size: 1.25rem;">
                                                {{ $val }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrics Chart Card -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Grafik Metrik Kinerja</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="width: 100%; height: 260px;">
                        <canvas id="metricsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROC Curve & AUC Analysis Card -->
    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-bezier-curve me-2 text-primary"></i>Kurva ROC & Analisis AUC (Receiver Operating Characteristic)
            </h5>
            <span class="badge bg-primary fs-6">Multi-Class One-vs-Rest (OvR)</span>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- ROC Chart Column -->
                <div class="col-lg-7 col-xl-8">
                    <div class="p-2 border rounded bg-white" style="position: relative; height: 380px; width: 100%;">
                        <canvas id="rocChart"></canvas>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i><strong>Keterangan Kurva:</strong> Kurva ROC memplot <em>True Positive Rate</em> (Sensitivitas) terhadap <em>False Positive Rate</em> (1 - Spesifisitas). Semakin kurva mendekati sudut kiri atas (AUC = 1.0), semakin sempurna kemampuan model dalam membedakan kategori CT.
                    </small>
                </div>

                <!-- AUC Summary Column -->
                <div class="col-lg-5 col-xl-4">
                    <h6 class="font-weight-bold mb-3"><i class="fas fa-award text-warning me-2"></i>Skor AUC Per-Kategori</h6>
                    <div class="list-group list-group-flush mb-4 border rounded">
                        @foreach(['Rendah' => '#ef4444', 'Sedang' => '#f59e0b', 'Tinggi' => '#10b981'] as $cKey => $cColor)
                            @php
                                $cAuc = $rocClasses[$cKey]['auc'] ?? ($rocClasses[strtolower($cKey)]['auc'] ?? $aucScore);
                                $grade = $cAuc >= 0.9 ? 'Sangat Baik' : ($cAuc >= 0.8 ? 'Baik' : ($cAuc >= 0.7 ? 'Cukup' : 'Kurang'));
                                $badgeClass = $cAuc >= 0.9 ? 'bg-success' : ($cAuc >= 0.8 ? 'bg-primary' : 'bg-warning text-dark');
                            @endphp
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge rounded-pill me-2" style="background-color: {{ $cColor }}; color: #fff;">{{ $cKey }}</span>
                                    <small class="text-muted">{{ $grade }}</small>
                                </div>
                                <span class="badge {{ $badgeClass }} fs-6">{{ number_format($cAuc, 3) }}</span>
                            </div>
                        @endforeach
                        @if(isset($rocData['macro']['auc']))
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-light">
                                <div>
                                    <strong>Macro-Average AUC</strong>
                                    <small class="d-block text-muted">Rata-rata tanpa bobot</small>
                                </div>
                                <span class="badge bg-dark fs-6">{{ number_format($rocData['macro']['auc'], 3) }}</span>
                            </div>
                        @endif
                        <div class="list-group-item d-flex justify-content-between align-items-center bg-light font-weight-bold">
                            <div>
                                <strong style="color: #8B5CF6;">Overall Weighted AUC</strong>
                                <small class="d-block text-muted">Rata-rata terbobot kelas</small>
                            </div>
                            <span class="badge fs-6" style="background-color: #8B5CF6;">{{ number_format($aucScore, 3) }}</span>
                        </div>
                    </div>

                    <!-- Interpretasi Nilai AUC -->
                    <h6 class="font-weight-bold mb-2"><i class="fas fa-book-open text-primary me-2"></i>Panduan Standar Nilai AUC</h6>
                    <table class="table table-sm table-bordered text-center small mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Rentang AUC</th>
                                <th>Klasifikasi Kinerja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="{{ $aucScore >= 0.90 ? 'table-success font-weight-bold' : '' }}">
                                <td>0.90 – 1.00</td>
                                <td><span class="badge bg-success">Sangat Baik (Excellent)</span></td>
                            </tr>
                            <tr class="{{ ($aucScore >= 0.80 && $aucScore < 0.90) ? 'table-primary font-weight-bold' : '' }}">
                                <td>0.80 – 0.90</td>
                                <td><span class="badge bg-primary">Baik (Good)</span></td>
                            </tr>
                            <tr class="{{ ($aucScore >= 0.70 && $aucScore < 0.80) ? 'table-warning font-weight-bold' : '' }}">
                                <td>0.70 – 0.80</td>
                                <td><span class="badge bg-warning text-dark">Cukup (Fair)</span></td>
                            </tr>
                            <tr class="{{ ($aucScore >= 0.60 && $aucScore < 0.70) ? 'table-danger font-weight-bold' : '' }}">
                                <td>0.60 – 0.70</td>
                                <td><span class="badge bg-danger">Buruk (Poor)</span></td>
                            </tr>
                            <tr class="{{ $aucScore < 0.60 ? 'table-secondary font-weight-bold' : '' }}">
                                <td>&lt; 0.60</td>
                                <td><span class="badge bg-secondary">Gagal (Fail)</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Per-class Classification Report Card -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0"><i class="fas fa-align-left me-2 text-primary"></i>Laporan Per-Kelas (Classification Report)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr class="bg-light">
                            <th>Kategori CT</th>
                            <th>Precision</th>
                            <th>Recall</th>
                            <th>F1-Score</th>
                            <th>ROC-AUC Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $report = $evaluation->classification_report;
                        @endphp
                        @if(is_array($report))
                            @foreach(['Rendah', 'Sedang', 'Tinggi'] as $classKey)
                                @if(isset($report[$classKey]) || isset($report[strtolower($classKey)]))
                                    @php
                                        $classData = $report[$classKey] ?? $report[strtolower($classKey)];
                                        $cAuc = $classData['auc'] ?? ($rocClasses[$classKey]['auc'] ?? ($rocClasses[strtolower($classKey)]['auc'] ?? $aucScore));
                                    @endphp
                                    <tr>
                                        <td>
                                            @if($classKey == 'Tinggi')
                                                <span class="badge-tinggi">Tinggi</span>
                                            @elseif($classKey == 'Sedang')
                                                <span class="badge-sedang">Sedang</span>
                                            @else
                                                <span class="badge-rendah">Rendah</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format(($classData['precision'] ?? 0) * 100, 2) }}%</td>
                                        <td>{{ number_format(($classData['recall'] ?? 0) * 100, 2) }}%</td>
                                        <td>{{ number_format(($classData['f1_score'] ?? $classData['f1-score'] ?? 0) * 100, 2) }}%</td>
                                        <td><span class="badge bg-secondary font-monospace">{{ number_format($cAuc, 3) }}</span></td>
                                    </tr>
                                @endif
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Laporan per-kelas tidak tersedia.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-muted small bg-light">
            <strong>Informasi Dataset:</strong> 
            Total: {{ $evaluation->dataset_size }} data | 
            Training (80%): {{ $evaluation->training_size }} data | 
            Testing (20%): {{ $evaluation->testing_size }} data
        </div>
    </div>

    <!-- Riwayat Evaluasi Model -->
    @if(isset($history) && count($history) > 0)
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0"><i class="fas fa-history me-2 text-primary"></i>Riwayat Pelatihan & Evaluasi Model</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>#</th>
                            <th>Tanggal Pelatihan</th>
                            <th>Akurasi</th>
                            <th>Precision</th>
                            <th>Recall</th>
                            <th>F1-Score</th>
                            <th>AUC Score</th>
                            <th>Total Data</th>
                            <th>Dilatih Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $index => $item)
                            <tr class="{{ $item->id === $evaluation->id ? 'table-primary font-weight-bold' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->trained_at ? $item->trained_at->format('d M Y, H:i') . ' WIB' : ($item->created_at ? $item->created_at->format('d M Y, H:i') . ' WIB' : '-') }}</td>
                                <td><span class="badge bg-primary">{{ number_format($item->accuracy * 100, 2) }}%</span></td>
                                <td>{{ number_format($item->precision_score * 100, 2) }}%</td>
                                <td>{{ number_format($item->recall * 100, 2) }}%</td>
                                <td>{{ number_format($item->f1_score * 100, 2) }}%</td>
                                <td><span class="badge bg-purple text-white" style="background-color:#8B5CF6;">{{ number_format($item->auc_score ?? 1.0, 3) }}</span></td>
                                <td>{{ number_format($item->dataset_size) }} data</td>
                                <td>{{ $item->trainer->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
@endif
@endsection

@push('scripts')
@if($evaluation)
<script>
$(document).ready(function() {
    // 1. Grafik Metrik Kinerja (Bar Chart)
    const ctxMetrics = document.getElementById('metricsChart').getContext('2d');
    const aucVal = {{ ($aucScore ?? 1.0) * 100 }};
    new Chart(ctxMetrics, {
        type: 'bar',
        data: {
            labels: ['Accuracy', 'Precision', 'Recall', 'F1-Score', 'AUC Score'],
            datasets: [{
                label: 'Nilai Metrik %',
                data: [
                    {{ $evaluation->accuracy * 100 }},
                    {{ $evaluation->precision_score * 100 }},
                    {{ $evaluation->recall * 100 }},
                    {{ $evaluation->f1_score * 100 }},
                    aucVal
                ],
                backgroundColor: [
                    'rgba(37, 99, 235, 0.75)',
                    'rgba(16, 185, 129, 0.75)',
                    'rgba(59, 130, 246, 0.75)',
                    'rgba(245, 158, 11, 0.75)',
                    'rgba(139, 92, 246, 0.75)'
                ],
                borderColor: [
                    '#2563EB',
                    '#10B981',
                    '#3B82F6',
                    '#F59E0B',
                    '#8B5CF6'
                ],
                borderWidth: 1.5,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) { return value + "%" }
                    }
                }
            }
        }
    });

    // 2. Kurva ROC Interaktif (Line Chart)
    const rocData = @json($evaluation->roc_curve ?? null);
    if (rocData && document.getElementById('rocChart')) {
        const datasets = [];
        const colors = {
            'Rendah': { border: '#ef4444', bg: 'rgba(239, 68, 68, 0.1)' },
            'Sedang': { border: '#f59e0b', bg: 'rgba(245, 158, 11, 0.1)' },
            'Tinggi': { border: '#10b981', bg: 'rgba(16, 185, 129, 0.1)' }
        };

        if (rocData.classes) {
            Object.keys(rocData.classes).forEach(cls => {
                const classInfo = rocData.classes[cls];
                const color = colors[cls] || { border: '#6366f1', bg: 'rgba(99, 102, 241, 0.1)' };
                const points = [];
                
                if (Array.isArray(classInfo.fpr) && Array.isArray(classInfo.tpr)) {
                    for (let i = 0; i < classInfo.fpr.length; i++) {
                        points.push({
                            x: classInfo.fpr[i],
                            y: classInfo.tpr[i]
                        });
                    }
                }

                datasets.push({
                    label: `Kelas ${cls} (AUC = ${Number(classInfo.auc).toFixed(3)})`,
                    data: points,
                    borderColor: color.border,
                    backgroundColor: color.bg,
                    borderWidth: 2.5,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    fill: false,
                    tension: 0.05
                });
            });
        }

        if (rocData.macro && Array.isArray(rocData.macro.fpr) && Array.isArray(rocData.macro.tpr)) {
            const macroPoints = [];
            for (let i = 0; i < rocData.macro.fpr.length; i++) {
                macroPoints.push({
                    x: rocData.macro.fpr[i],
                    y: rocData.macro.tpr[i]
                });
            }

            datasets.push({
                label: `Macro-Average (AUC = ${Number(rocData.macro.auc).toFixed(3)})`,
                data: macroPoints,
                borderColor: '#2563eb',
                borderWidth: 2,
                borderDash: [6, 4],
                pointRadius: 2,
                pointHoverRadius: 5,
                fill: false,
                tension: 0.05
            });
        }

        // Garis Baseline (Random Guess Diagonal)
        datasets.push({
            label: 'Random Chance (AUC = 0.500)',
            data: [{ x: 0, y: 0 }, { x: 1, y: 1 }],
            borderColor: '#94a3b8',
            borderWidth: 1.5,
            borderDash: [4, 4],
            pointRadius: 0,
            fill: false
        });

        const ctxRoc = document.getElementById('rocChart').getContext('2d');
        new Chart(ctxRoc, {
            type: 'line',
            data: { datasets: datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'nearest',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 14,
                            padding: 12,
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: FPR = ${context.parsed.x.toFixed(3)}, TPR = ${context.parsed.y.toFixed(3)}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        type: 'linear',
                        min: 0,
                        max: 1.0,
                        title: {
                            display: true,
                            text: 'False Positive Rate (1 - Specificity)',
                            font: { weight: 'bold' }
                        },
                        ticks: {
                            stepSize: 0.2,
                            callback: function(val) { return val.toFixed(1); }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    y: {
                        type: 'linear',
                        min: 0,
                        max: 1.0,
                        title: {
                            display: true,
                            text: 'True Positive Rate (Sensitivity / Recall)',
                            font: { weight: 'bold' }
                        },
                        ticks: {
                            stepSize: 0.2,
                            callback: function(val) { return val.toFixed(1); }
                        },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });
    }
});
</script>
@endif
@endpush
