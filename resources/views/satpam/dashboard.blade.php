@extends('layouts.satpam')

@section('title', 'Dashboard Satpam')

@push('styles')
    <style>
        .satpam-hero-card {
            border: 0;
            border-radius: 22px;
            background: linear-gradient(135deg, #0d6efd 0%, #0ea5e9 58%, #22c55e 100%);
            color: #ffffff;
            box-shadow: 0 16px 34px rgba(13, 110, 253, 0.22);
            overflow: hidden;
            position: relative;
        }

        .satpam-hero-card::after {
            content: "";
            position: absolute;
            right: -72px;
            bottom: -96px;
            width: 220px;
            height: 220px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
        }

        .satpam-stat-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }

        .satpam-stat-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.2rem;
        }

        .history-list-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }

        @media (max-width: 767.98px) {
            .satpam-dashboard-title {
                display: none;
            }

            .mobile-stat-number {
                font-size: 1.85rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="satpam-dashboard-title d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard Satpam</h1>
            <p class="text-muted mb-0">Ringkasan patroli Anda hari ini.</p>
        </div>
        <a href="{{ route('satpam.scan.index') }}" class="btn btn-primary d-none d-lg-inline-flex">Scan QR Sekarang</a>
    </div>

    <section class="satpam-hero-card p-4 mb-4">
        <div class="position-relative" style="z-index: 1;">
            <div class="d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="small text-white-50 mb-1">Selamat bertugas</div>
                    <h2 class="h4 fw-semibold mb-2">{{ auth()->user()?->name }}</h2>
                    <p class="mb-0 text-white-50">Pastikan setiap checkpoint discan dari lokasi yang benar.</p>
                </div>
                <div class="rounded-4 bg-white bg-opacity-25 p-3">
                    <i class="bi bi-shield-check fs-2"></i>
                </div>
            </div>

            <a href="{{ route('satpam.scan.index') }}" class="btn btn-light text-primary fw-semibold rounded-pill mt-4 px-4 d-lg-none">
                <i class="bi bi-qr-code-scan me-2"></i>Scan QR
            </a>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card satpam-stat-card h-100">
                <div class="card-body">
                    <div class="satpam-stat-icon bg-primary-subtle text-primary mb-3"><i class="bi bi-qr-code-scan"></i></div>
                    <div class="text-muted small">Scan Hari Ini</div>
                    <div class="display-6 fw-semibold mobile-stat-number">{{ number_format($totalScanToday) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card satpam-stat-card h-100">
                <div class="card-body">
                    <div class="satpam-stat-icon bg-success-subtle text-success mb-3"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="text-muted small">Scan Valid</div>
                    <div class="display-6 fw-semibold text-success mobile-stat-number">{{ number_format($validScanToday) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card satpam-stat-card h-100">
                <div class="card-body">
                    <div class="satpam-stat-icon bg-warning-subtle text-warning mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    <div class="text-muted small">Di Luar Area</div>
                    <div class="display-6 fw-semibold text-warning mobile-stat-number">{{ number_format($invalidScanToday) }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card satpam-stat-card h-100">
                <div class="card-body">
                    <div class="satpam-stat-icon bg-info-subtle text-info mb-3"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="text-muted small">Checkpoint Aktif</div>
                    <div class="display-6 fw-semibold mobile-stat-number">{{ number_format($totalActiveCheckpoint) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card history-list-card">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-semibold">Riwayat Scan Terbaru</div>
                    <div class="small text-muted">Aktivitas terakhir dari akun Anda.</div>
                </div>
                <a href="{{ route('satpam.history.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat semua</a>
            </div>
        </div>
        <div class="card-body px-4">
            @forelse ($latestPatrolLogs as $patrolLog)
                <div class="d-flex gap-3 border-bottom pb-3 mb-3">
                    <div class="satpam-stat-icon {{ $patrolLog->is_location_valid ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}" style="width: 38px; height: 38px; font-size: 1rem;">
                        <i class="bi {{ $patrolLog->is_location_valid ? 'bi-check2' : 'bi-exclamation-lg' }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $patrolLog->checkpoint?->location_name ?? '-' }}</div>
                        <div class="small text-muted">{{ $patrolLog->scanned_at?->format('d/m/Y H:i:s') }}</div>
                        <div class="mt-1">
                            <span class="badge {{ $patrolLog->is_location_valid ? 'text-bg-success' : 'text-bg-warning' }}">
                                {{ $patrolLog->is_location_valid ? 'VALID' : 'DI LUAR AREA' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-clipboard-check fs-1 d-block mb-2"></i>
                    Belum ada riwayat scan.
                </div>
            @endforelse
        </div>
    </div>
@endsection
