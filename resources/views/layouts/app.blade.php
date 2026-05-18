{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PRAJA')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;    
            --header-height: 70px;
            --sidebar-bg: #ffffff;
            --sidebar-text: #475569;
            --sidebar-hover: #f1f5f9;
            --sidebar-active: #e2e8f0;
            --submenu-bg: #f8fafc;
            --header-bg: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: var(--header-bg);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 999;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header.expanded {
            left: var(--sidebar-collapsed-width);
        }

        .header-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1e293b;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.875rem;
        }

        .user-action {
            color: #64748b;
            font-size: 0.75rem;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .user-action:hover {
            color: #3b82f6;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow: hidden;
            border-right: 1px solid #e2e8f0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            height: var(--header-height);
            box-sizing: border-box;
            flex-shrink: 0;
        }

        .sidebar-logo {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            border-radius: 6px;
        }

        .sidebar-brand-text {
            font-size: 1.375rem;
            font-weight: 700;
            color: #1e293b;
            white-space: nowrap;
            transition: opacity 0.3s ease;
            line-height: 1;
        }

        .sidebar.collapsed .sidebar-header {
            justify-content: center;
            padding: 1rem 0.5rem;
        }

        .sidebar.collapsed .sidebar-logo {
            width: 36px;
            height: 36px;
        }

        .sidebar.collapsed .sidebar-logo img {
            width: 32px;
            height: 32px;
        }

        .sidebar.collapsed .sidebar-brand-text {
            opacity: 0;
            display: none;
        }

        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }

        .nav-item {
            margin: 0.4rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            min-height: 48px;
            cursor: pointer;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: #1e293b;
            transform: translateX(4px);
        }

        .nav-link.active {
            background: var(--sidebar-active);
            color: #1e293b;
            font-weight: 600;
        }

        .nav-icon {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        .nav-text {
            white-space: nowrap;
            transition: opacity 0.3s ease;
            flex: 1;
            font-size: 0.95rem;
            line-height: 1.2;
        }

        .dropdown-arrow {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .dropdown-arrow.rotated {
            transform: rotate(90deg);
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            display: none;
        }

        .sidebar.collapsed .dropdown-arrow {
            opacity: 0;
            display: none;
        }

        /* Dropdown/Submenu Styles */
        .nav-item.dropdown {
            position: relative;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
            background: var(--submenu-bg);
            margin: 0.25rem 0 0 0;
            border-radius: 10px;
        }

        .submenu.show {
            max-height: 800px;
        }

        .submenu-item {
            margin: 0;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem 0.75rem 3rem;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 400;
            transition: all 0.2s ease;
            min-height: 44px;
            position: relative;
        }

        .submenu-link:hover {
            background: var(--sidebar-hover);
            color: #1e293b;
            padding-left: 3.25rem;
        }

        .submenu-link.active {
            background: var(--sidebar-active);
            color: #1e293b;
            font-weight: 600;
            border-left: 3px solid #3b82f6;
        }

        .submenu-icon {
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* Submenu Divider */
        .submenu-divider {
            height: 1px;
            background-color: #e2e8f0;
            margin: 0.5rem 1rem;
        }

        /* Hide submenu when sidebar collapsed */
        .sidebar.collapsed .submenu {
            display: none;
        }

        .sidebar.collapsed .nav-item.dropdown .nav-link:hover {
            transform: translateX(4px);
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
            flex-shrink: 0;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            background: none;
            border: none;
            color: var(--sidebar-text);
            border-radius: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.95rem;
            min-height: 48px;
        }

        .logout-btn:hover {
            background: var(--sidebar-hover);
            color: #1e293b;
        }

        .sidebar.collapsed .logout-btn {
            justify-content: center;
        }

        .sidebar.collapsed .logout-btn .nav-text {
            display: none;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 2rem;
            min-height: calc(100vh - var(--header-height));
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Toggle Button */
        .toggle-sidebar {
            position: fixed;
            top: 1.25rem;
            left: calc(var(--sidebar-width) - 1rem);
            z-index: 1001;
            background: white;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            color: #64748b;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .sidebar.collapsed + .toggle-sidebar {
            left: calc(var(--sidebar-collapsed-width) - 1rem);
        }

        .toggle-sidebar:hover {
            background: #f1f5f9;
            transform: scale(1.1);
        }

        /* Utilities */
        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .alert {
            border-radius: 12px;
            border: none;
        }

        /* Mobile Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            :root {
                --header-height: 60px;
                --sidebar-width: 260px;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                margin-top: var(--header-height);
                padding: 1rem;
                min-height: calc(100vh - var(--header-height));
            }

            .header {
                left: 0;
                height: var(--header-height);
                padding: 0 1rem;
            }

            .header-title {
                font-size: 1rem;
            }
 
            .user-name {
                font-size: 0.8rem;
            }

            .user-action {
                font-size: 0.7rem;
            }

            .toggle-sidebar {
                top: 0.75rem;
                left: 1rem;
                background: #3b82f6;
                color: white;
                z-index: 1002;
            }

            .sidebar-header {
                height: var(--header-height);
                padding: 0.75rem 1rem;
            }
            
            .sidebar-logo {
                width: 36px;
                height: 36px;
            }

            .sidebar-logo img {
                width: 32px;
                height: 32px;
            }
            
            .sidebar-brand-text {
                font-size: 1.125rem;
            }
            
            .sidebar-nav {
                padding: 0.75rem 0;
            }

            .nav-item {
                margin: 0.3rem 0.75rem;
            }

            .nav-link {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
                min-height: 44px;
            }

            .nav-icon {
                width: 20px;
                height: 20px;
                font-size: 1rem;
            }

            .nav-text {
                font-size: 0.9rem;
            }

            .submenu-link {
                padding: 0.625rem 1rem 0.625rem 2.75rem;
                font-size: 0.85rem;
                min-height: 40px;
            }

            .submenu-link:hover {
                padding-left: 3rem;
            }

            .submenu-icon {
                width: 16px;
                height: 16px;
                font-size: 0.85rem;
            }

            .submenu-divider {
                margin: 0.375rem 0.75rem;
            }

            .logout-btn {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
                min-height: 44px;
            }

            .sidebar-footer {
                padding: 0.75rem;
            }
        }

        @media (max-width: 480px) {
            :root {
                --header-height: 56px;
            }

            .header {
                padding: 0 0.75rem;
            }

            .header-title {
                font-size: 0.9rem;
            }

            .user-name {
                font-size: 0.75rem;
            }

            .main-content {
                padding: 0.75rem;
            }

            .toggle-sidebar {
                width: 32px;
                height: 32px;
                top: 0.625rem;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Header -->
    <div class="header" id="header">
        <div class="header-title">
            @yield('page-title',)
        </div>
        <div class="header-user">
            <div class="user-info">
                <div class="user-name">Halo {{ auth()->user()->name ?? 'User' }}</div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="user-action" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="{{ asset('img/PRAJA-logo.png') }}" alt="SOP Logo">
            </div>
            <span class="sidebar-brand-text">PRAJA</span>
        </div>

        <nav class="sidebar-nav">
            <!-- Dashboard -->
            <div class="nav-item">
                <a href="{{ route('admin.dashboard_admin') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-home"></i></div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </div>
<!-- DATA MASTER (Dropdown) -->
<div class="nav-item dropdown">
    <a href="#" class="nav-link" id="masterDropdown">
        <div class="nav-icon"><i class="fas fa-database"></i></div>
        <span class="nav-text">Data Master</span>
        <div class="dropdown-arrow">
            <i class="fas fa-chevron-right"></i>
        </div>
    </a>

    <div class="submenu" id="masterSubmenu">
        <div class="submenu-item">
            <a href="{{ route('admin.jabatans.index') }}" 
            class="submenu-link {{ Request::is('admin/jabatans*') ? 'active' : '' }}">
                <div class="submenu-icon"><i class="fas fa-briefcase"></i></div>
                <span>Data Jabatan</span>
            </a>
        </div>

        <div class="submenu-item">
            <a href="{{ route('admin.pegawais.index') }}" 
            class="submenu-link {{ Request::is('admin/pegawais*') ? 'active' : '' }}">
                <div class="submenu-icon"><i class="fas fa-users"></i></div>
                <span>Data Pegawai</span>
            </a>
        </div>
    </div>
</div>
            <!-- MENU JADWAL SHIFT dengan Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link" id="jadwalDropdown">
                    <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
                    <span class="nav-text">Penjadwalan</span>
                    <div class="dropdown-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <div class="submenu" id="jadwalSubmenu">
                    <div class="submenu-item">
                        <a href="{{ route('admin.jenis-shift.index') }}" class="submenu-link {{ Request::is('admin/jenis-shift*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-clock"></i></div>
                            <span>Jenis Shift</span>
                        </a>
                    </div>
                    <div class="submenu-item">
                        <a href="{{ route('admin.kelompok-shift.index') }}" class="submenu-link {{ Request::is('admin/kelompok-shift*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-users"></i></div>
                            <span>Kelompok Shift</span>
                        </a>
                    </div>
                    {{-- <div class="submenu-item">
                        <a href="#" class="submenu-link {{ Request::is('admin/assign-pegawai*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-user-plus"></i></div>
                            <span>Assign Pegawai</span>
                        </a>
                    </div> --}}
                    <div class="submenu-divider"></div>
                    <div class="submenu-item">
                        <a href="{{ route('admin.jadwal.form-generate') }}" class="submenu-link {{ Request::is('admin/jadwal/generate*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-cogs"></i></div>
                            <span>Generate Jadwal</span>
                        </a>
                    </div>
                    <div class="submenu-item">
                        <a href="{{ route('admin.jadwal.index') }}" class="submenu-link {{ Request::is('admin/jadwal') || Request::is('admin/jadwal?*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-list-alt"></i></div>
                            <span>Jadwal Pegawai</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Data Kehadiran dengan Dropdown -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link" id="kehadiranDropdown">
                    <div class="nav-icon"><i class="fas fa-calendar-check"></i></div>
                    <span class="nav-text">Manajemen Kehadiran</span>
                    <div class="dropdown-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </a>
                <div class="submenu" id="kehadiranSubmenu">
                    {{-- Form Presensi (Masuk & Pulang) --}}
                    <div class="submenu-item">
                        <a href="{{ route('admin.presensi.formPresensi') }}" 
                        class="submenu-link {{ Request::is('admin/presensi/form*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-clock"></i></div>
                            <span>Presensi</span>
                        </a>
                    </div>

                    {{-- Input Manual --}}
                    <div class="submenu-item">
                        <a href="{{ route('admin.presensi.formInputManual') }}" 
                        class="submenu-link {{ Request::is('admin/presensi/input-manual*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-edit"></i></div>
                            <span>Absensi</span>
                        </a>
                    </div>

                    {{-- Presensi Bulanan (Index) --}}
                    <div class="submenu-item">
                        <a href="{{ route('admin.presensi.index') }}" 
                        class="submenu-link {{ Request::is('admin/presensi') && !Request::is('admin/presensi/*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-file-alt"></i></div>
                            <span>Log Presensi & Absensi</span>
                        </a>
                    </div>

                    {{-- lembur iki --}}
                    <div class="submenu-item">
                        <a href="{{ route('admin.lembur.index') }}" 
                        class="submenu-link {{ Request::is('admin/lembur*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-clock"></i></div>
                            <span>Lembur</span>
                        </a>
                    </div>

                    {{-- Laporan Kehadiran (Rekap) --}}
                    {{-- <div class="submenu-item">
                        <a href="{{ route('admin.presensi.rekap') }}" 
                        class="submenu-link {{ Request::is('admin/presensi/rekap*') ? 'active' : '' }}">
                            <div class="submenu-icon"><i class="fas fa-calendar-alt"></i></div>
                            <span>Presensi Bulanan</span>
                        </a>
                    </div> --}}
                </div>
            </div>

            <!-- DCU -->
            <div class="nav-item">
                <a href="{{ route('admin.dcus.index') }}" 
                class="nav-link {{ Request::is('admin/dcus*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-stethoscope"></i></div>
                    <span class="nav-text">DCU</span>
                </a>
            </div>

            <!-- SOP -->
            {{-- <div class="nav-item">
                <a href="#" class="nav-link">
                    <div class="nav-icon"><i class="fas fa-tasks"></i></div>
                    <span class="nav-text">SoP</span>
                </a>
            </div> --}}
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                @csrf
                <button type="submit" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Toggle Button -->
    <button class="toggle-sidebar" id="toggleSidebar">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <!-- Alert Messages -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error') || session('failed'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') ?? session('failed') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const header = document.getElementById('header');
            const toggleSidebar = document.getElementById('toggleSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const masterDropdown = document.getElementById('masterDropdown');
            const masterSubmenu = document.getElementById('masterSubmenu');
            const kehadiranDropdown = document.getElementById('kehadiranDropdown');
            const kehadiranSubmenu = document.getElementById('kehadiranSubmenu');
            const jadwalDropdown = document.getElementById('jadwalDropdown');
            const jadwalSubmenu = document.getElementById('jadwalSubmenu');
            
            const isMobile = () => window.innerWidth <= 768;

            function updateToggleIcon() {
                const icon = toggleSidebar.querySelector('i');
                if (isMobile()) {
                    icon.className = 'fas fa-bars';
                } else {
                    icon.className = sidebar.classList.contains('collapsed') ? 'fas fa-arrow-right' : 'fas fa-bars';
                }
            }

            function toggleSidebarState() {
                if (isMobile()) {
                    sidebar.classList.toggle('mobile-open');
                    sidebarOverlay.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                    header.classList.toggle('expanded');
                    updateToggleIcon();
                    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
                    
                    // Close all dropdowns when collapsed
                    if (sidebar.classList.contains('collapsed')) {
                        closeAllDropdowns();
                    }
                }
            }

            function closeAllDropdowns() {
                kehadiranSubmenu.classList.remove('show');
                kehadiranDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');
                jadwalSubmenu.classList.remove('show');
                jadwalDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');
                masterSubmenu.classList.remove('show');
                masterDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');
            }

            function closeSidebar() {
                if (isMobile()) {
                    sidebar.classList.remove('mobile-open');
                    sidebarOverlay.classList.remove('show');
                }
            }

            // Toggle dropdown Data Master
            masterDropdown.addEventListener('click', function(e) {
                e.preventDefault();

                if (!isMobile() && sidebar.classList.contains('collapsed')) {
                    return;
                }

                const arrow = this.querySelector('.dropdown-arrow');

                // Tutup dropdown lain
                kehadiranSubmenu.classList.remove('show');
                kehadiranDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');

                jadwalSubmenu.classList.remove('show');
                jadwalDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');

                // Toggle master
                arrow.classList.toggle('rotated');
                masterSubmenu.classList.toggle('show');

                localStorage.setItem('masterDropdownOpen', masterSubmenu.classList.contains('show'));
            });

            // Toggle dropdown untuk Kehadiran
            kehadiranDropdown.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (!isMobile() && sidebar.classList.contains('collapsed')) {
                    return;
                }
                
                const arrow = this.querySelector('.dropdown-arrow');
                const isOpen = kehadiranSubmenu.classList.contains('show');
                
                // Close jadwal dropdown
                jadwalSubmenu.classList.remove('show');
                jadwalDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');
                
                // Toggle kehadiran dropdown
                arrow.classList.toggle('rotated');
                kehadiranSubmenu.classList.toggle('show');
                
                localStorage.setItem('kehadiranDropdownOpen', kehadiranSubmenu.classList.contains('show'));
            });

            // Toggle dropdown untuk Jadwal Shift
            jadwalDropdown.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (!isMobile() && sidebar.classList.contains('collapsed')) {
                    return;
                }
                
                const arrow = this.querySelector('.dropdown-arrow');
                
                // Close kehadiran dropdown
                kehadiranSubmenu.classList.remove('show');
                kehadiranDropdown.querySelector('.dropdown-arrow').classList.remove('rotated');
                
                // Toggle jadwal dropdown
                arrow.classList.toggle('rotated');
                jadwalSubmenu.classList.toggle('show');
                
                localStorage.setItem('jadwalDropdownOpen', jadwalSubmenu.classList.contains('show'));
            });

            // Toggle sidebar button
            toggleSidebar.addEventListener('click', toggleSidebarState);

            // Close sidebar when clicking overlay (mobile)
            sidebarOverlay.addEventListener('click', closeSidebar);

            // Close sidebar when clicking submenu link on mobile
            if (isMobile()) {
                document.querySelectorAll('.submenu-link').forEach(link => {
                    link.addEventListener('click', function() {
                        setTimeout(closeSidebar, 150);
                    });
                });
            }

            // Close mobile sidebar when clicking outside
            document.addEventListener('click', (e) => {
                if (isMobile()) {
                    if (!sidebar.contains(e.target) && 
                        !toggleSidebar.contains(e.target) && 
                        sidebar.classList.contains('mobile-open')) {
                        closeSidebar();
                    }
                }
            });

            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    updateToggleIcon();
                    
                    // Reset mobile state when switching to desktop
                    if (!isMobile()) {
                        sidebar.classList.remove('mobile-open');
                        sidebarOverlay.classList.remove('show');
                    } else {
                        // Reset desktop state when switching to mobile
                        sidebar.classList.remove('collapsed');
                        mainContent.classList.remove('expanded');
                        header.classList.remove('expanded');
                    }
                }, 250);
            });

            // Load saved sidebar state (desktop only)
            if (!isMobile()) {
                if (localStorage.getItem('sidebarCollapsed') === 'true') {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('expanded');
                    header.classList.add('expanded');
                    updateToggleIcon();
                }
                
                if (localStorage.getItem('masterDropdownOpen') === 'true' && !sidebar.classList.contains('collapsed')) {
                    masterSubmenu.classList.add('show');
                    masterDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
                }

                // Load saved dropdown states
                if (localStorage.getItem('kehadiranDropdownOpen') === 'true' && !sidebar.classList.contains('collapsed')) {
                    kehadiranSubmenu.classList.add('show');
                    kehadiranDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
                }
                
                if (localStorage.getItem('jadwalDropdownOpen') === 'true' && !sidebar.classList.contains('collapsed')) {
                    jadwalSubmenu.classList.add('show');
                    jadwalDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
                }
            }

            // Auto-expand submenu if any submenu item is active

            const activeMasterLink = masterSubmenu.querySelector('.submenu-link.active');
            if (activeMasterLink && !sidebar.classList.contains('collapsed')) {
                masterSubmenu.classList.add('show');
                masterDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
            }

            const activeKehadiranLink = kehadiranSubmenu.querySelector('.submenu-link.active');
            if (activeKehadiranLink && !sidebar.classList.contains('collapsed')) {
                kehadiranSubmenu.classList.add('show');
                kehadiranDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
            }
            
            const activeJadwalLink = jadwalSubmenu.querySelector('.submenu-link.active');
            if (activeJadwalLink && !sidebar.classList.contains('collapsed')) {
                jadwalSubmenu.classList.add('show');
                jadwalDropdown.querySelector('.dropdown-arrow').classList.add('rotated');
            }

            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.alert.show').forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // Initial setup
            updateToggleIcon();
        });
    </script>
    @yield('scripts')
</body>
</html>