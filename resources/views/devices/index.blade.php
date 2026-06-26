@extends('layouts.app')

@section('title', 'Manajemen Device')

@section('content')
<style>
    :root {
        --primary: #3b82f6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --bg-light: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
    }

    .page-header {
        margin-bottom: 2rem;
        text-align: center;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0 0 0.5rem;
    }

    .page-subtitle {
        color: var(--text-muted);
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info h3 {
        font-size: 0.875rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin: 0 0 0.5rem;
        font-weight: 600;
    }

    .stat-info p {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon.blue { background: rgba(59, 130, 246, 0.1); color: var(--primary); }
    .stat-icon.green { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    .stat-icon.red { background: rgba(239, 68, 68, 0.1); color: var(--danger); }

    .content-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .search-bar {
        margin-bottom: 1.5rem;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 0.5rem;
        font-size: 0.95rem;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .btn-sm {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }

    .btn-success {
        background: var(--success);
        color: white;
    }

    .btn-danger {
        background: var(--danger);
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #f1f5f9;
    }

    th {
        background: var(--bg-light);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        font-weight: 600;
    }

    td {
        font-size: 0.875rem;
        color: var(--text-dark);
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-online {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }

    .badge-offline {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger);
    }

    .actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        padding: 0.5rem;
        border: none;
        background: transparent;
        cursor: pointer;
        border-radius: 0.375rem;
        transition: all 0.2s;
    }

    .action-btn:hover {
        background: var(--bg-light);
    }

    .alert {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
        border: 1px solid var(--success);
    }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr; }
        table { font-size: 0.875rem; }
        th, td { padding: 0.75rem 0.5rem; }
    }
</style>

<div class="page-header">
    <h1 class="page-title">Manajemen Sensor</h1>
    <p class="page-subtitle">Daftar dan konfigurasi sistem sensor IoT</p>
    <a href="{{ route('devices.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
        <span>+</span> Tambah Sensor
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3>Total Sensor</h3>
            <p>{{ $stats['total'] }}</p>
        </div>
        <div class="stat-icon blue">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
            </svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Sensor Online</h3>
            <p>{{ $stats['online'] }}</p>
        </div>
        <div class="stat-icon green">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
            </svg>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <h3>Terakhir Update</h3>
            <p>5 minutes ago</p>
        </div>
        <div class="stat-icon red">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>
</div>

<!-- Device Table -->
<div class="content-card">
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Cari sensor...">
    </div>

    <table>
        <thead>
            <tr>
                <th>NAMA SENSOR</th>
                <th>NILAI</th>
                <th>SERIAL</th>
                <th>TOPIC</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devices as $device)
                <tr>
                    <td>
                        <strong>{{ $device->name }}</strong>
                    </td>
                    <td>
                        @if($device->sensors->count() > 0)
                            {{ $device->sensors->first()->nilai_sensor ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $device->serial_number }}</td>
                    <td style="font-family: monospace; color: var(--danger);">
                        {{ $device->mqtt_topic ?? 'iot/#' }}
                    </td>
                    <td>
                        <span class="badge {{ $device->status === 'online' ? 'badge-online' : 'badge-offline' }}">
                            {{ ucfirst($device->status ?? 'offline') }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('devices.show', $device) }}" class="action-btn" title="Lihat">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <a href="{{ route('devices.edit', $device) }}" class="action-btn" title="Edit">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </a>
                            <form action="{{ route('devices.destroy', $device) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn" title="Hapus" onclick="return confirm('Yakin ingin menghapus device ini?')">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        Belum ada device. Klik "Tambah Sensor" untuk menambahkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($devices->hasPages())
        <div style="margin-top: 1.5rem;">
            {{ $devices->links() }}
        </div>
    @endif
</div>
@endsection
