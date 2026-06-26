
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IoT Dashboard') - {{ config('app.name') }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #3b82f6;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1e293b;
            --light: #f8fafc;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            background: var(--dark);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        #sidebar.active { transform: translateX(-100%); }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 0.75rem;
        }

        .sidebar-brand i { font-size: 1.75rem; color: var(--primary); }
        .sidebar-brand h5 { margin: 0; font-weight: 700; }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.875rem 1.5rem;
            margin: 0.25rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            display: flex; align-items: center; gap: 0.75rem;
            font-weight: 500; text-decoration: none;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: rgba(59, 130, 246, 0.2);
            color: white;
        }

        #sidebar .nav-link i { width: 20px; text-align: center; }

        .sidebar-footer {
            position: absolute; bottom: 0; left: 0; right: 0;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* Main Content */
        #content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            transition: margin-left 0.3s;
        }

        /* Top Navbar */
        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            display: flex; justify-content: space-between; align-items: center;
        }

        .toggle-sidebar {
            display: none;
            background: none; border: none;
            font-size: 1.5rem; color: var(--dark); cursor: pointer;
        }

        /* Cards */
        .stat-card {
            background: white; border-radius: 1rem; padding: 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: none;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-4px); }

        .stat-icon {
            width: 56px; height: 56px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem;
        }
        .stat-icon.blue { background: rgba(59,130,246,0.1); color: var(--primary); }
        .stat-icon.green { background: rgba(16,185,129,0.1); color: var(--success); }
        .stat-icon.red { background: rgba(239,68,68,0.1); color: var(--danger); }
        .stat-icon.orange { background: rgba(245,158,11,0.1); color: var(--warning); }

        /* Chart & Table */
        .chart-card {
            background: white; border-radius: 1rem; padding: 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: none;
            height: 400px;
        }

        .data-table {
            background: white; border-radius: 1rem; overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .data-table thead { background: var(--light); }

        .status-badge {
            padding: 0.375rem 0.875rem; border-radius: 2rem;
            font-size: 0.75rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: 0.375rem;
        }
        .status-online { background: rgba(16,185,129,0.1); color: var(--success); }
        .status-offline { background: rgba(239,68,68,0.1); color: var(--danger); }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.active { transform: translateX(0); }
            #content { margin-left: 0; padding: 1rem; }
            .toggle-sidebar { display: block; }
        }

        /* Live Indicator */
        .live-indicator {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.375rem 0.875rem;
            background: rgba(16,185,129,0.1); color: var(--success);
            border-radius: 2rem; font-size: 0.875rem; font-weight: 600;
        }
        .live-indicator::before {
            content: ''; width: 8px; height: 8px;
            background: var(--success); border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-speedometer2"></i>
            <h5>IoT Monitor</h5>
        </div>

        <ul class="nav flex-column p-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('sensors.*') ? 'active' : '' }}" href="{{ route('sensors.index') }}">
                    <i class="bi bi-sensors"></i> Sensors
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-hdd-network"></i> Devices
                </a>
            </li>
            @can('admin')
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
            @endcan
        </ul>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="toggle-sidebar" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
                    <small class="text-muted">@yield('page-subtitle', 'Real-time monitoring')</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="live-indicator">Live</div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        setInterval(() => {
            const now = new Date();
            const timeEl = document.getElementById('lastUpdate');
            if (timeEl) timeEl.textContent = now.toLocaleTimeString('id-ID');
        }, 1000);
    </script>

    @stack('scripts')
</body>
</html>
