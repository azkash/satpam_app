@extends('layouts.admin')

@section('title', 'Detail Satpam')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Detail Satpam</h1>
            <p class="text-muted mb-0">{{ $satpam->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.satpams.edit', $satpam) }}" class="btn btn-outline-secondary">Edit</a>
            <a href="{{ route('admin.satpams.index') }}" class="btn btn-outline-primary">Kembali</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Informasi Satpam</div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $satpam->name }}</dd>

                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9">{{ $satpam->email }}</dd>

                <dt class="col-sm-3">Role</dt>
                <dd class="col-sm-9">Satpam</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">
                    <span class="badge {{ $satpam->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $satpam->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Total Scan</dt>
                <dd class="col-sm-9">{{ number_format($satpam->patrol_logs_count) }}</dd>
            </dl>
        </div>
        <div class="card-footer bg-white">
            <form action="{{ route('admin.satpams.destroy', $satpam) }}" method="POST" onsubmit="return confirm('Hapus akun satpam ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Satpam</button>
            </form>
        </div>
    </div>
@endsection
