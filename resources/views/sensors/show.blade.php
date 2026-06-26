@extends('layouts.app')

@section('title', 'Detail Sensor')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
        </svg>
        Detail Sensor
    </h1>
    <p class="text-gray-500 text-sm mt-1">Informasi lengkap sensor</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $sensor->nama_sensor }}</h2>
                    <p class="text-gray-500">ID: {{ $sensor->id }} • Dibuat {{ $sensor->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-medium {{ $sensor->status === 'online' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                {{ ucfirst($sensor->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">Nilai Saat Ini</p>
                <p class="text-2xl font-bold text-gray-800">{{ number_format($sensor->nilai_sensor ?? 0, 2) }} <span class="text-sm font-normal text-gray-500">{{ $sensor->unit }}</span></p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">MQTT Topic</p>
                <p class="text-lg font-mono font-semibold text-gray-800">{{ $sensor->mqtt_topic ?? '-' }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">Serial Number</p>
                <p class="text-lg font-semibold text-gray-800">{{ $sensor->device?->serial_number ?? '-' }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-500 mb-1">Terakhir Update</p>
                <p class="text-lg font-semibold text-gray-800">{{ $sensor->updated_at->format('d M Y, H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="space-y-4">
        <a href="{{ route('sensors.edit', $sensor) }}" class="block w-full bg-yellow-500 hover:bg-yellow-600 text-white text-center py-3 rounded-lg font-medium transition-colors">
            Edit Sensor
        </a>
        <form action="{{ route('sensors.destroy', $sensor) }}" method="POST" onsubmit="return confirm('Hapus sensor ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-medium transition-colors">
                Hapus Sensor
            </button>
        </form>
        <a href="{{ route('sensors.index') }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-3 rounded-lg font-medium transition-colors">
            Kembali
        </a>
    </div>
</div>
@endsection
