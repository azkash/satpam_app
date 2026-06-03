@extends('layouts.admin')

@section('title', 'Edit Checkpoint')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Edit Checkpoint</h1>
        <p class="text-muted mb-0">Perubahan data akan memperbarui file QR Code di storage.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.checkpoints.update', $checkpoint) }}" method="POST">
                @method('PUT')
                @include('admin.checkpoints._form', ['submitLabel' => 'Update Checkpoint'])
            </form>
        </div>
    </div>
@endsection
