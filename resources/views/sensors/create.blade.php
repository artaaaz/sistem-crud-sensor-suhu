@extends('layouts.app')

@section('title', 'Tambah Sensor Baru')
@section('page-title', 'Tambah Sensor Baru')

@section('content')
<style>
    .form-container { max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .form-label { display: block; font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem; }
    .form-input { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 0.5rem; font-size: 0.875rem; transition: all 0.2s; background: #f8fafc; }
    .form-input:focus { outline: none; border-color: #8b5cf6; background: white; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1); }
    .form-select { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 0.5rem; background: #f8fafc; }
    .btn-save { background: #8b5cf6; color: white; font-weight: 600; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: none; cursor: pointer; transition: all 0.2s; }
    .btn-save:hover { background: #7c3aed; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3); }
    .btn-back { background: white; color: #64748b; font-weight: 500; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; }
    .btn-back:hover { background: #f1f5f9; color: #0f172a; }
    .input-icon { position: relative; }
    .input-icon svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #94a3b8; }
    .input-icon .form-input { padding-left: 40px; }
    .error-text { color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; }
</style>

<div class="form-container">
    <h2 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">Tambah Sensor Baru</h2>
    <p style="color: #64748b; margin-bottom: 2rem;">Isi data sensor untuk memulai monitoring.</p>

    <form action="{{ route('sensors.store') }}" method="POST">
        @csrf

        <!-- Nama Sensor -->
        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">Nama Sensor</label>
            <div class="input-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <input type="text" name="nama_sensor" value="{{ old('nama_sensor') }}" class="form-input" placeholder="Contoh: Suhu Ruang Server" required>
            </div>
            @error('nama_sensor') <p class="error-text">{{ $message }}</p> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
            <!-- Nilai Awal -->
            <div>
                <label class="form-label">Nilai Sensor (Awal)</label>
                <div class="input-icon">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: bold; color: #94a3b8;">#</span>
                    <input type="number" step="0.01" name="nilai_sensor" value="{{ old('nilai_sensor', 0) }}" class="form-input" placeholder="0.00">
                </div>
            </div>

            <!-- Satuan -->
            <div>
                <label class="form-label">Satuan (Unit)</label>
                <input type="text" name="unit" value="{{ old('unit') }}" class="form-input" placeholder="Contoh: °C, %, ppm">
            </div>
        </div>

        <!-- Serial Number -->
        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">Serial Number Device</label>
            <div class="input-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                <input type="text" name="serial_number" value="{{ old('serial_number') }}" class="form-input" placeholder="Contoh: ESP32-001">
            </div>
        </div>

        <!-- MQTT Topic -->
        <div style="margin-bottom: 1.5rem;">
            <label class="form-label">MQTT Topic</label>
            <div class="input-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>
                <input type="text" name="mqtt_topic" value="{{ old('mqtt_topic') }}" class="form-input" placeholder="Contoh: sensor/suhu/ruangan">
                <p style="font-size: 0.75rem; color: #64748b; margin-top: 0.5rem;">Topik yang akan disubscribe di MQTT Broker untuk mengambil data secara realtime.</p>
            </div>
        </div>

        <!-- Status -->
        <div style="margin-bottom: 2rem;">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="offline" {{ old('status') === 'offline' ? 'selected' : '' }}>Offline</option>
                <option value="online" {{ old('status') === 'online' ? 'selected' : '' }}>Online</option>
            </select>
        </div>

        <!-- Tombol Aksi -->
        <div style="display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid #e2e8f0; padding-top: 1.5rem;">
            <a href="{{ route('sensors.index') }}" class="btn-back">
                Kembali
            </a>
            <button type="submit" class="btn-save">
                💾 Simpan Sensor
            </button>
        </div>
    </form>
</div>
@endsection
