@extends('layouts.satpam')

@section('title', 'Riwayat Patroli')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Riwayat Patroli</h1>
            <p class="text-muted mb-0">Daftar scan checkpoint yang pernah Anda lakukan.</p>
        </div>
        <a href="{{ route('satpam.scan.index') }}" class="btn btn-primary d-none d-lg-inline-flex">Scan QR</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Checkpoint</th>
                            <th>Jam Scan</th>
                            <th>Lokasi Scan</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patrolLogs as $patrolLog)
                            <tr>
                                <td>{{ $patrolLog->checkpoint?->location_name ?? '-' }}</td>
                                <td>{{ $patrolLog->scanned_at?->format('d/m/Y H:i:s') }}</td>
                                <td>
                                    <span class="small text-muted">
                                        {{ $patrolLog->scan_latitude }}, {{ $patrolLog->scan_longitude }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $patrolLog->is_location_valid ? 'text-bg-success' : 'text-bg-warning' }}">
                                        {{ $patrolLog->is_location_valid ? 'VALID' : 'DI LUAR AREA' }}
                                    </span>
                                </td>
                                <td>{{ $patrolLog->note ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat patroli.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $patrolLogs->links() }}
        </div>
    </div>
@endsection
