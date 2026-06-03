@extends('layouts.admin')

@section('title', 'Laporan Patroli')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Laporan Patroli</h1>
            <p class="text-muted mb-0">Filter data patroli dan export ke PDF.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.reports.patrol.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $filters['tanggal_mulai'] ?? '') }}">
                    @error('tanggal_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ old('tanggal_selesai', $filters['tanggal_selesai'] ?? '') }}">
                    @error('tanggal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="satpam_id" class="form-label">Satpam</label>
                    <select name="satpam_id" id="satpam_id" class="form-select @error('satpam_id') is-invalid @enderror">
                        <option value="">Semua Satpam</option>
                        @foreach ($satpams as $satpam)
                            <option value="{{ $satpam->id }}" @selected((string) ($filters['satpam_id'] ?? '') === (string) $satpam->id)>
                                {{ $satpam->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('satpam_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.reports.patrol.index') }}" class="btn btn-outline-secondary">Reset</a>
                    <a href="{{ route('admin.reports.patrol.pdf', request()->query()) }}" class="btn btn-danger">Export PDF</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Data Patroli</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Satpam</th>
                            <th>Checkpoint</th>
                            <th>Jam Scan</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patrolLogs as $patrolLog)
                            <tr>
                                <td>{{ $patrolLog->user?->name ?? '-' }}</td>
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
                                <td colspan="6" class="text-center text-muted py-4">Data patroli tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $patrolLogs->links() }}
        </div>
    </div>
@endsection
