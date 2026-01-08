<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Aplikasi Mahasiswa</title>

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('SBadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('SBadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">

        <!-- SIDEBAR -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Mahasiswa</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/mahasiswa">
                    <i class="fas fa-users"></i>
                    <span>Data Mahasiswa</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/laporan">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/statistik">
                    <i class="fas fa-chart-pie"></i>
                    <span>Statistik</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/kalender">
                    <i class="fas fa-calendar"></i>
                    <span>Kalender</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm w-75 ml-3">Logout</button>
                </form>
            </li>
        </ul>
        <!-- END SIDEBAR -->

        <!-- CONTENT -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- TOPBAR -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
                    <span class="ml-3 text-gray-600">
                        Login sebagai: <strong>{{ Auth::user()->email ?? 'Admin' }}</strong>
                    </span>
                </nav>

                <!-- MAIN CONTENT -->
                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-left-primary shadow">
                                <div class="card-body">
                                    <h6>Total Mahasiswa</h6>
                                    <h2>{{ $totalMahasiswa ?? 0 }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- FOOTER -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto text-center">
                    <span>© 2025 Aplikasi Mahasiswa Baru</span>
                </div>
            </footer>

        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('SBadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('SBadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('SBadmin2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>
