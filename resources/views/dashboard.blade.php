@extends('layouts.app')

@section('title', 'Dashboard Monitoring')

@section('content')
    <style>
        :root {
            --primary: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --purple: #8b5cf6;
            --cyan: #06b6d4;
            --pink: #ec4899;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
            background: var(--bg-light);
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            margin-left: 0;
        }

        .dashboard-header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .welcome-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.25rem;
        }

        .welcome-subtitle {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin: 0;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-box {
            background: white;
            padding: 1.25rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-icon-box.blue {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
        }

        .stat-icon-box.cyan {
            background: rgba(6, 182, 212, 0.1);
            color: var(--cyan);
        }

        .stat-icon-box.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .stat-info h4 {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 0 0 0.25rem;
            font-weight: 600;
        }

        .stat-info p {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            line-height: 1;
        }

        .stat-info p.green {
            color: var(--success);
        }

        .stat-info p.blue {
            color: var(--primary);
        }

        .stat-info p.cyan {
            color: var(--cyan);
        }

        .stat-info p.orange {
            color: var(--warning);
        }

        .connection-status {
            background: white;
            padding: 1.25rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--success);
            color: white;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .server-info {
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .sensor-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .sensor-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .sensor-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .sensor-icon.pink {
            background: rgba(236, 72, 153, 0.1);
            color: var(--pink);
        }

        .sensor-icon.cyan {
            background: rgba(6, 182, 212, 0.1);
            color: var(--cyan);
        }

        .sensor-icon.yellow {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .sensor-icon.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .sensor-label {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .sensor-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .sensor-topic {
            font-size: 0.75rem;
            color: var(--pink);
            font-family: monospace;
        }

        .slider-control {
            margin-top: 1rem;
        }

        .slider-control input[type="range"] {
            width: 100%;
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            outline: none;
            -webkit-appearance: none;
        }

        .slider-control input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--primary);
            cursor: pointer;
        }

        .slider-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .lcd-control {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .lcd-control input {
            flex: 1;
            padding: 0.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }

        .lcd-control button {
            padding: 0.5rem 1rem;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
        }

        .device-table {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 1.5rem;
        }

        .table-header {
            padding: 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h3 {
            margin: 0;
            font-size: 1.125rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem 1.25rem;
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

        .badge-offline {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .badge-online {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .chart-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .chart-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .chart-container {
            position: relative;
            height: 400px;
        }

        @media (max-width: 1200px) {

            .stats-row,
            .sensor-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .stats-row,
            .sensor-cards {
                grid-template-columns: 1fr;
            }

            .connection-status {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="main-content">
            <!-- Header -->
            <div class="dashboard-header">
                <h1 class="welcome-title">Selamat Datang, {{ auth()->user()->name ?? 'Super Admin' }}!</h1>
                <p class="welcome-subtitle">Panel kontrol dan monitoring real-time IoT Anda siap digunakan.</p>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-icon-box green">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M5.636 19.793L20.492 4.936M5.636 4.936L20.492 19.793" />
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4>Broker Status</h4>
                        <p class="green" id="brokerStatus">Online</p>
                    </div>
                </div>

                <div class="stat-box">
                    <div class="stat-icon-box blue">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4>Total Devices</h4>
                        <p class="blue" id="stat-total">0</p>
                    </div>
                </div>

                <div class="stat-box">
                    <div class="stat-icon-box cyan">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4>Total Sensors</h4>
                        <p class="cyan" id="stat-sensors">0</p>
                    </div>
                </div>

                <div class="stat-box">
                    <div class="stat-icon-box orange">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h4>Last Update</h4>
                        <p class="orange" id="lastUpdate">--:--:--</p>
                    </div>
                </div>
            </div>

            <!-- Connection Status -->
            <div class="connection-status">
                <div>
                    <strong style="color: var(--text-dark); display: block; margin-bottom: 0.25rem;">
                        Status Koneksi Protokol Jaringan
                    </strong>
                    <span class="status-badge">Terhubung Sukses ke Shiftr.io!</span>
                    <span class="server-info" style="margin-left: 1rem;">Server: {{ config('mqtt.host') }}</span>
                </div>
                <button onclick="location.reload()"
                    style="padding: 0.5rem 1rem; background: white; border: 2px solid var(--primary); color: var(--primary); border-radius: 0.5rem; cursor: pointer; font-weight: 600;">
                    ↻ Muat Ulang
                </button>
            </div>

            <!-- Sensor Cards -->
            <div class="sensor-cards">
                <!-- Temperature -->
                <div class="sensor-card">
                    <div class="sensor-icon pink">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 9a4 4 0 100 8 4 4 0 000-8z" />
                            <path
                                d="M12 3v2m0 14v2m8.66-10.34l-1.42 1.42M4.76 17.24l-1.42 1.42M20 12h-2M6 12H4m15.24 5.24l-1.42-1.42M4.76 6.76L3.34 5.34" />
                        </svg>
                    </div>
                    <div class="sensor-label">Temperatur / Suhu</div>
                    <div class="sensor-value" id="tempValue">-- °C</div>
                    <div class="sensor-topic">Topik: iot/sensor/suhu</div>
                </div>

                <!-- Humidity -->
                <div class="sensor-card">
                    <div class="sensor-icon cyan">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0z" />
                        </svg>
                    </div>
                    <div class="sensor-label">Kelembapan Udara</div>
                    <div class="sensor-value" id="humValue">-- %</div>
                    <div class="sensor-topic">Topik: iot/sensor/kelembapan</div>
                </div>

                <!-- Servo Position -->
                <div class="sensor-card">
                    <div class="sensor-icon yellow">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </div>
                    <div class="sensor-label">Posisi Motor Servo</div>
                    <div class="sensor-value" id="servoValue">0°</div>
                    <div class="slider-control">
                        <input type="range" id="servoSlider" min="0" max="180" value="0">
                        <div class="slider-labels">
                            <span>0°</span>
                            <span>180°</span>
                        </div>
                    </div>
                </div>

                <!-- LCD Control -->
                <div class="sensor-card">
                    <div class="sensor-icon green">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                            <line x1="8" y1="21" x2="16" y2="21" />
                            <line x1="12" y1="17" x2="12" y2="21" />
                        </svg>
                    </div>
                    <div class="sensor-label">Kirim Teks ke LCD</div>
                    <div class="lcd-control">
                        <input type="text" id="lcdInput" placeholder="Ketik teks..." maxlength="32">
                        <button onclick="sendLCD()">➤</button>
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">Maksimal 16 Karakter
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">📊 Sensor Data Visualization</h3>
                </div>
                <div class="chart-container">
                    <canvas id="sensorChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ===== GLOBAL VARIABLES =====
        let sensorChart = null;

        // ===== INIT CHART (UPDATED CONFIG) =====
        function initChart() {
            const canvas = document.getElementById('sensorChart');
            if (!canvas) {
                console.error('Canvas not found');
                return;
            }

            const ctx = canvas.getContext('2d');

            sensorChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                            label: 'Temperature (°C)',
                            data: [],
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.2)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            spanGaps: true,
                            interpolatedStepping: false
                        },
                        {
                            label: 'Humidity (%)',
                            data: [],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.2)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            spanGaps: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 13,
                                    weight: '600'
                                },
                                boxWidth: 12
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: {
                                size: 14,
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            suggestedMin: 0,
                            suggestedMax: 100,
                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                padding: 10,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                maxRotation: 45,
                                minRotation: 45,
                                autoSkip: true,
                                maxTicksLimit: 8,
                                padding: 10,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    },
                    elements: {
                        line: {
                            borderCapStyle: 'round',
                            borderJoinStyle: 'round'
                        },
                        point: {
                            hitRadius: 10
                        }
                    }
                }
            });

            console.log('✅ Chart initialized with updated config');
        }

        // ===== FETCH DATA FROM API =====
        function fetchDashboardData() {
            console.log('🔄 Fetching dashboard data...');

            fetch('/api/dashboard/stats')
                .then(res => {
                    if (!res.ok) throw new Error('HTTP error ' + res.status);
                    return res.json();
                })
                .then(data => {
                    console.log('📥 Data received:', data);

                    // Update Stats Cards
                    if (data.stats) {
                        document.getElementById('tempValue').textContent =
                            (data.stats.avg_value || 0).toFixed(1) + ' °C';
                    }

                    // Update Chart & Sensor Values
                    if (data.chart_data && data.chart_data.length > 0) {
                        const chartArray = Array.isArray(data.chart_data) ?
                            data.chart_data :
                            Object.values(data.chart_data);

                        const latestTemp = chartArray.find(item =>
                            item.sensor?.toLowerCase().includes('suhu')
                        );
                        const latestHum = chartArray.find(item =>
                            item.sensor?.toLowerCase().includes('kelembapan')
                        );

                        if (latestTemp) {
                            document.getElementById('tempValue').textContent =
                                parseFloat(latestTemp.value).toFixed(1) + ' °C';
                            console.log('✅ Temp updated:', latestTemp.value);
                        }

                        if (latestHum) {
                            document.getElementById('humValue').textContent =
                                parseFloat(latestHum.value).toFixed(0) + ' %';
                            console.log('✅ Hum updated:', latestHum.value);
                        }

                        // Update Chart
                        updateChartWithData(chartArray);
                    }
                })
                .catch(err => console.error('❌ Fetch error:', err));
        }

        // ===== INIT ON LOAD =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Dashboard loading...');
            initChart();
            fetchDashboardData(); // First fetch

            // Auto-refresh setiap 3 detik
            setInterval(fetchDashboardData, 3000);
            console.log('⏱️ Auto-refresh started (3s interval)');
        });

        // ===== SEND LCD MESSAGE =====
        function sendLCD() {
            const msg = document.getElementById('lcdInput').value.trim();
            if (!msg) {
                alert('Masukkan pesan!');
                return;
            }

            fetch('/mqtt/publish', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        topic: 'iot/lcd/message',
                        message: msg
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('lcdInput').value = '';
                        alert('✅ Pesan terkirim ke LCD!');
                    } else {
                        alert('❌ Gagal: ' + data.message);
                    }
                })
                .catch(err => alert('❌ Error: ' + err));
        }

        // ===== SEND DEVICE COMMAND =====
        function sendCommand(cmd, val) {
            fetch('/mqtt/publish', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        topic: 'iot/control',
                        message: JSON.stringify({
                            cmd,
                            val
                        })
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ Command sent!');
                    } else {
                        alert('❌ Failed: ' + data.message);
                    }
                })
                .catch(err => alert('❌ Error: ' + err));
        }

        document.getElementById('servoSlider')?.addEventListener('input', function(e) {
            document.getElementById('servoValue').textContent = e.target.value + '°';
        });

        document.getElementById('servoSlider')?.addEventListener('change', function(e) {
            sendCommand('set_servo', parseInt(e.target.value));
        });

        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Dashboard loading...');
            initChart();
            fetchDashboardData();
            setInterval(fetchDashboardData, 3000);
        });


        // Update servo value dari API
        function updateServoFromData() {
            // Ambil data servo dari database atau gunakan nilai default
            fetch('/api/dashboard/stats')
                .then(res => res.json())
                .then(data => {
                    // Kalau ada data servo, update slider
                    // Untuk saat ini, kita gunakan nilai dari chart atau default
                    const servoElement = document.getElementById('servoValue');
                    const servoSlider = document.getElementById('servoSlider');

                    if (servoElement && servoSlider) {
                        // Default 0° atau ambil dari data jika ada
                        const servoValue = 0; // Atau ambil dari data.chart_data jika ada
                        servoElement.textContent = servoValue + '°';
                        servoSlider.value = servoValue;
                    }
                })
                .catch(err => console.error('Servo update error:', err));
        }

        // Panggil saat init
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            fetchDashboardData();
            updateServoFromData(); // Tambah ini
            setInterval(fetchDashboardData, 3000);
        });

