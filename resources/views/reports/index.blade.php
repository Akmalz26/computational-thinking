@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Hasil Klasifikasi CT')
@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@push('styles')
<style>
    .selection-bar {
        position: fixed;
        bottom: 25px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1050;
        background: #1e293b;
        color: #fff;
        padding: 12px 24px;
        border-radius: 50px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        gap: 15px;
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from { transform: translate(-50%, 50px); opacity: 0; }
        to { transform: translate(-50%, 0); opacity: 1; }
    }
    @media print {
        .main-header, .main-sidebar, .main-footer, .breadcrumb, .content-header,
        .filter-card, .kpi-row, .btn, .pagination, .selection-bar, .no-print, th:first-child, td:first-child, th:last-child, td:last-child {
            display: none !important;
        }
        .content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }
        .card {
            box-shadow: none !important;
            border: none !important;
        }
        .print-header {
            display: block !important;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
        }
    }
    .print-header {
        display: none;
    }
</style>
@endpush

@section('content')
@php
    $rolePrefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
@endphp

<!-- Print Header (visible only on browser print) -->
<div class="print-header">
    <h3 class="fw-bold mb-1">LAPORAN HASIL KLASIFIKASI COMPUTATIONAL THINKING</h3>
    <p class="text-muted small mb-0">CT Learning Recommendation System (CT-LRS) — Dicetak pada: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    @if(!empty($kelas) || !empty($jurusan) || !empty($kategori))
        <p class="small text-muted mb-0">Filter: Kelas: {{ $kelas ?: 'Semua' }} | Jurusan: {{ $jurusan ?: 'Semua' }} | Kategori: {{ $kategori ?: 'Semua' }}</p>
    @endif
</div>

<!-- KPI Summary Metric Cards -->
<div class="row g-3 mb-4 kpi-row">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card" style="border-left-color: #2563eb;">
            <div class="stat-label">Total Data Laporan</div>
            <div class="stat-value text-primary mt-2">{{ $totalCount }}</div>
            <small class="text-muted">Hasil asesmen terfilter</small>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card" style="border-left-color: #10b981;">
            <div class="stat-label">Kategori Tinggi</div>
            <div class="stat-value text-success mt-2">{{ $tinggiCount }}</div>
            <small class="text-muted">{{ $totalCount > 0 ? round(($tinggiCount / $totalCount) * 100, 1) : 0 }}% dari total</small>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card" style="border-left-color: #f59e0b;">
            <div class="stat-label">Kategori Sedang</div>
            <div class="stat-value text-warning mt-2">{{ $sedangCount }}</div>
            <small class="text-muted">{{ $totalCount > 0 ? round(($sedangCount / $totalCount) * 100, 1) : 0 }}% dari total</small>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card" style="border-left-color: #ef4444;">
            <div class="stat-label">Kategori Rendah</div>
            <div class="stat-value text-danger mt-2">{{ $rendahCount }}</div>
            <small class="text-muted">{{ $totalCount > 0 ? round(($rendahCount / $totalCount) * 100, 1) : 0 }}% dari total</small>
        </div>
    </div>
</div>

