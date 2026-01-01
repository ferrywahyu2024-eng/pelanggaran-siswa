<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Pelanggaran Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #3498db;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

        .navbar-header {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-title {
            color: #2c3e50;
            font-weight: bold;
            font-size: 28px;
            margin: 0;
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .table {
            background-color: white;
        }

        .table-hover tbody tr:hover {
            background-color: #f0f8ff;
        }

        .badge-ringan {
            background-color: #f1c40f;
            color: black;
        }

        .badge-sedang {
            background-color: #e67e22;
            color: white;
        }

        .badge-berat {
            background-color: #e74c3c;
            color: white;
        }

        .status-normal {
            color: #27ae60;
        }

        .status-perhatian {
            color: #f39c12;
        }

        .status-pembinaan {
            color: #e67e22;
        }

        .status-panggil {
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @yield('extra_css')
</head>
<body>
    <div class="sidebar">
        <h5 class="mb-4">
            <i class="bi bi-shield-check"></i> SPS
        </h5>

        <nav class="nav flex-column">
            <a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">
                <i class="bi bi-house"></i> Dashboard
            </a>

            @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="mt-3">
                <strong class="text-muted" style="font-size: 12px;">MASTER DATA</strong>
                <a class="nav-link @if(request()->routeIs('students.*')) active @endif" href="{{ route('students.index') }}">
                    <i class="bi bi-person"></i> Siswa
                </a>
                <a class="nav-link @if(request()->routeIs('classes.*')) active @endif" href="{{ route('classes.index') }}">
                    <i class="bi bi-building"></i> Kelas
                </a>
                <a class="nav-link @if(request()->routeIs('teachers.*')) active @endif" href="{{ route('teachers.index') }}">
                    <i class="bi bi-mortarboard"></i> Guru
                </a>
                <a class="nav-link @if(request()->routeIs('violations.*')) active @endif" href="{{ route('violations.index') }}">
                    <i class="bi bi-exclamation-circle"></i> Jenis Pelanggaran
                </a>
            </div>
            @endif

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'guru', 'bk']))
            <div class="mt-3">
                <strong class="text-muted" style="font-size: 12px;">PELANGGARAN</strong>
                <a class="nav-link @if(request()->routeIs('student_violations.*')) active @endif" href="{{ route('student_violations.index') }}">
                    <i class="bi bi-list-check"></i> Daftar Pelanggaran
                </a>
                <a class="nav-link @if(request()->routeIs('student_violations.create')) active @endif" href="{{ route('student_violations.create') }}">
                    <i class="bi bi-plus-circle"></i> Input Pelanggaran
                </a>
            </div>
            @endif

            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'bk']))
            <div class="mt-3">
                <strong class="text-muted" style="font-size: 12px;">LAPORAN</strong>
                <a class="nav-link @if(request()->routeIs('reports.*')) active @endif" href="{{ route('reports.index') }}">
                    <i class="bi bi-bar-chart"></i> Laporan & Export
                </a>
            </div>
            @endif
        </nav>
    </div>

    <div class="main-content">
        <div class="navbar-header d-flex justify-content-between align-items-center">
            <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            <div>
                <span class="me-3">{{ auth()->user()->name ?? 'Guest' }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @include('partials.alerts')

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra_js')
</body>
</html>
