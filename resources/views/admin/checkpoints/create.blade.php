@extends('layouts.admin')

@section('title', 'Tambah Checkpoint')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Tambah Checkpoint</h1>
        <p class="text-muted mb-0">QR Code akan dibuat otomatis setelah data disimpan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.checkpoints.store') }}" method="POST">
                @include('admin.checkpoints._form', ['submitLabel' => 'Simpan Checkpoint'])
            </form>
        </div>
    </div>
@endsection
