@extends('layouts.app')

@section('title', 'Manajemen Sensor')
@section('page-title', 'Manajemen Sensor')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Sensor</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar dan konfigurasi sistem sensor IoT</p>
    </div>
    <a href="{{ route('sensors.create') }}" class="btn-primary px-5 py-2.5 rounded-xl font-medium shadow-lg shadow-blue-500/30 transition-all flex items-center gap-2 hover:-translate-y-0.5">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        Tambah Sensor
    </a>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card 1: Total Sensor -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-400 uppercase tracking-wider mb-1">TOTAL SENSOR</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $sensors->total() }}</h3>
        </div>
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-[#0b1cf2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
            </svg>
        </div>
    </div>

    <!-- Card 2: Sensor Online -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-400 uppercase tracking-wider mb-1">SENSOR ONLINE</p>
            <h3 class="text-3xl font-bold text-green-500">{{ $sensors->where('status', 'online')->count() }}</h3>
        </div>
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
            </svg>
        </div>
    </div>

    <!-- Card 3: Last Update -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-400 uppercase tracking-wider mb-1">TERAKHIR UPDATE</p>
            <h3 class="text-lg font-bold text-slate-800">{{ $lastSensor?->updated_at?->diffForHumans() ?? '-' }}</h3>
        </div>
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-[#0b1cf2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <!-- Search Bar -->
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row gap-4 items-center">
        <div class="relative w-full">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari sensor..."
                       class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0b1cf2] focus:bg-white transition-all">
            </form>
        </div>
        <button type="submit" form="search-form" class="btn-primary px-6 py-3 rounded-xl font-medium w-full sm:w-auto shadow-md shadow-blue-500/20">
            Cari
        </button>
    </div>

    <!-- Table Content -->
    <div class="overflow-x-auto">
        @if($sensors->count() > 0)
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">NAMA SENSOR</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">NILAI</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">SERIAL</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">TOPIC</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">STATUS</th>
                    <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($sensors as $sensor)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center text-[#0b1cf2] font-bold">
                                {{ substr($sensor->nama_sensor, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800">{{ $sensor->nama_sensor }}</div>
                                <div class="text-xs text-slate-500">{{ $sensor->unit ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-slate-700">{{ number_format($sensor->nilai_sensor ?? 0, 2) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-500 font-mono text-sm">{{ $sensor->serial_number ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-slate-500 font-mono text-sm">{{ $sensor->mqtt_topic ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sensor->status === 'online' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ ucfirst($sensor->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('sensors.show', $sensor) }}" class="p-2 text-slate-400 hover:text-[#0b1cf2] transition-colors rounded-lg hover:bg-blue-50" title="Lihat">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            <a href="{{ route('sensors.edit', $sensor) }}" class="p-2 text-slate-400 hover:text-blue-500 transition-colors rounded-lg hover:bg-blue-50" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('sensors.destroy', $sensor) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-red-500 transition-colors rounded-lg hover:bg-red-50" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 mb-1">Belum ada sensor</h3>
            <p class="text-slate-500 mb-6 text-sm">Mulai dengan menambahkan sensor pertama Anda</p>
            <a href="{{ route('sensors.create') }}" class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium shadow-lg shadow-blue-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Sensor
            </a>
        </div>
        @endif
    </div>

    @if($sensors->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $sensors->links() }}
    </div>
    @endif
</div>
@endsection
