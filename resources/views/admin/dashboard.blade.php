@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
    <style>
        .admin-hero {
            background: linear-gradient(135deg, #0f172a 0%, #0d6efd 62%, #16a34a 100%);
            border-radius: 18px;
            color: #ffffff;
            overflow: hidden;
            position: relative;
        }

        .admin-hero::after {
            content: "";
            position: absolute;
            inset: auto -80px -120px auto;
            width: 280px;
            height: 280px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
        }

        .metric-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }

        .metric-icon {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.3rem;
        }

        .panel-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }

        .hero-system-time {
            display: inline-flex;
            flex-direction: column;
            gap: 0.15rem;
            border-radius: 18px;
            padding: 1rem 1.15rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
        }
    </style>
@endpush

@section('content')
    <section class="admin-hero p-4 p-lg-5 mb-4">
        <div class="position-relative" style="z-index: 1;">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-4 align-items-lg-end">
                <div>
                    <div class="badge rounded-pill text-bg-light text-primary mb-3">Admin Control Center</div>
                    <h1 class="display-6 fw-semibold mb-2">Dashboard Patroli</h1>
                    <p class="mb-0 text-white-50">Pantau checkpoint, satpam, dan aktivitas scan hari ini dari satu tempat.</p>
                </div>
                <div class="text-lg-end hero-system-time">
                    <div class="small text-white-50">Waktu sistem</div>
                    <div class="fs-5 fw-semibold" data-dashboard-jakarta-clock>-- --- ----, --:--:-- WIB</div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="metric-icon bg-primary-subtle text-primary"><i class="bi bi-geo-alt-fill"></i></div>
                        <span class="badge text-bg-light">Master</span>
                    </div>
                    <div class="text-muted small">Total Checkpoint</div>
                    <div class="display-6 fw-semibold">{{ number_format($totalCheckpoint) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="metric-icon bg-info-subtle text-info"><i class="bi bi-people-fill"></i></div>
                        <span class="badge text-bg-light">Akun</span>
                    </div>
                    <div class="text-muted small">Total Satpam</div>
                    <div class="display-6 fw-semibold">{{ number_format($totalSatpam) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="metric-icon bg-warning-subtle text-warning"><i class="bi bi-qr-code-scan"></i></div>
                        <span class="badge text-bg-light">Hari ini</span>
                    </div>
                    <div class="text-muted small">Total Scan</div>
                    <div class="display-6 fw-semibold">{{ number_format($totalScanToday) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="metric-icon bg-success-subtle text-success"><i class="bi bi-check-circle-fill"></i></div>
                        <span class="badge text-bg-success">Selesai</span>
                    </div>
                    <div class="text-muted small">Sudah Dikunjungi</div>
                    <div class="display-6 fw-semibold text-success">{{ number_format($visitedCheckpointToday) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="card metric-card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="metric-icon bg-danger-subtle text-danger"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <span class="badge text-bg-danger">Perlu cek</span>
                    </div>
                    <div class="text-muted small">Belum Dikunjungi</div>
                    <div class="display-6 fw-semibold text-danger">{{ number_format($unvisitedCheckpointToday) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card panel-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="fw-semibold">Grafik Patrol per Hari</div>
                            <div class="small text-muted">Aktivitas scan selama 7 hari terakhir.</div>
                        </div>
                        <span class="badge rounded-pill text-bg-primary">Live data</span>
                    </div>
                </div>
                <div class="card-body px-4">
                    <canvas id="patrolPerDayChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card panel-card h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="fw-semibold">Scan Terbaru</div>
                    <div class="small text-muted">Aktivitas patroli paling baru.</div>
                </div>
                <div class="card-body px-4">
                    @forelse ($latestPatrolLogs as $patrolLog)
                        <div class="d-flex gap-3 border-bottom pb-3 mb-3">
                            <div class="metric-icon {{ $patrolLog->is_location_valid ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}" style="width: 38px; height: 38px; font-size: 1rem;">
                                <i class="bi {{ $patrolLog->is_location_valid ? 'bi-check2' : 'bi-exclamation-lg' }}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $patrolLog->checkpoint?->location_name ?? '-' }}</div>
                                <div class="small text-muted">{{ $patrolLog->user?->name ?? '-' }} · {{ $patrolLog->scanned_at?->format('d/m/Y H:i') }}</div>
                                <span class="badge {{ $patrolLog->is_location_valid ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $patrolLog->is_location_valid ? 'VALID' : 'DI LUAR AREA' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada data scan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        function updateDashboardJakartaClock() {
            const element = document.querySelector('[data-dashboard-jakarta-clock]');

            if (! element) {
                return;
            }

            const now = new Date();
            const date = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            }).format(now);
            const time = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replace(/\./g, ':');

            element.textContent = `${date}, ${time} WIB`;
        }

        updateDashboardJakartaClock();
        setInterval(updateDashboardJakartaClock, 1000);

        const patrolChartContext = document.getElementById('patrolPerDayChart');

        new Chart(patrolChartContext, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Patrol',
                    data: @json($chartData),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.12)',
                    pointBackgroundColor: '#0d6efd',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return `${context.parsed.y} scan`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(148, 163, 184, 0.18)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
            },
        });
    </script>
@endpush
