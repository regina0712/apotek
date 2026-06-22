<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Sehat - Sistem Informasi Penjualan Obat</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --primary-dark: #0a58ca;
            --bg-sidebar: #0f172a;
            --bg-sidebar-hover: #1e293b;
            --accent-color: #38bdf8;
            --font-main: 'Inter', sans-serif;
            --font-headings: 'Outfit', sans-serif;
        }

        body {
            font-family: var(--font-main);
            background-color: #f8fafc;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-headings);
            font-weight: 600;
        }

        .navbar-brand-custom {
            font-family: var(--font-headings);
            font-weight: 700;
            font-size: 1.5rem;
            color: #0f172a !important;
            background: linear-gradient(135deg, #0d6efd, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Sidebar Styling for Admins & Apoteker */
        .sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            color: #e2e8f0;
            min-height: 100vh;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar .brand {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #1e293b;
            font-family: var(--font-headings);
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-menu {
            padding: 1.5rem 0.75rem;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar-menu a:hover, 
        .sidebar-menu li.active a {
            color: #fff;
            background-color: var(--bg-sidebar-hover);
        }

        .sidebar-menu a.active-link {
            color: #fff;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
            flex-grow: 1;
            transition: all 0.3s ease;
        }

        /* Header for Panel */
        .dashboard-header {
            background: #fff;
            padding: 1rem 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Responsive Layouts */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -260px;
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }
            .main-content.active {
                margin-left: 260px;
            }
        }

        /* Sleek Cards */
        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            background-color: #fff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
        }

        /* Table Styling */
        .table-custom {
            background-color: #fff;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .table-custom th {
            background-color: #f8fafc;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Footer styling */
        footer {
            margin-top: auto;
            background-color: #fff;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

    @php
        $user = auth()->user();
        $isDashboardUser = $user && in_array($user->role, ['admin', 'apoteker']);
    @endphp

    @if ($isDashboardUser)
        <!-- Sidebar Navigation for Admin/Apoteker -->
        <div class="sidebar" id="sidebar">
            <div class="brand">
                <i class="fa-solid fa-heart-pulse text-info fs-4"></i>
                <span>Apotek Sehat</span>
            </div>
            <ul class="sidebar-menu">
                @if ($user->role === 'admin')
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-chart-line"></i> Dashboard Admin
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.apoteker.index') }}" class="{{ request()->routeIs('admin.apoteker.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-user-doctor"></i> Kelola Apoteker
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.obat_supplier.index') }}" class="{{ request()->routeIs('admin.obat_supplier.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-pills"></i> Obat & Supplier
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-file-invoice-dollar"></i> Laporan & Restock
                        </a>
                    </li>
                @elseif ($user->role === 'apoteker')
                    <li>
                        <a href="{{ route('apoteker.dashboard') }}" class="{{ request()->routeIs('apoteker.dashboard') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-gauge"></i> Dashboard Apoteker
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.obat.index') }}" class="{{ request()->routeIs('apoteker.obat.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-capsules"></i> Kelola Obat
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.penjualan.index') }}" class="{{ request()->routeIs('apoteker.penjualan.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-cash-register"></i> Penjualan & Kasir
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('apoteker.kadaluarsa.index') }}" class="{{ request()->routeIs('apoteker.kadaluarsa.*') ? 'active-link' : '' }}">
                            <i class="fa-solid fa-calendar-times"></i> Kedaluwarsa
                        </a>
                    </li>
                @endif
                <li class="mt-4 pt-4 border-top border-secondary">
                    <a href="{{ route('home') }}">
                        <i class="fa-solid fa-globe"></i> Halaman Publik
                    </a>
                </li>
                <li>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

        <!-- Main Workspace for Admin/Apoteker -->
        <div class="main-content" id="main-content">
            <!-- Dashboard header -->
            <div class="dashboard-header">
                <button class="btn btn-outline-secondary d-lg-none" id="sidebarCollapse">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary px-3 py-2 text-capitalize">{{ $user->role }}</span>
                    <span class="fw-semibold">{{ $user->name }}</span>
                </div>
                <div class="text-muted d-none d-md-block">
                    <i class="fa-regular fa-calendar-days me-1"></i> {{ date('d F Y') }}
                </div>
            </div>

            <!-- Messages -->
            @include('layouts.partials.alerts')

            <!-- Content Area -->
            @yield('content')
        </div>
    @else
        <!-- Header Top Navbar for Customers and Guest Public Access -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <i class="fa-solid fa-heart-pulse text-primary fs-3"></i>
                    <span class="navbar-brand-custom">Apotek Sehat</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        @if ($user && $user->role === 'pelanggan')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active fw-semibold text-primary' : '' }}" href="{{ route('pelanggan.dashboard') }}">Beli Obat & Histori</a>
                            </li>
                        @endif
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        @if ($user)
                            <div class="dropdown">
                                <button class="btn btn-outline-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-regular fa-user me-2"></i>{{ $user->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userDropdown">
                                    @if ($user->role === 'admin')
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line me-2"></i>Dashboard Admin</a></li>
                                    @elseif ($user->role === 'apoteker')
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('apoteker.dashboard') }}"><i class="fa-solid fa-gauge me-2"></i>Dashboard Apoteker</a></li>
                                    @else
                                        <li><a class="dropdown-menu-item dropdown-item" href="{{ route('pelanggan.dashboard') }}"><i class="fa-solid fa-user me-2"></i>Dashboard Saya</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('public-logout-form').submit();">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <form id="public-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-primary px-4">Sign Up</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Workspace for Customers/Guests -->
        <main class="py-5 flex-grow-1">
            <div class="container">
                <!-- Messages -->
                @include('layouts.partials.alerts')

                @yield('content')
            </div>
        </main>

        <footer class="bg-white border-top py-4 text-center text-muted">
            <div class="container">
                <p class="mb-1">&copy; {{ date('Y') }} Apotek Sehat. Hak Cipta Dilindungi.</p>
                <small>Sistem Informasi Pengelolaan Penjualan Obat Apotek Multi-Role</small>
            </div>
        </footer>
    @endif

    <!-- Bootstrap 5 Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');

            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    mainContent.classList.toggle('active');
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
