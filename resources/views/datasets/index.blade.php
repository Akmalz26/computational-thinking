@extends('layouts.app')
@section('title', 'Dataset')
@section('page-title', 'Manajemen Dataset')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dataset</li>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Data</div>
                    <div class="stat-value text-primary">{{ number_format($count) }}</div>
                </div>
                <div class="fs-1 text-primary-50"><i class="fas fa-database"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: var(--ct-tinggi);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Kategori Tinggi</div>
                    <div class="stat-value text-success">{{ number_format($distribution['Tinggi'] ?? 0) }}</div>
                </div>
                <div class="fs-1 text-success-50"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: var(--ct-sedang);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Kategori Sedang</div>
                    <div class="stat-value text-warning">{{ number_format($distribution['Sedang'] ?? 0) }}</div>
                </div>
                <div class="fs-1 text-warning-50"><i class="fas fa-exclamation-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color: var(--ct-rendah);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Kategori Rendah</div>
                    <div class="stat-value text-danger">{{ number_format($distribution['Rendah'] ?? 0) }}</div>
                </div>
                <div class="fs-1 text-danger-50"><i class="fas fa-times-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Import Form Card -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-upload me-2 text-primary"></i>Import Dataset</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.datasets.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="file" class="form-label font-weight-bold">File Dataset (CSV / XLSX)</label>
                        <input type="file" name="file" id="file" class="form-control" accept=".csv,.xlsx" required>
                        <div class="form-text">Pastikan file memiliki header kolom: <code>Decomposition</code>, <code>Pattern_Recognition</code>, <code>Abstraction</code>, <code>Algorithmic_Thinking</code>, <code>Label_CT</code>.</div>
                    </div>
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="truncate" id="truncate" value="1" checked>
                        <label class="form-check-label font-weight-bold" for="truncate">Hapus data lama sebelum import</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-file-import me-1"></i> Import Dataset
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Clear Dataset / Actions Card -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle me-2 text-danger"></i>Tindakan Bahaya</h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <p class="text-muted">
                        Menghapus seluruh dataset akan menghapus data latih untuk model Naive Bayes. Model yang telah dilatih sebelumnya tetap dapat memproses prediksi selama model.pkl tidak terpengaruh, namun Anda tidak akan bisa melakukan pelatihan ulang (re-train) model sampai dataset diunggah kembali.
                    </p>
                </div>
                <div>
                    <form action="{{ route('admin.datasets.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh data di dataset? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash-alt me-1"></i> Kosongkan Seluruh Dataset
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dataset Table Card -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0"><i class="fas fa-table me-2 text-primary"></i>Data Record Dataset</h5>
    </div>
    <div class="card-body p-0">
        @if($datasets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Siswa</th>
                            <th>Decomposition</th>
                            <th>Pattern Rec.</th>
                            <th>Abstraction</th>
                            <th>Algo. Thinking</th>
                            <th>Label CT</th>
                            <th>Sumber Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($datasets as $index => $data)
                            <tr>
                                <td>{{ ($datasets->currentPage() - 1) * $datasets->perPage() + $loop->iteration }}</td>
                                <td>{{ $data->nama_siswa ?? '-' }}</td>
                                <td>{{ $data->decomposition }}</td>
                                <td>{{ $data->pattern_recognition }}</td>
                                <td>{{ $data->abstraction }}</td>
                                <td>{{ $data->algorithmic_thinking }}</td>
                                <td>
                                    @if(strtolower($data->label_ct) === 'tinggi')
                                        <span class="badge-tinggi">Tinggi</span>
                                    @elseif(strtolower($data->label_ct) === 'sedang')
                                        <span class="badge-sedang">Sedang</span>
                                    @else
                                        <span class="badge-rendah">Rendah</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $data->source ?? 'Imported' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                <div class="small text-muted">
                    Menampilkan {{ $datasets->firstItem() }} - {{ $datasets->lastItem() }} dari {{ $datasets->total() }} data
                </div>
                <div>
                    {{ $datasets->links() }}
                </div>
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-folder-open fa-3x mb-3 d-block text-secondary"></i>
                <h5>Dataset Kosong</h5>
                <p>Silakan upload file dataset (CSV/XLSX) menggunakan form di atas.</p>
            </div>
        @endif
    </div>
</div>
@endsection
