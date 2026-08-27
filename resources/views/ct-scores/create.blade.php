@extends('layouts.app')
@section('title', 'Input Nilai CT')
@section('page-title', 'Input Nilai Computational Thinking')
@section('breadcrumb')
    <li class="breadcrumb-item active">Input Nilai CT</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary card-outline mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-pencil-alt me-2 text-primary"></i>Form Input Nilai & Klasifikasi CT
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.ct-scores.store') }}" method="POST" id="ctScoreForm">
                    @csrf

                    <!-- Select Student -->
                    <div class="mb-4">
                        <label for="student_id" class="form-label font-weight-bold">Pilih Siswa</label>
                        <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ (old('student_id', $selectedStudentId) == $st->id) ? 'selected' : '' }}>
                                    {{ $st->nama }} (NIS: {{ $st->nis }}) - {{ $st->kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih siswa yang akan dinilai kemampuan Computational Thinking-nya.</div>
                    </div>

                    <hr class="my-4">

                    <!-- CT Metrics Input with Range Sliders -->
                    <h6 class="font-weight-bold mb-3"><i class="fas fa-sliders-h me-2"></i>Nilai Aspek Computational Thinking (Skala 0 - 100)</h6>

                    @php
                        $metrics = [
                            'decomposition' => [
                                'label' => 'Decomposition (Dekomposisi)',
                                'desc' => 'Kemampuan memecah masalah kompleks menjadi bagian-bagian kecil yang lebih mudah dikelola.'
                            ],
                            'pattern_recognition' => [
                                'label' => 'Pattern Recognition (Pengenalan Pola)',
                                'desc' => 'Kemampuan menemukan kesamaan atau pola di antara dan di dalam masalah.'
                            ],
                            'abstraction' => [
                                'label' => 'Abstraction (Abstraksi)',
                                'desc' => 'Kemampuan fokus pada informasi penting saja, mengabaikan detail yang tidak relevan.'
                            ],
                            'algorithmic_thinking' => [
                                'label' => 'Algorithmic Thinking (Berpikir Algoritmis)',
                                'desc' => 'Kemampuan menyusun langkah-langkah solusi yang logis dan terstruktur untuk memecahkan masalah.'
                            ]
                        ];
                    @endphp

                    @foreach($metrics as $name => $info)
                        <div class="mb-4 p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="{{ $name }}" class="form-label font-weight-bold mb-0">{{ $info['label'] }}</label>
                                <div class="input-group input-group-sm" style="width: 105px;">
                                    <input type="number" 
                                           name="{{ $name }}" 
                                           id="{{ $name }}_num" 
                                           class="form-control text-center @error($name) is-invalid @enderror" 
                                           min="0" 
                                           max="100" 
                                           value="{{ old($name, 50) }}" 
                                           required>
                                    <span class="input-group-text">/100</span>
                                </div>
                            </div>
                            <p class="text-muted small mb-3">{{ $info['desc'] }}</p>
                            
                            <div class="d-flex align-items-center gap-3">
                                <span class="text-muted small">0</span>
                                <input type="range" 
                                       class="form-range flex-grow-1" 
                                       id="{{ $name }}_range" 
                                       min="0" 
                                       max="100" 
                                       value="{{ old($name, 50) }}">
                                <span class="text-muted small">100</span>
                            </div>
                            @error($name)
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-magic me-1"></i> Proses Klasifikasi & Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const metrics = ['decomposition', 'pattern_recognition', 'abstraction', 'algorithmic_thinking'];
    
    metrics.forEach(function(metric) {
        const numInput = $('#' + metric + '_num');
        const rangeInput = $('#' + metric + '_range');
        
        // Sync range to number
        rangeInput.on('input', function() {
            numInput.val($(this).val());
        });
        
        // Sync number to range
        numInput.on('input', function() {
            let val = parseInt($(this).val()) || 0;
            if (val < 0) val = 0;
            if (val > 100) val = 100;
            $(this).val(val);
            rangeInput.val(val);
        });
    });
});
</script>
@endpush
