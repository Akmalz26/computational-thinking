<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CT-LRS') | CT Learning Recommendation System</title>

    <!-- CDN: Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- CDN: Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- CDN: AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <!-- CDN: DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- CDN: Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --ct-primary: #2563EB;
            --ct-primary-d: #1D4ED8;
            --ct-rendah: #EF4444;
            --ct-sedang: #F59E0B;
            --ct-tinggi: #10B981;
        }
        body { font-family: 'Inter', sans-serif; }
        .sidebar-dark-primary { background: linear-gradient(180deg,#1e3a5f,#0f2440) !important; }
        .brand-link { background: #1a3352 !important; border-bottom: 1px solid rgba(255,255,255,.1) !important; }
        .brand-text { font-weight: 800 !important; font-size: 1.1rem !important; letter-spacing: .5px; }
        .nav-sidebar .nav-link { border-radius: 8px; margin: 2px 8px; transition: all .2s; }
        .nav-sidebar .nav-link.active,
        .nav-sidebar .nav-link:hover { background: rgba(255,255,255,.15) !important; }
        .nav-sidebar .menu-open > .nav-link { background: var(--ct-primary) !important; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.07); }
        .card-header { font-weight: 700; border-bottom: 1px solid #e2e8f0; }
        .stat-card { border-radius: 12px; padding: 20px 22px; border-left: 4px solid var(--ct-primary); transition: transform .2s, box-shadow .2s; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.07); }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; line-height:1; }
        .stat-card .stat-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .5px; color: #64748b; }
        .badge-rendah { background:#fee2e2;color:#b91c1c;padding:4px 10px;border-radius:50px;font-weight:700;font-size:.78rem; }
        .badge-sedang { background:#fef3c7;color:#92400e;padding:4px 10px;border-radius:50px;font-weight:700;font-size:.78rem; }
        .badge-tinggi { background:#d1fae5;color:#065f46;padding:4px 10px;border-radius:50px;font-weight:700;font-size:.78rem; }
        .content-header h1 { font-weight: 700; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>
    <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i>
                {{ Auth::user()->name }}
                <span class="badge bg-primary ms-1">{{ ucfirst(Auth::user()->role) }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text ms-3">
            <i class="fas fa-brain me-2"></i>CT-LRS
        </span>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image"><i class="fas fa-user-circle fa-2x text-white-50"></i></div>
            <div class="info">
                <a href="#" class="d-block text-truncate" style="max-width:160px;">{{ Auth::user()->name }}</a>
                <small class="text-white-50">{{ ucfirst(Auth::user()->role) }}</small>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                @if(Auth::user()->isAdmin())
                <!-- ===== ADMIN MENU ===== -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">MANAJEMEN</li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i><p>Pengguna</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.students.index') }}" class="nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-graduate"></i><p>Data Siswa</p>
                    </a>
                </li>
                <li class="nav-header">MACHINE LEARNING</li>
                <li class="nav-item">
                    <a href="{{ route('admin.datasets.index') }}" class="nav-link {{ request()->routeIs('admin.datasets.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i><p>Dataset</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.training') }}" class="nav-link {{ request()->routeIs('admin.training') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cogs"></i><p>Training Model</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.evaluation') }}" class="nav-link {{ request()->routeIs('admin.evaluation') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-bar"></i><p>Evaluasi Model</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.rekomendasi') }}" class="nav-link {{ request()->routeIs('admin.rekomendasi') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-lightbulb"></i><p>Rekomendasi Belajar</p>
                    </a>
                </li>
                <li class="nav-header">LAPORAN</li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i><p>Laporan</p>
                    </a>
                </li>

                @elseif(Auth::user()->isTeacher())
                <!-- ===== TEACHER MENU ===== -->
                <li class="nav-item">
                    <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">AKADEMIK</li>
                <li class="nav-item">
                    <a href="{{ route('teacher.students.index') }}" class="nav-link {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-graduate"></i><p>Data Siswa</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.ct-scores.create') }}" class="nav-link {{ request()->routeIs('teacher.ct-scores.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-pencil-alt"></i><p>Input Nilai CT</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('teacher.classifications.index') }}" class="nav-link {{ request()->routeIs('teacher.classifications.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-project-diagram"></i><p>Hasil Klasifikasi</p>
                    </a>
                </li>
                <li class="nav-header">LAPORAN</li>
                <li class="nav-item">
                    <a href="{{ route('teacher.reports') }}" class="nav-link {{ request()->routeIs('teacher.reports*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i><p>Laporan</p>
                    </a>
                </li>

                @elseif(Auth::user()->isStudent())
                <!-- ===== STUDENT MENU ===== -->
                <li class="nav-item">
                    <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.classification') }}" class="nav-link {{ request()->routeIs('student.classification') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-pie"></i><p>Hasil Klasifikasi</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('student.recommendations') }}" class="nav-link {{ request()->routeIs('student.recommendations') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-lightbulb"></i><p>Rekomendasi Belajar</p>
                    </a>
                </li>
                @endif

                <li class="nav-header">AKUN</li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-start w-100" style="border:none;background:none;color:rgba(255,255,255,.8)">
                            <i class="nav-icon fas fa-sign-out-alt"></i><p>Logout</p>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<!-- Content Wrapper -->
<div class="content-wrapper" style="min-height:100vh">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        @yield('breadcrumb')
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="fas fa-exclamation-circle me-2"></i>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="main-footer text-center text-muted small">
    <strong>CT-LRS</strong> — Sistem Rekomendasi Strategi Pembelajaran &copy; {{ date('Y') }}
</footer>

</div><!-- /.wrapper -->

<!-- CDN Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

<script>
$(function(){
    // Init all tables with .datatable class
    $('table.datatable').DataTable({
        responsive: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { previous: "‹", next: "›" }
        }
    });
});
</script>
@stack('scripts')
</body>
</html>
