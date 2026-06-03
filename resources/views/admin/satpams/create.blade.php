@extends('layouts.admin')

@section('title', 'Tambah Satpam')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Tambah Satpam</h1>
        <p class="text-muted mb-0">Buat akun baru agar satpam dapat login dan melakukan scan QR.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.satpams.store') }}" method="POST">
                @include('admin.satpams._form', ['submitLabel' => 'Simpan Satpam'])
            </form>
        </div>
    </div>
@endsection
