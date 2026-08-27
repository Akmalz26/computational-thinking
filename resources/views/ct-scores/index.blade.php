@extends('layouts.app')
@section('title', 'Daftar Nilai CT')
@section('page-title', 'Daftar Nilai Computational Thinking')
@section('breadcrumb')
    <li class="breadcrumb-item active">Daftar Nilai CT</li>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-list me-2 text-primary"></i>Data Nilai CT Siswa</h5>
        <div>
            <a href="{{ route('teacher.ct-scores.create') }}" class="btn btn-primary btn-sm ms-auto">
                <i class="fas fa-plus me-1"></i> Input Nilai Baru
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped datatable w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Decomposition</th>
                        <th>Pattern Recognition</th>
                        <th>Abstraction</th>
                        <th>Algorithmic Thinking</th>
                        <th>Rata-rata</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($scores as $score)
                        @php
                            $avg = ($score->decomposition + $score->pattern_recognition + $score->abstraction + $score->algorithmic_thinking) / 4;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary">{{ $score->student->nis ?? '-' }}</span></td>
                            <td><strong>{{ $score->student->nama ?? 'Siswa Terhapus' }}</strong></td>
                            <td>{{ $score->decomposition }}</td>
                            <td>{{ $score->pattern_recognition }}</td>
                            <td>{{ $score->abstraction }}</td>
                            <td>{{ $score->algorithmic_thinking }}</td>
                            <td>
                                <span class="font-weight-bold {{ $avg >= 70 ? 'text-success' : ($avg >= 40 ? 'text-warning' : 'text-danger') }}">
                                    {{ number_format($avg, 1) }}
                                </span>
                            </td>
                            <td>
                                @if($score->student)
                                    <a href="{{ route('teacher.students.show', $score->student->id) }}" class="btn btn-outline-info btn-xs btn-sm">
                                        <i class="fas fa-user me-1"></i> Profil
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
