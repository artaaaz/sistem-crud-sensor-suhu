@extends('layouts.app')

@section('title', 'Tambah Device Baru')
@section('page-title', 'Tambah Device Baru')

@section('content')
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: #f8fafc;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #0b1cf2;
            background: white;
            box-shadow: 0 0 0 3px rgba(11, 28, 242, 0.1);
        }

        .btn-save {
            background: #0b1cf2;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-save:hover {
            background: #0814b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 28, 242, 0.3);
        }

        .btn-back {
            background: white;
            color: #64748b;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .input-icon {
            position: relative;
        }

        .input-icon svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #94a3b8;
        }

        .input-icon .form-input {
            padding-left: 40px;
        }

        .error-text {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .help-text {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 0.5rem;
        }
    </style>

    <div class="form-container">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">Tambah Device Baru</h2>
        <p style="color: #64748b; margin-bottom: 2rem;">Daftarkan physical device IoT yang terhubung</p>

        <form action="{{ route('devices.store') }}" method="POST">
            @csrf

            <!-- Pilih Sensor Asosiasi -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label">Pilih Sensor Asosiasi</label>
                <div class="input-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                    <select name="sensor_id" class="form-select" required>
                        <option value="">Pilih sensor...</option>
                        @foreach ($sensors as $sensor)
                            <option value="{{ $sensor->id }}" {{ old('sensor_id') == $sensor->id ? 'selected' : '' }}>
                                {{ $sensor->nama_sensor }} ({{ $sensor->unit ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('sensor_id')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Device Asosiasi (TAMBAHAN BARU) -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label">Device Asosiasi</label>
                <div class="input-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <select name="device_id" class="form-input">
                        <option value="">Pilih device...</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->serial_number }} - {{ $device->sensor?->nama_sensor ?? 'No Sensor' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <p class="help-text">Device yang akan terhubung dengan sensor ini.</p>
            </div>

            <!-- Serial Number -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label">Serial Number Device</label>
                <div class="input-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <input type="text" name="serial_number" value="{{ old('serial_number') }}" class="form-input"
                        placeholder="Contoh: ESP-DEV-001" required>
                </div>
                @error('serial_number')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- MQTT Topic -->
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label">MQTT Topic</label>
                <div class="input-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                    </svg>
                    <input type="text" name="mqtt_topic" value="{{ old('mqtt_topic') }}" class="form-input"
                        placeholder="Contoh: iot/device/status" required>
                </div>
                <p class="help-text">Topik status koneksi yang akan digunakan device untuk berkirim data.</p>
                @error('mqtt_topic')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div style="margin-bottom: 2rem;">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="offline" {{ old('status') === 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="online" {{ old('status') === 'online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>

            <!-- Buttons -->
            <div
                style="display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid #e2e8f0; padding-top: 1.5rem;">
                <a href="{{ route('devices.index') }}" class="btn-back">Kembali</a>
                <button type="submit" class="btn-save">💾 Simpan Device</button>
            </div>
        </form>
    </div>
@endsection
