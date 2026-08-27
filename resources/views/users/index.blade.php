@extends('layouts.app')
@section('title', 'Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('breadcrumb')
    <li class="breadcrumb-item active">Daftar Pengguna</li>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-users me-2 text-primary"></i>Daftar Pengguna Sistem</h5>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm ms-auto">
            <i class="fas fa-plus me-1"></i> Tambah Pengguna
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terhubung Siswa</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $u)
                        <tr>
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td><strong>{{ $u->name }}</strong></td>
                            <td><code>{{ $u->username }}</code></td>
                            <td>{{ $u->email ?? '-' }}</td>
                            <td>
                                @if($u->isAdmin())
                                    <span class="badge bg-danger">Admin</span>
                                @elseif($u->isTeacher())
                                    <span class="badge bg-primary">Guru</span>
                                @elseif($u->isStudent())
                                    <span class="badge bg-success">Siswa</span>
                                @else
                                    <span class="badge bg-secondary">{{ $u->role }}</span>
                                @endif
                            </td>
                            <td>
                                @if($u->isStudent())
                                    @php
                                        // Load student relation if exists
                                        $student = \App\Models\Student::where('user_id', $u->id)->first();
                                    @endphp
                                    @if($student)
                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i>{{ $student->nama }} (NIS: {{ $student->nis }})</span>
                                    @else
                                        <span class="text-muted"><i class="fas fa-times-circle me-1"></i>Belum terhubung</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-warning btn-xs btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    @if(Auth::user()->id !== $u->id)
                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs btn-sm">
                                                <i class="fas fa-trash-alt"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-outline-secondary btn-xs btn-sm" disabled title="Tidak dapat menghapus akun Anda sendiri">
                                            <i class="fas fa-ban"></i> Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            <div class="small text-muted">
                Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} data
            </div>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
