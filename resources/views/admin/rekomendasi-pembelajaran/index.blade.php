@extends('layouts.app')
@section('title', 'Rekomendasi Pembelajaran')
@section('page-title', 'Rekomendasi Pembelajaran')
@section('breadcrumb')
    <li class="breadcrumb-item">Machine Learning</li>
    <li class="breadcrumb-item active">Rekomendasi Pembelajaran</li>
@endsection

@push('styles')
<style>
    .rekom-card-strategy { border-left: 4px solid #2563EB !important; background: linear-gradient(135deg,#EFF6FF,#DBEAFE); }
    .rekom-card-material  { border-left: 4px solid #10B981 !important; background: linear-gradient(135deg,#F0FDF4,#D1FAE5); }
    .cat-header-rendah { background: linear-gradient(135deg,#FEF2F2 0%,#FECACA 100%); }
    .cat-header-sedang { background: linear-gradient(135deg,#FFFBEB 0%,#FDE68A 100%); }
    .cat-header-tinggi { background: linear-gradient(135deg,#F0FDF4 0%,#A7F3D0 100%); }
    .cat-icon-circle { width:48px;height:48px;min-width:48px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.1); }
    .mini-icon-circle { width:32px;height:32px;min-width:32px;border-radius:50%;display:flex;align-items:center;justify-content:center; }
</style>
@endpush

@section('content')

@php
$categoryConfig = [
    'Rendah' => [
        'color'    => '#EF4444',
        'bg'       => '#FEF2F2',
        'lightbg'  => '#fee2e2',
        'badge'    => 'badge-rendah',
        'icon'     => 'fa-exclamation-triangle',
        'header'   => 'cat-header-rendah',
        'desc'     => 'Siswa memerlukan bimbingan dan pendampingan intensif dalam semua aspek Computational Thinking.',
    ],
    'Sedang' => [
        'color'    => '#D97706',
        'bg'       => '#FFFBEB',
        'lightbg'  => '#fef3c7',
        'badge'    => 'badge-sedang',
        'icon'     => 'fa-minus-circle',
        'header'   => 'cat-header-sedang',
        'desc'     => 'Siswa sudah memiliki dasar CT yang cukup, namun perlu penguatan dan latihan yang lebih konsisten.',
    ],
    'Tinggi' => [
        'color'    => '#059669',
        'bg'       => '#F0FDF4',
        'lightbg'  => '#d1fae5',
        'badge'    => 'badge-tinggi',
        'icon'     => 'fa-check-circle',
        'header'   => 'cat-header-tinggi',
        'desc'     => 'Siswa telah menguasai CT dengan baik. Berikan tantangan dan pengayaan untuk mengoptimalkan potensi.',
    ],
];
@endphp

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Data Dataset</div>
                    <div class="stat-value text-primary">{{ number_format($total) }}</div>
                    <small class="text-muted">3 kategori CT</small>
                </div>
                <div class="fs-1 text-primary" style="opacity:.2;"><i class="fas fa-database"></i></div>
            </div>
        </div>
    </div>
    @foreach(['Rendah','Sedang','Tinggi'] as $kat)
    @php $cfg = $categoryConfig[$kat]; @endphp
    <div class="col-md-3">
        <div class="stat-card" style="border-left-color:{{ $cfg['color'] }};">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Kategori {{ $kat }}</div>
                    <div class="stat-value" style="color:{{ $cfg['color'] }};">{{ number_format($distribution[$kat]) }}</div>
                    @if($total > 0)
                    <small class="text-muted">{{ number_format($distribution[$kat] / $total * 100, 1) }}% dari total</small>
                    @endif
                </div>
                <div class="fs-1" style="color:{{ $cfg['color'] }};opacity:.2;"><i class="fas {{ $cfg['icon'] }}"></i></div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- INFO BANNER --}}
<div class="alert border-0 mb-4 shadow-sm" style="background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border-left:4px solid #2563EB !important;">
    <div class="d-flex align-items-start gap-3">
        <i class="fas fa-info-circle text-primary fs-4 mt-1"></i>
        <div>
            <strong class="text-primary">Tentang Halaman Ini</strong>
            <p class="mb-0 text-muted small mt-1">Halaman ini menampilkan rekomendasi strategi dan materi pembelajaran untuk setiap kategori Computational Thinking (CT) dari dataset. Setiap kategori memiliki pendekatan berbeda sesuai tingkat kemampuan siswa.</p>
        </div>
    </div>
</div>

{{-- LOOP PER KATEGORI --}}
@foreach(['Rendah','Sedang','Tinggi'] as $kategori)
@php
    $cfg        = $categoryConfig[$kategori];
    $strategies = $recommendations[$kategori]['strategies'];
    $materials  = $recommendations[$kategori]['materials'];
    $sampleData = $samples[$kategori];
@endphp

<div class="card mb-4 border-0 shadow-sm overflow-hidden">

    {{-- Category Header --}}
    <div class="card-header border-0 py-3 {{ $cfg['header'] }}">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="cat-icon-circle">
                    <i class="fas {{ $cfg['icon'] }} fa-lg" style="color:{{ $cfg['color'] }};"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold" style="color:{{ $cfg['color'] }};">Kategori: {{ $kategori }}</h5>
                    <small class="text-muted">{{ $cfg['desc'] }}</small>
                </div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge px-3 py-2 fs-6" style="background-color:{{ $cfg['color'] }};color:white;">
                    {{ $distribution[$kategori] }} Siswa dalam Dataset
                </span>
                <button class="btn btn-sm btn-white border" type="button"
                        data-bs-toggle="collapse" data-bs-target="#detail-{{ $kategori }}" aria-expanded="true">
                    <i class="fas fa-chevron-down me-1"></i> Detail
                </button>
            </div>
        </div>
    </div>

    <div class="collapse show" id="detail-{{ $kategori }}">
        <div class="card-body p-0">

            {{-- STRATEGI --}}
            <div class="p-4 border-bottom">
                <h6 class="fw-bold mb-3 text-primary">
                    <i class="fas fa-route me-2"></i>Rekomendasi Strategi Pembelajaran
                    <span class="badge bg-primary ms-1">{{ $strategies->count() }}</span>
                </h6>
                @if($strategies->count() > 0)
                <div class="row g-3">
                    @foreach($strategies as $strat)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rekom-card-strategy">
                            <div class="card-body py-3 px-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="mini-icon-circle" style="background:#DBEAFE;">
                                        <i class="fas fa-lightbulb" style="color:#2563EB;font-size:.8rem;"></i>
                                    </div>
                                    <strong class="small text-dark">{{ $strat->nama }}</strong>
                                </div>
                                <p class="text-muted small mb-0" style="line-height:1.6;">{{ $strat->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-50"></i>
                    <small>Belum ada strategi yang dikonfigurasi untuk kategori <strong>{{ $kategori }}</strong>.<br>Tambahkan data strategi di database tabel <code>strategies</code>.</small>
                </div>
                @endif
            </div>

            {{-- MATERI --}}
            <div class="p-4 border-bottom">
                <h6 class="fw-bold mb-3 text-success">
                    <i class="fas fa-book-reader me-2"></i>Rekomendasi Materi &amp; Aktivitas Pengayaan
                    <span class="badge bg-success ms-1">{{ $materials->count() }}</span>
                </h6>
                @if($materials->count() > 0)
                <div class="row g-3">
                    @foreach($materials as $mat)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rekom-card-material">
                            <div class="card-body py-3 px-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="mini-icon-circle" style="background:#D1FAE5;">
                                        <i class="fas fa-graduation-cap" style="color:#10B981;font-size:.8rem;"></i>
                                    </div>
                                    <strong class="small text-dark">{{ $mat->nama }}</strong>
                                </div>
                                <p class="text-muted small mb-0" style="line-height:1.6;">{{ $mat->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-folder-open fa-2x mb-2 d-block opacity-50"></i>
                    <small>Belum ada materi yang dikonfigurasi untuk kategori <strong>{{ $kategori }}</strong>.<br>Tambahkan data materi di database tabel <code>strategies</code> dengan tipe <code>material</code>.</small>
                </div>
                @endif
            </div>

            {{-- CONTOH SISWA --}}
            <div class="p-4">
                <h6 class="fw-bold mb-3" style="color:{{ $cfg['color'] }};">
                    <i class="fas fa-users me-2"></i>Contoh Data Siswa Kategori {{ $kategori }}
                    <small class="text-muted fw-normal">
                        (menampilkan {{ $sampleData->count() }} dari {{ $distribution[$kategori] }} total data)
                    </small>
                </h6>
                @if($sampleData->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px;">No</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Dekomposisi</th>
                                <th class="text-center">Pengenalan Pola</th>
                                <th class="text-center">Abstraksi</th>
                                <th class="text-center">Algoritma</th>
                                <th class="text-center">Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sampleData as $i => $row)
                            <tr>
                                <td class="text-muted">{{ $i + 1 }}</td>
                                <td>{{ $row->nama_siswa ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $row->decomposition }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $row->pattern_recognition }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $row->abstraction }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $row->algorithmic_thinking }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="{{ $cfg['badge'] }}">{{ $kategori }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($distribution[$kategori] > 10)
                <div class="text-center mt-2">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Masih ada {{ $distribution[$kategori] - $sampleData->count() }} data lagi. Lihat seluruh data di halaman
                        <a href="{{ route('admin.datasets.index') }}">Dataset</a>.
                    </small>
                </div>
                @endif
                @else
                <div class="text-center py-3 text-muted">
                    <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                    <small>Tidak ada data dataset dengan kategori <strong>{{ $kategori }}</strong>. Silakan import dataset terlebih dahulu.</small>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endforeach

@endsection
