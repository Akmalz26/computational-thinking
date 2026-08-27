@extends('layouts.app')
@section('title', 'Hasil Klasifikasi')
@section('page-title', 'Hasil Klasifikasi')
@section('breadcrumb')
    <li class="breadcrumb-item active">Hasil Klasifikasi</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-warning card-outline mb-4">
            <div class="card-body text-center p-5">
                <i class="fas fa-exclamation-triangle fa-4x text-warning mb-4 animate__animated animate__pulse animate__infinite"></i>
                <h4 class="font-weight-bold">Hasil Klasifikasi Belum Tersedia</h4>
                <p class="text-muted mb-4 lead">
                    Akun Anda telah terhubung, namun guru belum menginput nilai Computational Thinking Anda atau belum melakukan proses klasifikasi.
                </p>
                <div class="alert alert-info d-inline-block text-start mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Hubungi guru pengampu atau admin untuk melakukan penginputan nilai dan klasifikasi kemampuan berpikir komputasional Anda.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
