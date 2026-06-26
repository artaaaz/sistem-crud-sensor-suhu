<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IoT Monitor')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; margin: 0; }
        * { box-sizing: border-box; }
    </style>
</head>
<body>

<div style="display: flex; min-height: 100vh;">

    <!-- SIDEBAR -->
    <div style="
        width: 256px;
        min-height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: #0b1cf2;
        z-index: 50;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 15px rgba(11, 28, 242, 0.2);
    ">
        <!-- Logo -->
        <div style="height: 80px; display: flex; align-items: center; padding: 0 2rem; border-bottom: 1px solid rgba(255,255,255,0.15);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                </div>
                <span style="font-size: 1.25rem; font-weight: 700; color: white;">IoT Monitor</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav style="flex: 1; padding: 1.5rem 1rem;">
            <p style="padding: 0 1rem; font-size: 0.75rem; font-weight: 600; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.5rem;">MENU UTAMA</p>

            <!-- Dashboard Link -->
            <a href="{{ route('dashboard') }}" style="
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                color: {{ request()->routeIs('dashboard') ? 'white' : 'rgba(255,255,255,0.85)' }};
                background: {{ request()->routeIs('dashboard') ? 'rgba(255,255,255,0.2)' : 'transparent' }};
                text-decoration: none;
                border-radius: 12px;
                margin-bottom: 8px;
                font-weight: {{ request()->routeIs('dashboard') ? '600' : '400' }};
                transition: all 0.3s ease;
            " onmouseover="if(!{{ request()->routeIs('dashboard') ? 'true' : 'false' }}) this.style.background='rgba(255,255,255,0.1)'"
               onmouseout="if(!{{ request()->routeIs('dashboard') ? 'true' : 'false' }}) this.style.background='transparent'">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                Dashboard
            </a>

            <!-- Sensors Link -->
            <a href="{{ route('sensors.index') }}" style="
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                color: {{ request()->routeIs('sensors.*') ? 'white' : 'rgba(255,255,255,0.85)' }};
                background: {{ request()->routeIs('sensors.*') ? 'rgba(255,255,255,0.2)' : 'transparent' }};
                text-decoration: none;
                border-radius: 12px;
                margin-bottom: 8px;
                font-weight: {{ request()->routeIs('sensors.*') ? '600' : '400' }};
                transition: all 0.3s ease;
            " onmouseover="if(!{{ request()->routeIs('sensors.*') ? 'true' : 'false' }}) this.style.background='rgba(255,255,255,0.1)'"
               onmouseout="if(!{{ request()->routeIs('sensors.*') ? 'true' : 'false' }}) this.style.background='transparent'">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                </svg>
                Manajemen Sensor
            </a>

            <!-- Devices Link -->
            <a href="#" style="
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 16px;
                color: rgba(255,255,255,0.85);
                background: transparent;
                text-decoration: none;
                border-radius: 12px;
                margin-bottom: 8px;
                transition: all 0.3s ease;
            " onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Manajemen Device
            </a>
        </nav>

        <!-- User Profile & Logout -->
        <div style="padding: 1rem; border-top: 1px solid rgba(255,255,255,0.15);">
            <div style="display: flex; align-items: center; gap: 12px; padding: 8px; margin-bottom: 12px;">
                <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div style="flex: 1; min-width: 0;">
                    <p style="font-size: 0.875rem; font-weight: 500; color: white; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Auth::user()->name }}</p>
                    <p style="font-size: 0.75rem; color: rgba(255,255,255,0.6); margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="
                    width: 100%;
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    padding: 10px 16px;
                    background: rgba(255,255,255,0.1);
                    border: none;
                    border-radius: 8px;
                    color: white;
                    font-size: 0.875rem;
                    font-weight: 500;
                    cursor: pointer;
                    transition: background 0.2s;
                " onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div style="flex: 1; margin-left: 256px;">
        <!-- Top Header Bar -->
        <header style="
            height: 80px;
            background: #0b1cf2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 40;
            box-shadow: 0 2px 10px rgba(11, 28, 242, 0.2);
        ">
            <div style="display: flex; align-items: center; gap: 8px; font-size: 0.875rem; color: rgba(255,255,255,0.9);">
                <span>Home</span>
                <span>/</span>
                <span style="color: white; font-weight: 600;">@yield('page-title', 'Dashboard')</span>
            </div>
            <div style="color: rgba(255,255,255,0.9); font-size: 0.875rem;">
                {{ Auth::user()->name }}
            </div>
        </header>

        <!-- Page Content -->
        <main style="padding: 2rem;">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
