{{-- resources/views/layouts/app_pegawai.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PRAJA')</title>
    
    {{-- Favicons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    
    {{-- External Styles --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* ========================================
           CSS VARIABLES
        ======================================== */
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;    
            --header-height: 70px;
            
            --sidebar-bg: #ffffff;
            --sidebar-text: #475569;
            --sidebar-hover: #f1f5f9;
            --sidebar-active: #e2e8f0;
            --header-bg: #ffffff;
            
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --bg-body: #f8fafc;
        }

        /* ========================================
           BASE STYLES
        ======================================== */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-body);
            margin: 0;
            padding: 0;
        }

        /* ========================================
           HEADER
        ======================================== */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: var(--header-bg);
            border-bottom: 1px solid var(--border-color);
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
            color: var(--text-primary);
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
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .user-action {
            color: var(--text-secondary);
            font-size: 0.75rem;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s ease;
        }

        .user-action:hover {
            color: #3b82f6;
        }

        /* ========================================
           SIDEBAR
        ======================================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        /* Sidebar Header */
        .sidebar-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            height: var(--header-height);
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
            color: var(--text-primary);
            white-space: nowrap;
            line-height: 1;
            transition: opacity 0.3s ease;
        }

        /* Sidebar Collapsed State */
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

        /* Sidebar Navigation */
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
            font-weight: 500;
            font-size: 0.95rem;
            min-height: 48px;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: var(--text-primary);
            transform: translateX(4px);
        }

        .nav-link.active {
            background: var(--sidebar-active);
            color: var(--text-primary);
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
            flex: 1;
            font-size: 0.95rem;
            line-height: 1.2;
            transition: opacity 0.3s ease;
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            display: none;
        }

        /* Submenu (if needed) */
        .submenu-item {
            margin: 0.4rem 1rem;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.875rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            min-height: 48px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submenu-link:hover {
            background: var(--sidebar-hover);
            color: var(--text-primary);
            transform: translateX(4px);
        }

        .submenu-link.active {
            background: var(--sidebar-active);
            color: var(--text-primary);
            font-weight: 600;
        }

        .submenu-icon {
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--border-color);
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
            font-weight: 500;
            font-size: 0.95rem;
            min-height: 48px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: var(--sidebar-hover);
            color: var(--text-primary);
        }

        .sidebar.collapsed .logout-btn {
            justify-content: center;
        }

        .sidebar.collapsed .logout-btn .nav-text {
            display: none;
        }

        /* ========================================
           MAIN CONTENT
        ======================================== */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 2rem;
            min-height: calc(100vh - var(--header-height));
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* ========================================
           TOGGLE BUTTON
        ======================================== */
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
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed + .toggle-sidebar {
            left: calc(var(--sidebar-collapsed-width) - 1rem);
        }

        .toggle-sidebar:hover {
            background: var(--sidebar-hover);
            transform: scale(1.1);
        }

        /* ========================================
           UTILITIES
        ======================================== */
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

        /* ========================================
           MOBILE OVERLAY
        ======================================== */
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

        /* ========================================
           RESPONSIVE - TABLET
        ======================================== */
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

            .nav-item,
            .submenu-item {
                margin: 0.3rem 0.75rem;
            }

            .nav-link,
            .submenu-link {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
                min-height: 44px;
            }

            .nav-icon,
            .submenu-icon {
                width: 20px;
                height: 20px;
                font-size: 1rem;
            }

            .nav-text {
                font-size: 0.9rem;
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

        /* ========================================
           RESPONSIVE - MOBILE
        ======================================== */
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
    {{-- Mobile Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Header --}}
    <div class="header" id="header">
        <div class="header-title">
            @yield('page-title')
        </div>
        <div class="header-user">
            <div class="user-info">
                <div class="user-name">Halo {{ auth()->user()->name ?? 'User' }}</div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="user-action" 
                            onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        {{-- Sidebar Header --}}
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="{{ asset('img/PRAJA-logo.png') }}" alt="SiSO Logo">
            </div>
            <span class="sidebar-brand-text">PRAJA</span>
        </div>

        {{-- Sidebar Navigation --}}
        <nav class="sidebar-nav">
            {{-- Jadwal --}}
            <div class="nav-item">
                <a href="{{ route('pegawai.jadwal.index') }}" 
                   class="nav-link {{ request()->routeIs('pegawai.jadwal.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
                    <span class="nav-text">Jadwal</span>
                </a>
            </div>

            {{-- Presensi --}}
            <div class="nav-item">
                <a href="{{ route('pegawai.presensi.index') }}" 
                   class="nav-link {{ request()->routeIs('pegawai.presensi.index') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-clipboard-check"></i></div>
                    <span class="nav-text">Presensi</span>
                </a>
            </div>

                        {{-- Riwayat Presensi --}}
            <div class="nav-item">
                <a href="{{ route('pegawai.presensi.riwayat') }}" 
                   class="nav-link {{ request()->routeIs('pegawai.presensi.riwayat') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-history"></i></div>
                    <span class="nav-text">Log Presensi & Absensi</span>
                </a>
            </div>

            {{-- Lembur --}}
            <div class="submenu-item">
                <a href="{{ route('pegawai.lembur.index') }}" 
                   class="submenu-link {{ Request::is('pegawai/lembur*') ? 'active' : '' }}">
                    <div class="submenu-icon"><i class="fas fa-clock"></i></div>
                    <span>Lembur</span>
                </a>
            </div>

            {{-- DCU --}}
            <div class="nav-item">
                <a href="{{ route('pegawai.dcus.index') }}" 
                   class="nav-link {{ Request::is('pegawai/dcus*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fas fa-stethoscope"></i></div>
                    <span class="nav-text">DCU</span>
                </a>
            </div>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                @csrf
                <button type="submit" class="logout-btn" 
                        onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <span class="nav-text">Logout</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Toggle Button --}}
    <button class="toggle-sidebar" id="toggleSidebar">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Main Content --}}
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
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

            {{-- Page Content --}}
            @yield('content')
        </div>
    </div>

    {{-- External Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Custom Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const header = document.getElementById('header');
            const toggleSidebar = document.getElementById('toggleSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            // Utilities
            const isMobile = () => window.innerWidth <= 768;

            // Update Toggle Icon
            function updateToggleIcon() {
                const icon = toggleSidebar.querySelector('i');
                if (isMobile()) {
                    icon.className = 'fas fa-bars';
                } else {
                    icon.className = sidebar.classList.contains('collapsed') 
                        ? 'fas fa-arrow-right' 
                        : 'fas fa-bars';
                }
            }

            // Toggle Sidebar State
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
                }
            }

            // Close Sidebar
            function closeSidebar() {
                if (isMobile()) {
                    sidebar.classList.remove('mobile-open');
                    sidebarOverlay.classList.remove('show');
                }
            }

            // Event Listeners
            toggleSidebar.addEventListener('click', toggleSidebarState);
            sidebarOverlay.addEventListener('click', closeSidebar);

            // Close sidebar on nav link click (mobile)
            if (isMobile()) {
                document.querySelectorAll('.nav-link, .submenu-link').forEach(link => {
                    link.addEventListener('click', () => setTimeout(closeSidebar, 150));
                });
            }

            // Close mobile sidebar when clicking outside
            document.addEventListener('click', (e) => {
                if (isMobile() && 
                    !sidebar.contains(e.target) && 
                    !toggleSidebar.contains(e.target) && 
                    sidebar.classList.contains('mobile-open')) {
                    closeSidebar();
                }
            });

            // Handle Window Resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    updateToggleIcon();
                    
                    if (!isMobile()) {
                        // Reset mobile state
                        sidebar.classList.remove('mobile-open');
                        sidebarOverlay.classList.remove('show');
                    } else {
                        // Reset desktop state
                        sidebar.classList.remove('collapsed');
                        mainContent.classList.remove('expanded');
                        header.classList.remove('expanded');
                    }
                }, 250);
            });

            // Load Saved Sidebar State (desktop only)
            if (!isMobile() && localStorage.getItem('sidebarCollapsed') === 'true') {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
                header.classList.add('expanded');
                updateToggleIcon();
            }

            // Auto-hide Alerts
            setTimeout(() => {
                document.querySelectorAll('.alert.show').forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // Initial Setup
            updateToggleIcon();
        });
    </script>

    {{-- Additional Scripts --}}
    @yield('scripts')
</body>
</html>