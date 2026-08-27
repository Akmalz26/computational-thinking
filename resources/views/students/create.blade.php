@extends('layouts.app')
@section('title','Tambah Siswa')
@section('page-title','Tambah Siswa')
@php
    $rolePrefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
@endphp
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route($rolePrefix . '.students.index') }}">Data Siswa</a></li><li class="breadcrumb-item active">Tambah</li>@endsection

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-plus-circle text-primary me-2"></i>Form Tambah Siswa</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route($rolePrefix . '.students.store') }}">@csrf
            <div class="mb-3"><label class="form-label fw-bold">NIS <span class="text-danger">*</span></label>
                <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}" required>
                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Kelas <span class="text-danger">*</span></label>
                <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror" value="{{ old('kelas') }}" placeholder="Contoh: X RPL 1" required>
                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Jurusan <span class="text-danger">*</span></label>
                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" value="{{ old('jurusan') }}" placeholder="Contoh: Rekayasa Perangkat Lunak" required>
                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2"><button class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button><a href="{{ route($rolePrefix . '.students.index') }}" class="btn btn-secondary">Batal</a></div>
        </form>
    </div>
</div>
</div></div>
@endsection
