@extends('layouts.admin')

@section('title', 'Checkpoint')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Checkpoint</h1>
            <p class="text-muted mb-0">Kelola titik patroli dan QR Code lokasi.</p>
        </div>
        <a href="{{ route('admin.checkpoints.create') }}" class="btn btn-primary">Tambah Checkpoint</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.checkpoints.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-10">
                    <input type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Cari kode atau nama lokasi">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Lokasi</th>
                            <th>Koordinat</th>
                            <th>Radius</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($checkpoints as $checkpoint)
                            <tr>
                                <td class="fw-semibold">{{ $checkpoint->code }}</td>
                                <td>{{ $checkpoint->location_name }}</td>
                                <td>
                                    <span class="small text-muted">
                                        {{ $checkpoint->latitude }}, {{ $checkpoint->longitude }}
                                    </span>
                                </td>
                                <td>{{ $checkpoint->valid_radius }} m</td>
                                <td>
                                    <span class="badge {{ $checkpoint->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $checkpoint->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.checkpoints.show', $checkpoint) }}" class="btn btn-outline-primary">Detail</a>
                                        <a href="{{ route('admin.checkpoints.edit', $checkpoint) }}" class="btn btn-outline-secondary">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada checkpoint.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $checkpoints->links() }}
        </div>
    </div>
@endsection
