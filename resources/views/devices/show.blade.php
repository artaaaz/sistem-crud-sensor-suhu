@extends('layouts.app')

@section('title', 'Detail Device')
@section('page-title', 'Detail Device')

@section('content')
<style>
    .detail-container { max-width: 900px; margin: 0 auto; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .detail-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9; }
    .detail-title { font-size: 1.5rem; font-weight: 700; color: #0f172a; margin: 0; }
    .badge { padding: 0.5rem 1rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600; }
    .badge-online { background: #d1fae5; color: #065f46; }
    .badge-offline { background: #fee2e2; color: #991b1b; }
    .badge-error { background: #fef3c7; color: #92400e; }
    .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
    .info-card { background: #f8fafc; padding: 1.25rem; border-radius: 0.75rem; border-left: 4px solid #0b1cf2; }
    .info-label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
    .info-value { font-size: 1.125rem; font-weight: 600; color: #0f172a; margin: 0; word-break: break-all; }
    .btn-group { display: flex; gap: 1rem; margin-top: 2rem; }
    .btn-edit { background: #0b1cf2; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; }
    .btn-back { background: white; color: #64748b; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; text-decoration: none; }
    .sensors-list { margin-top: 2rem; }
    .sensors-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; }
    .sensor-item { background: #f8fafc; padding: 1rem; border-radius: 0.5rem; margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center; }
</style>

<div class="detail-container">
    <div class="detail-header">
        <h1 class="detail-title">{{ $device->name ?? $device->serial_number }}</h1>
        <span class="badge {{ $device->status === 'online' ? 'badge-online' : ($device->status === 'error' ? 'badge-error' : 'badge-offline') }}">
            {{ ucfirst($device->status) }}
        </span>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <div class="info-label">Serial Number</div>
            <div class="info-value"><code>{{ $device->serial_number }}</code></div>
        </div>
        <div class="info-card">
            <div class="info-label">Lokasi</div>
            <div class="info-value">{{ $device->location ?? '-' }}</div>
        </div>
        <div class="info-card">
            <div class="info-label">Tipe Koneksi</div>
            <div class="info-value">{{ strtoupper($device->connection_type) }}</div>
        </div>
        <div class="info-card">
            <div class="info-label">Terakhir Terlihat</div>
            <div class="info-value">{{ $device->last_seen?->diffForHumans() ?? 'Belum pernah' }}</div>
        </div>
        @if($device->metadata)
        <div class="info-card" style="grid-column: 1 / -1;">
            <div class="info-label">Metadata</div>
            <div class="info-value"><pre style="margin: 0; font-size: 0.875rem;">{{ json_encode($device->metadata, JSON_PRETTY_PRINT) }}</pre></div>
        </div>
        @endif
    </div>

    <!-- Connected Sensors -->
    @if($device->sensors->count() > 0)
    <div class="sensors-list">
        <h3 class="sensors-title">Sensor Terhubung ({{ $device->sensors->count() }})</h3>
        @foreach($device->sensors as $sensor)
        <div class="sensor-item">
            <div>
                <strong>{{ $sensor->nama_sensor }}</strong>
                @if($sensor->unit) <span style="color: #64748b;">({{ $sensor->unit }})</span> @endif
            </div>
            <span style="color: #64748b; font-size: 0.875rem;">Nilai: {{ $sensor->nilai_sensor }}</span>
        </div>
        @endforeach
    </div>
    @endif

    <div class="btn-group">
        <a href="{{ route('devices.edit', $device) }}" class="btn-edit">✏️ Edit Device</a>
        <a href="{{ route('devices.index') }}" class="btn-back">← Kembali</a>
    </div>
</div>
@endsection
