<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- CSS TEMPLATE -->
    <link rel="stylesheet" href="{{ asset('template/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/vertical-layout-light/style.css') }}">

    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    @stack('styles')
</head>

<body>
    <div class="container-scroller">

        <!-- NAVBAR -->
        <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo fw-bold" href="#" style="font-size:18px;">
                    <i class="fas fa-tools me-1"></i> Inventaris Alat
                </a>
            </div>

            <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

                <!-- USER -->
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown">

                        <!-- TANPA FOTO, DIGANTI ICON -->
                        <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            {{ Auth::user()->name ?? 'User' }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">

                            <!-- NAMA DI DALAM DROPDOWN -->
                            <div class="dropdown-item fw-bold text-dark">
                                {{ Auth::user()->name ?? 'User' }}
                            </div>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST" class="px-3">
                                @csrf
                                <button class="btn btn-danger btn-sm w-100">
                                    Logout
                                </button>
                            </form>
                        </div>

                    </li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid page-body-wrapper">

            <!-- SIDEBAR -->
            <nav class="sidebar sidebar-offcanvas">
                <ul class="nav">

                    {{-- ================= ADMIN ================= --}}
                    @if(Auth::user()->role == 'admin')

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="ti-dashboard menu-icon"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.petugas.index') }}">
                            <i class="ti-user menu-icon"></i>
                            <span class="menu-title">User</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.kategori.index') }}">
                            <i class="ti-tag menu-icon"></i>
                            <span class="menu-title">Kategori</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.alat.index') }}">
                            <i class="ti-package menu-icon"></i>
                            <span class="menu-title">Alat</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.peminjaman.index') }}">
                            <i class="ti-exchange-vertical menu-icon"></i>
                            <span class="menu-title">Peminjaman</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.pengembalian.index') }}">
                            <i class="ti-back-left menu-icon"></i>
                            <span class="menu-title">Pengembalian</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.logaktivitas') }}">
                            <i class="ti-time menu-icon"></i>
                            <span class="menu-title">Log Aktivitas</span>
                        </a>
                    </li>

                    @endif


                    {{-- ================= PETUGAS ================= --}}
                    @if(Auth::user()->role == 'petugas')

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('petugas.dashboard') }}">
                            <i class="ti-dashboard menu-icon"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('petugas.peminjaman.index') }}">
                            <i class="ti-check-box menu-icon"></i>
                            <span class="menu-title">Persetujuan</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('petugas.pengembalian.index') }}">
                            <i class="ti-back-left menu-icon"></i>
                            <span class="menu-title">Pengembalian</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('petugas.laporan.index') }}">
                            <i class="ti-bar-chart menu-icon"></i>
                            <span class="menu-title">Laporan</span>
                        </a>
                    </li>

                    @endif


                    {{-- ================= PEMINJAM ================= --}}
                    @if(Auth::user()->role == 'peminjam')

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.dashboard') }}">
                            <i class="ti-dashboard menu-icon"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.alat.index') }}">
                            <i class="ti-package menu-icon"></i>
                            <span class="menu-title">Alat</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.peminjaman.index') }}">
                            <i class="ti-agenda menu-icon"></i>
                            <span class="menu-title">Riwayat</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peminjam.pengembalian.index') }}">
                            <i class="ti-back-left menu-icon"></i>
                            <span class="menu-title">Pengembalian</span>
                        </a>
                    </li>

                    @endif

                </ul>
            </nav>


            <!-- CONTENT -->
            <div class="main-panel">
                <div class="content-wrapper">

                    @yield('content')

                </div>

                <!-- FOOTER -->
                <footer class="footer text-center">
                    © {{ date('Y') }} Sistem Peminjaman
                </footer>
            </div>

        </div>
    </div>

    <!-- JS WAJIB -->
    <script src="{{ asset('template/vendors/js/vendor.bundle.base.js') }}"></script>

    <!-- BOOTSTRAP FIX -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('template/js/off-canvas.js') }}"></script>
    <script src="{{ asset('template/js/template.js') }}"></script>

    @stack('scripts')

</body>

</html>