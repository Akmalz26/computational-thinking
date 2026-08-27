@extends('layouts.app')
@section('title', 'Rekomendasi Belajar')
@section('page-title', 'Rekomendasi Strategi Belajar')
@section('breadcrumb')
    <li class="breadcrumb-item active">Rekomendasi</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-warning card-outline mb-4">
            <div class="card-body text-center p-5">
                <i class="fas fa-lightbulb fa-4x text-warning mb-4"></i>
                <h4 class="font-weight-bold">Rekomendasi Belajar Belum Tersedia</h4>
                <p class="text-muted mb-4 lead">
                    Rekomendasi strategi dan materi pembelajaran akan muncul secara otomatis setelah kemampuan Computational Thinking Anda dianalisis dan diklasifikasikan oleh guru.
                </p>
                <div class="alert alert-info d-inline-block text-start mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Setelah klasifikasi dilakukan, Anda akan mendapatkan rekomendasi strategi belajar yang spesifik dan materi pengayaan sesuai dengan tingkat kemampuan berpikir komputasional Anda.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
