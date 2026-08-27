@extends('layouts.app')
@section('title', 'Hasil Klasifikasi')
@section('page-title', 'Hasil Klasifikasi Computational Thinking')
@section('breadcrumb')
    <li class="breadcrumb-item active">Hasil Klasifikasi</li>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-project-diagram me-2 text-primary"></i>Riwayat Hasil Klasifikasi Siswa</h5>
        <div>
            <a href="{{ route('teacher.ct-scores.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-magic me-1"></i> Mulai Klasifikasi
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($classifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Decomposition</th>
                            <th>Pattern Rec.</th>
                            <th>Abstraction</th>
                            <th>Algo. Thinking</th>
                            <th>Kategori CT</th>
                            <th>Confidence</th>
                            <th>Tanggal</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classifications as $index => $cls)
                            <tr>
                                <td>{{ ($classifications->currentPage() - 1) * $classifications->perPage() + $loop->iteration }}</td>
                                <td><span class="badge bg-secondary">{{ $cls->student->nis ?? '-' }}</span></td>
                                <td><strong>{{ $cls->student->nama ?? 'Siswa Terhapus' }}</strong></td>
                                <td>{{ $cls->student->kelas ?? '-' }}</td>
                                <td>{{ $cls->ctScore->decomposition ?? '-' }}</td>
                                <td>{{ $cls->ctScore->pattern_recognition ?? '-' }}</td>
                                <td>{{ $cls->ctScore->abstraction ?? '-' }}</td>
                                <td>{{ $cls->ctScore->algorithmic_thinking ?? '-' }}</td>
                                <td>
                                    @if(strtolower($cls->kategori) === 'tinggi')
                                        <span class="badge-tinggi">Tinggi</span>
                                    @elseif(strtolower($cls->kategori) === 'sedang')
                                        <span class="badge-sedang">Sedang</span>
                                    @else
                                        <span class="badge-rendah">Rendah</span>
                                    @endif
                                </td>
                                <td>{{ number_format($cls->confidence * 100, 2) }}%</td>
                                <td>{{ $cls->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('teacher.classifications.show', $cls->id) }}" class="btn btn-info btn-xs btn-sm" title="Lihat Detail">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('teacher.reports.single_pdf', $cls->id) }}" class="btn btn-outline-danger btn-xs btn-sm" title="Unduh PDF Laporan" target="_blank">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                <div class="small text-muted">
                    Menampilkan {{ $classifications->firstItem() }} - {{ $classifications->lastItem() }} dari {{ $classifications->total() }} data
                </div>
                <div>
                    {{ $classifications->links() }}
                </div>
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-folder-open fa-3x mb-3 d-block text-secondary"></i>
                <h5>Belum ada data klasifikasi</h5>
                <p class="mb-3">Silakan masukkan nilai CT untuk siswa terlebih dahulu.</p>
                <a href="{{ route('teacher.ct-scores.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Input Nilai & Klasifikasikan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