// ... script yang sudah ada sebelumnya ...

// ===== FITUR SERVO CONTROLLER =====
document.addEventListener('DOMContentLoaded', function() {
    const servoSlider = document.getElementById('servoSlider');
    const servoValueText = document.getElementById('servoValue');

    if (servoSlider) {
        // Saat slider digeser (visual update)
        servoSlider.addEventListener('input', function(e) {
            servoValueText.textContent = e.target.value + '°';
        });

        // Saat slider dilepas (kirim ke Wokwi)
        servoSlider.addEventListener('change', function(e) {
            const angle = e.target.value;

            // Tampilkan status loading di tombol/konsol (opsional)
            console.log("Sending Servo Angle: " + angle);

            // Kirim ke Laravel -> MQTT -> Wokwi
            fetch('/mqtt/publish', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    topic: 'iot/servo/control',
                    message: angle
                })
            })
            .then(res => res.json())
            .then(data => console.log("Servo command sent:", data))
            .catch(err => console.error("Error sending servo:", err));
        });
    }
});

// ===== SERVO SLIDER AJAX =====
const servoSlider = document.getElementById('servoSlider');
const servoValueText = document.getElementById('servoValue');
const SERVO_TOPIC = 'iot/servo/control'; // ✅ Topic constant

if (servoSlider) {
    servoSlider.addEventListener('input', function(e) {
        servoValueText.textContent = e.target.value + '°';
    });

    servoSlider.addEventListener('change', function(e) {
        const angle = parseInt(e.target.value);

        console.log(`📤 Sending to ${SERVO_TOPIC}: ${angle}°`);

        fetch('/servo/control', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                angle: angle,
                topic: SERVO_TOPIC
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                console.log('✅', data.message);
                // Tampilkan notifikasi sukses (opsional)
            } else {
                console.error('❌', data.message);
            }
        })
        .catch(err => {
            console.error('❌ Network error:', err);
        });
    });
}

    </script>
@endsection
