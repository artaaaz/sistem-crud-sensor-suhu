<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sensor App')</title>

    <!-- CSS & Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f8fafc; --sidebar: #1e293b; --card: #ffffff;
            --text-main: #0f172a; --text-muted: #64748b; --border: #e2e8f0;
            --primary: #3b82f6; --success: #10b981; --warning: #f59e0b; --danger: #ef4444;
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-main); }

        /* Sidebar */
        .sidebar { position: fixed; top: 0; left: 0; width: 260px; height: 100vh; background: var(--sidebar); padding: 20px; color: white; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 700; margin-bottom: 2rem; border-bottom: 1px solid #334155; padding-bottom: 1rem; }
        .nav-link { color: #cbd5e1; padding: 10px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { background: var(--primary); color: white; }

        /* Content */
        .main-content { margin-left: 260px; padding: 2rem; }

        /* Stats */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: var(--card); padding: 1.5rem; border-radius: 10px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--text-main); }
        .stat-label { color: var(--text-muted); font-size: 0.875rem; }

        /* Table */
        .table-card { background: var(--card); border-radius: 12px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .table thead th { background: #f1f5f9; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); padding: 1rem; }
        .table tbody td { padding: 1rem; vertical-align: middle; font-size: 0.9rem; border-bottom: 1px solid var(--border); }
        .sensor-badge { display: inline-flex; align-items: center; gap: 10px; }
        .sensor-icon { width: 40px; height: 40px; background: #dbeafe; color: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; }

        /* Buttons */
        .btn-primary { background: var(--primary); border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 500; }
        .btn-warning { background: var(--warning); border: none; padding: 0.3rem 0.8rem; border-radius: 6px; color: white; font-weight: 500; }
        .btn-danger { background: var(--danger); border: none; padding: 0.3rem 0.8rem; border-radius: 6px; color: white; font-weight: 500; }

        /* --- PAGINATION COMPACT FIX --- */
        .pagination { margin-bottom: 0; gap: 5px; align-items: center; }
        .page-link {
            width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;
            padding: 0 !important; font-size: 0.85rem !important; border-radius: 6px !important;
            color: var(--text-muted) !important; background: white !important; border: 1px solid var(--border) !important;
        }
        .page-link:hover { background: #f1f5f9 !important; color: var(--primary) !important; border-color: var(--primary) !important; }
        .page-item.active .page-link { background: var(--primary) !important; border-color: var(--primary) !important; color: white !important; }
        .page-link svg { width: 10px; height: 10px; max-width: 10px !important; max-height: 10px !important; }
        .pagination-info { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="bi bi-cpu me-2"></i>Sensor App</div>
        <a href="{{ route('sensor.index') }}" class="nav-link {{ request()->is('sensor*') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a href="{{ route('sensor.create') }}" class="nav-link"><i class="bi bi-plus-circle"></i> Tambah Data</a>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
