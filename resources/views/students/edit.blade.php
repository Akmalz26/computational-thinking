@extends('layouts.app')
@section('title','Edit Siswa')
@section('page-title','Edit Siswa')
@php
    $rolePrefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
@endphp
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route($rolePrefix . '.students.index') }}">Data Siswa</a></li><li class="breadcrumb-item active">Edit</li>@endsection

@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white"><h5 class="mb-0"><i class="fas fa-edit text-warning me-2"></i>Edit Data Siswa</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route($rolePrefix . '.students.update', $student->id) }}">@csrf @method('PUT')
            <div class="mb-3"><label class="form-label fw-bold">NIS</label>
                <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $student->nis) }}" required>
                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $student->nama) }}" required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Kelas</label>
                <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror" value="{{ old('kelas', $student->kelas) }}" required>
                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3"><label class="form-label fw-bold">Jurusan</label>
                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" value="{{ old('jurusan', $student->jurusan) }}" required>
                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2"><button class="btn btn-warning"><i class="fas fa-save me-1"></i>Update</button><a href="{{ route($rolePrefix . '.students.index') }}" class="btn btn-secondary">Batal</a></div>
        </form>
    </div>
</div>
</div></div>
@endsection
