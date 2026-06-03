@extends('layouts.admin')

@section('title', 'Kelola Satpam')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kelola Satpam</h1>
            <p class="text-muted mb-0">Tambah dan kelola akun login satpam.</p>
        </div>
        <a href="{{ route('admin.satpams.create') }}" class="btn btn-primary">Tambah Satpam</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.satpams.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-10">
                    <input type="search" name="search" class="form-control" value="{{ $search }}" placeholder="Cari nama atau email satpam">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($satpams as $satpam)
                            <tr>
                                <td class="fw-semibold">{{ $satpam->name }}</td>
                                <td>{{ $satpam->email }}</td>
                                <td>
                                    <span class="badge {{ $satpam->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                        {{ $satpam->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>{{ $satpam->created_at?->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.satpams.show', $satpam) }}" class="btn btn-outline-primary">Detail</a>
                                        <a href="{{ route('admin.satpams.edit', $satpam) }}" class="btn btn-outline-secondary">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada akun satpam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $satpams->links() }}
        </div>
    </div>
@endsection
