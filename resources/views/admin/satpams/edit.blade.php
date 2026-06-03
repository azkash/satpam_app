@extends('layouts.admin')

@section('title', 'Edit Satpam')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Edit Satpam</h1>
        <p class="text-muted mb-0">{{ $satpam->name }}</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.satpams.update', $satpam) }}" method="POST">
                @method('PUT')
                @include('admin.satpams._form', ['submitLabel' => 'Update Satpam'])
            </form>
        </div>
    </div>
@endsection
