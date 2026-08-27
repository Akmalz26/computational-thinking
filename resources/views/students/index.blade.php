@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('breadcrumb')
    <li class="breadcrumb-item active">Data Siswa</li>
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
    .badge-belum {
        background: #f1f5f9;
        color: #64748b;
        padding: 4px 10px;
        border-radius: 50px;
        font-weight: 600;
        font-size: .78rem;
        border: 1px solid #cbd5e1;
    }
    @media print {
        .main-header, .main-sidebar, .main-footer, .breadcrumb, .content-header,
        .filter-card, .btn, .pagination, .selection-bar, .no-print, th:first-child, td:first-child, th:last-child, td:last-child {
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
    <h3 class="fw-bold mb-1">DAFTAR DATA SISWA & STATUS KOMPUTASIONAL</h3>
    <p class="text-muted small mb-0">CT Learning Recommendation System (CT-LRS) — Dicetak pada: {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
    @if(!empty($kelas) || !empty($jurusan) || !empty($kategori))
        <p class="small text-muted mb-0">Filter: Kelas: {{ $kelas ?: 'Semua' }} | Jurusan: {{ $jurusan ?: 'Semua' }} | Kategori: {{ $kategori ?: 'Semua' }}</p>
    @endif
</div>

<!-- Filter Card -->
<div class="card mb-3 filter-card">
    <div class="card-body p-3">
        <form method="GET" action="{{ route($rolePrefix . '.students.index') }}" id="filterForm">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-search me-1"></i>Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari NIS / Nama siswa..." value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-chalkboard me-1"></i>Kelas</label>
                    <select name="kelas" class="form-select form-select-sm">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c }}" {{ ($kelas ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-graduation-cap me-1"></i>Jurusan</label>
                    <select name="jurusan" class="form-select form-select-sm">
                        <option value="">Semua Jurusan</option>
                        @foreach($majors as $m)
                            <option value="{{ $m }}" {{ ($jurusan ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1"><i class="fas fa-brain me-1"></i>Kategori CT</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <option value="Tinggi" {{ ($kategori ?? '') === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="Sedang" {{ ($kategori ?? '') === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="Rendah" {{ ($kategori ?? '') === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="belum" {{ ($kategori ?? '') === 'belum' ? 'selected' : '' }}>Belum Dinilai</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    @if(!empty($search) || !empty($kelas) || !empty($jurusan) || !empty($kategori))
                        <a href="{{ route($rolePrefix . '.students.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Main Table Card -->
<div class="card">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h5 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-primary me-2"></i>Daftar Siswa</h5>
            <small class="text-muted">Total {{ $students->total() }} siswa ditemukan</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <!-- Direct Print Button -->
            <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm">
                <i class="fas fa-print me-1"></i> Cetak Dokumen
            </button>
            <!-- Export PDF Button -->
            <button type="button" onclick="exportData('pdf')" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-file-pdf me-1"></i> Download PDF
            </button>
            <!-- Export Excel Button -->
            <button type="button" onclick="exportData('excel')" class="btn btn-outline-success btn-sm">
                <i class="fas fa-file-excel me-1"></i> Download Excel
            </button>
            <!-- Add Student Button -->
            <a href="{{ route($rolePrefix . '.students.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Siswa
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="studentsTable">
                <thead class="table-light">
                    <tr>
                        <th width="40" class="text-center">
                            <input type="checkbox" id="selectAll" class="form-check-input" title="Pilih Semua">
                        </th>
                        <th width="50" class="text-center">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Status / Kategori CT</th>
                        <th>Skor CT (Rerata)</th>
                        <th width="140" class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($students as $i => $s)
                    @php
                        $cls = $s->latestClassification;
                        $score = $s->latestScore;
                        $avg = $score ? ($score->decomposition + $score->pattern_recognition + $score->abstraction + $score->algorithmic_thinking) / 4.0 : null;
                    @endphp
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input student-checkbox" value="{{ $s->id }}">
                        </td>
                        <td class="text-center">{{ $students->firstItem() + $i }}</td>
                        <td><strong>{{ $s->nis }}</strong></td>
                        <td class="fw-bold">{{ $s->nama }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $s->kelas }}</span></td>
                        <td>{{ $s->jurusan }}</td>
                        <td>
                            @if($cls)
                                <span class="badge badge-{{ strtolower($cls->kategori) }}">
                                    {{ $cls->kategori }} ({{ round($cls->confidence * 100, 1) }}%)
                                </span>
                            @else
                                <span class="badge badge-belum">Belum Dinilai</span>
                            @endif
                        </td>
                        <td>
                            @if($avg !== null)
                                <strong>{{ number_format($avg, 1) }}</strong> <span class="text-muted small">/ 100</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="text-center no-print">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route($rolePrefix . '.students.show', $s->id) }}" class="btn btn-outline-info" title="Detail Siswa">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route($rolePrefix . '.students.edit', $s->id) }}" class="btn btn-outline-warning" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route($rolePrefix . '.students.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Hapus Siswa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="fas fa-user-slash fa-3x mb-3 text-secondary d-block"></i>
                            <p class="mb-0">Tidak ada data siswa yang sesuai dengan kriteria pencarian/filter.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Menampilkan {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} data
            </small>
            <div>
                {{ $students->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Floating Selection Bar for Checkbox Bulk Actions -->
<div id="selectionBar" class="selection-bar d-none">
    <div>
        <i class="fas fa-check-circle text-success me-1"></i>
        <strong id="selectedCount">0</strong> siswa dipilih
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="exportSelected('pdf')" class="btn btn-danger btn-sm rounded-pill px-3">
            <i class="fas fa-file-pdf me-1"></i> Unduh PDF Terpilih
        </button>
        <button type="button" onclick="exportSelected('excel')" class="btn btn-success btn-sm rounded-pill px-3">
            <i class="fas fa-file-excel me-1"></i> Unduh Excel Terpilih
        </button>
        <button type="button" onclick="bulkDeleteSelected()" class="btn btn-outline-light btn-sm rounded-pill px-3">
            <i class="fas fa-trash me-1"></i> Hapus Terpilih
        </button>
    </div>
</div>

<!-- Hidden form for bulk delete -->
<form id="bulkDeleteForm" method="POST" action="{{ route($rolePrefix . '.students.bulk_delete') }}" class="d-none">
    @csrf
    <div id="bulkDeleteInputs"></div>
</form>
@endsection

@push('scripts')
<script>
$(function(){
    const selectAll = $('#selectAll');
    const checkboxes = $('.student-checkbox');
    const selectionBar = $('#selectionBar');
    const selectedCount = $('#selectedCount');

    function updateSelection() {
        const checked = $('.student-checkbox:checked');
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

function getActiveFilterParams() {
    const params = new URLSearchParams();
    const search = $('input[name="search"]').val();
    const kelas = $('select[name="kelas"]').val();
    const jurusan = $('select[name="jurusan"]').val();
    const kategori = $('select[name="kategori"]').val();

    if (search) params.append('search', search);
    if (kelas) params.append('kelas', kelas);
    if (jurusan) params.append('jurusan', jurusan);
    if (kategori) params.append('kategori', kategori);

    return params;
}

function exportData(type) {
    const prefix = '{{ $rolePrefix }}';
    const params = getActiveFilterParams();
    let url = '';

    if (type === 'pdf') {
        url = '{{ route($rolePrefix . ".students.pdf") }}?' + params.toString();
    } else {
        url = '{{ route($rolePrefix . ".students.excel") }}?' + params.toString();
    }

    window.open(url, '_blank');
}

function exportSelected(type) {
    const prefix = '{{ $rolePrefix }}';
    const selectedIds = [];
    $('.student-checkbox:checked').each(function(){
        selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
        alert('Pilih setidaknya satu data siswa.');
        return;
    }

    const params = new URLSearchParams();
    params.append('ids', selectedIds.join(','));

    let url = '';
    if (type === 'pdf') {
        url = '{{ route($rolePrefix . ".students.pdf") }}?' + params.toString();
    } else {
        url = '{{ route($rolePrefix . ".students.excel") }}?' + params.toString();
    }

    window.open(url, '_blank');
}

function bulkDeleteSelected() {
    const selectedIds = [];
    $('.student-checkbox:checked').each(function(){
        selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
        alert('Pilih setidaknya satu data siswa yang ingin dihapus.');
        return;
    }

    if (confirm('Apakah Anda yakin ingin menghapus ' + selectedIds.length + ' data siswa yang dipilih?')) {
        const container = $('#bulkDeleteInputs');
        container.empty();
        selectedIds.forEach(id => {
            container.append('<input type="hidden" name="ids[]" value="' + id + '">');
        });
        $('#bulkDeleteForm').submit();
    }
}
</script>
@endpush
