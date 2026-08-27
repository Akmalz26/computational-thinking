@extends('layouts.app')
@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')
@php
    $rolePrefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
@endphp
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route($rolePrefix . '.students.index') }}">Data Siswa</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-3">
    <!-- Student Profile -->
    <div class="col-md-5">
        <div class="card card-primary card-outline mb-4">
            <div class="card-body box-profile">
                <div class="text-center mb-3">
                    <i class="fas fa-user-graduate fa-4x text-primary"></i>
                </div>
                <h3 class="profile-username text-center font-weight-bold">{{ $student->nama }}</h3>
                <p class="text-muted text-center">{{ $student->kelas }} | {{ $student->jurusan }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>NIS</b> <span class="badge bg-secondary">{{ $student->nis }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>Kelas</b> <span>{{ $student->kelas }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>Jurusan</b> <span>{{ $student->jurusan }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>Username Akun</b> <span>{{ $student->user->username ?? '-' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <b>Total Klasifikasi</b> <span class="badge bg-info">{{ $student->classifications->count() }}</span>
                    </li>
                </ul>

                <div class="d-grid gap-2">
                    <a href="{{ route($rolePrefix . '.students.edit', $student->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-1"></i> Edit Profil Siswa
                    </a>
                    <a href="{{ route($rolePrefix . '.students.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest CT Score & Progress -->
    <div class="col-md-7">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>Nilai CT Terakhir</h5>
            </div>
            <div class="card-body">
                @if($student->latestScore)
                    <div class="mb-4">
                        <div class="row text-center mb-3">
                            <div class="col-6 mb-2">
                                <div class="p-2 border rounded">
                                    <small class="text-muted text-uppercase d-block">Decomposition</small>
                                    <span class="fs-4 font-weight-bold">{{ $student->latestScore->decomposition }}</span>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="p-2 border rounded">
                                    <small class="text-muted text-uppercase d-block">Pattern Recognition</small>
                                    <span class="fs-4 font-weight-bold">{{ $student->latestScore->pattern_recognition }}</span>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="p-2 border rounded">
                                    <small class="text-muted text-uppercase d-block">Abstraction</small>
                                    <span class="fs-4 font-weight-bold">{{ $student->latestScore->abstraction }}</span>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="p-2 border rounded">
                                    <small class="text-muted text-uppercase d-block">Algorithmic Thinking</small>
                                    <span class="fs-4 font-weight-bold">{{ $student->latestScore->algorithmic_thinking }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Progress bars -->
                        <h6 class="font-weight-bold mb-2">Visualisasi Kemampuan CT</h6>
                        @php
                            $scores = [
                                'Decomposition' => $student->latestScore->decomposition,
                                'Pattern Recognition' => $student->latestScore->pattern_recognition,
                                'Abstraction' => $student->latestScore->abstraction,
                                'Algorithmic Thinking' => $student->latestScore->algorithmic_thinking,
                            ];
                        @endphp
                        @foreach($scores as $label => $val)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $label }}</span>
                                    <span class="font-weight-bold">{{ $val }} / 100</span>
                                </div>
                                <div class="progress progress-xs" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $val }}%" aria-valuenow="{{ $val }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>Siswa ini belum memiliki data nilai CT. Silakan input nilai terlebih dahulu untuk melakukan klasifikasi.
                    </div>
                    <div class="text-center my-3">
                        <a href="{{ route('teacher.ct-scores.create', ['student_id' => $student->id]) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-1"></i> Input Nilai CT
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- History of Classifications -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="card-title mb-0"><i class="fas fa-history me-2 text-primary"></i>Riwayat Klasifikasi</h5>
    </div>
    <div class="card-body p-0">
        @if($student->classifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Decomposition</th>
                            <th>Pattern Recognition</th>
                            <th>Abstraction</th>
                            <th>Algorithmic Thinking</th>
                            <th>Kategori CT</th>
                            <th>Confidence</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->classifications->sortByDesc('created_at') as $index => $cls)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $cls->created_at->format('d M Y H:i') }}</td>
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
                                <td>
                                    <a href="{{ route('teacher.classifications.show', $cls->id) }}" class="btn btn-info btn-xs btn-sm">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-center text-muted">
                <i class="fas fa-folder-open fa-2x mb-2 d-block"></i> Belum ada riwayat hasil klasifikasi untuk siswa ini.
            </div>
        @endif
    </div>
</div>
@endsection