<!-- Dynamic Filter Card (No manual typing required) -->
<div class="card mb-4 filter-card">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-bold"><i class="fas fa-filter text-primary me-2"></i>Filter Laporan (Pilih Dari Daftar)</h6>
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route($rolePrefix . '.reports') }}" id="reportFilterForm">
            <div class="row g-3 align-items-end">
                <!-- Kelas Dropdown -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-chalkboard me-1"></i>Pilih Kelas</label>
                    <select name="kelas" id="filterKelas" class="form-select">
                        <option value="">-- Semua Kelas --</option>
                        @foreach($classes as $c)
                            <option value="{{ $c }}" {{ ($kelas ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jurusan Dropdown -->
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-graduation-cap me-1"></i>Pilih Jurusan</label>
                    <select name="jurusan" id="filterJurusan" class="form-select">
                        <option value="">-- Semua Jurusan --</option>
                        @foreach($majors as $m)
                            <option value="{{ $m }}" {{ ($jurusan ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kategori Dropdown -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-brain me-1"></i>Pilih Kategori CT</label>
                    <select name="kategori" id="filterKategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        <option value="Tinggi" {{ ($kategori ?? '') === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="Sedang" {{ ($kategori ?? '') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Rendah" {{ ($kategori ?? '') === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>

                <!-- Submit / Reset Buttons -->
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="fas fa-search me-1"></i> Terapkan
                    </button>
                    @if(!empty($kelas) || !empty($jurusan) || !empty($kategori))
                        <a href="{{ route($rolePrefix . '.reports') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Interactive Report Data Table Card -->
<div class="card mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold"><i class="fas fa-table text-primary me-2"></i>Pratinjau Data Laporan</h5>
            <small class="text-muted">Menampilkan hasil klasifikasi sesuai filter yang dipilih</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <!-- Direct Print Button -->
            <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-print me-1"></i> Cetak Laporan
            </button>
            <!-- Export PDF Button -->
            <button type="button" onclick="exportReport('pdf')" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf me-1"></i> Download PDF
            </button>
            <!-- Export Excel Button -->
            <button type="button" onclick="exportReport('excel')" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Download Excel
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        @if($classifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="reportsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="40" class="text-center">
                                <input type="checkbox" id="selectAllReports" class="form-check-input" title="Pilih Semua">
                            </th>
                            <th width="50" class="text-center">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th class="text-center">DEC</th>
                            <th class="text-center">PAT</th>
                            <th class="text-center">ABS</th>
                            <th class="text-center">ALG</th>
                            <th class="text-center">Kategori CT</th>
                            <th class="text-center">Confidence</th>
                            <th width="120" class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classifications as $i => $cls)
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input report-checkbox" value="{{ $cls->id }}">
                                </td>
                                <td class="text-center">{{ $classifications->firstItem() + $i }}</td>
                                <td><span class="badge bg-secondary">{{ $cls->student->nis ?? '-' }}</span></td>
                                <td class="fw-bold">{{ $cls->student->nama ?? 'Siswa Terhapus' }}</td>
                                <td>{{ $cls->student->kelas ?? '-' }}</td>
                                <td>{{ $cls->student->jurusan ?? '-' }}</td>
                                <td class="text-center">{{ $cls->ctScore->decomposition ?? '-' }}</td>
                                <td class="text-center">{{ $cls->ctScore->pattern_recognition ?? '-' }}</td>
                                <td class="text-center">{{ $cls->ctScore->abstraction ?? '-' }}</td>
                                <td class="text-center">{{ $cls->ctScore->algorithmic_thinking ?? '-' }}</td>
                                <td class="text-center">
                                    @if(strtolower($cls->kategori) === 'tinggi')
                                        <span class="badge-tinggi">Tinggi</span>
                                    @elseif(strtolower($cls->kategori) === 'sedang')
                                        <span class="badge-sedang">Sedang</span>
                                    @else
                                        <span class="badge-rendah">Rendah</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ number_format($cls->confidence * 100, 1) }}%</td>
                                <td class="text-center no-print">
                                    <div class="btn-group btn-group-sm">
                                        @if(Auth::user()->isTeacher())
                                            <a href="{{ route('teacher.classifications.show', $cls->id) }}" class="btn btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route($rolePrefix . '.reports.single_pdf', $cls->id) }}" class="btn btn-outline-danger" title="Download PDF Individu" target="_blank">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">
                    Menampilkan {{ $classifications->firstItem() ?? 0 }} - {{ $classifications->lastItem() ?? 0 }} dari {{ $classifications->total() }} data laporan
                </small>
                <div>
                    {{ $classifications->appends(request()->query())->links() }}
                </div>
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-folder-open fa-3x mb-3 d-block text-secondary"></i>
                <h5>Tidak ada data laporan</h5>
                <p class="mb-0">Tidak ditemukan hasil klasifikasi yang sesuai dengan kombinasi filter yang dipilih.</p>
            </div>
        @endif
    </div>
</div>

<!-- Floating Selection Bar for Checkbox Bulk Report Export -->
<div id="selectionBar" class="selection-bar d-none">
    <div>
        <i class="fas fa-check-circle text-success me-1"></i>
        <strong id="selectedCount">0</strong> data dipilih
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="exportSelectedReport('pdf')" class="btn btn-danger btn-sm rounded-pill px-3">
            <i class="fas fa-file-pdf me-1"></i> Unduh PDF Terpilih
        </button>
        <button type="button" onclick="exportSelectedReport('excel')" class="btn btn-success btn-sm rounded-pill px-3">
            <i class="fas fa-file-excel me-1"></i> Unduh Excel Terpilih
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    const selectAll = $('#selectAllReports');
    const checkboxes = $('.report-checkbox');
    const selectionBar = $('#selectionBar');
    const selectedCount = $('#selectedCount');

    function updateSelection() {
        const checked = $('.report-checkbox:checked');
        const count = checked.length;
        selectedCount.text(count);

        if (count > 0) {
            selectionBar.removeClass('d-none');
        } else {
            selectionBar.addClass('d-none');
        }

        selectAll.prop('checked', checkboxes.length > 0 && checked.length === checkboxes.length);
    }

    selectAll.on('change', function(){
        checkboxes.prop('checked', $(this).is(':checked'));
        updateSelection();
    });

    checkboxes.on('change', function(){
        updateSelection();
    });
});

function getActiveReportFilterParams() {
    const params = new URLSearchParams();
    const kelas = $('#filterKelas').val();
    const jurusan = $('#filterJurusan').val();
    const kategori = $('#filterKategori').val();

    if (kelas) params.append('kelas', kelas);
    if (jurusan) params.append('jurusan', jurusan);
    if (kategori) params.append('kategori', kategori);

    return params;
}

function exportReport(type) {
    const prefix = '{{ $rolePrefix }}';
    const params = getActiveReportFilterParams();
    let url = '';

    if (type === 'pdf') {
        url = '{{ route($rolePrefix . ".reports.pdf") }}?' + params.toString();
    } else {
        url = '{{ route($rolePrefix . ".reports.excel") }}?' + params.toString();
    }

    window.open(url, '_blank');
}

function exportSelectedReport(type) {
    const prefix = '{{ $rolePrefix }}';
    const selectedIds = [];
    $('.report-checkbox:checked').each(function(){
        selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
        alert('Pilih setidaknya satu data laporan.');
        return;
    }

    const params = new URLSearchParams();
    params.append('ids', selectedIds.join(','));

    let url = '';
    if (type === 'pdf') {
        url = '{{ route($rolePrefix . ".reports.pdf") }}?' + params.toString();
    } else {
        url = '{{ route($rolePrefix . ".reports.excel") }}?' + params.toString();
    }

    window.open(url, '_blank');
}
</script>
@endpush
