@extends('layouts.admin')

@section('title', 'Detail Checkpoint')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-4">
        <div>
            <h1 class="h3 mb-1">Detail Checkpoint</h1>
            <p class="text-muted mb-0">{{ $checkpoint->location_name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.checkpoints.edit', $checkpoint) }}" class="btn btn-outline-secondary">Edit</a>
            <a href="{{ route('admin.checkpoints.index') }}" class="btn btn-outline-primary">Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Informasi Checkpoint</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Kode</dt>
                        <dd class="col-sm-8">{{ $checkpoint->code }}</dd>

                        <dt class="col-sm-4">Nama Lokasi</dt>
                        <dd class="col-sm-8">{{ $checkpoint->location_name }}</dd>

                        <dt class="col-sm-4">Latitude</dt>
                        <dd class="col-sm-8">{{ $checkpoint->latitude }}</dd>

                        <dt class="col-sm-4">Longitude</dt>
                        <dd class="col-sm-8">{{ $checkpoint->longitude }}</dd>

                        <dt class="col-sm-4">Radius Valid</dt>
                        <dd class="col-sm-8">{{ $checkpoint->valid_radius }} meter</dd>

                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $checkpoint->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $checkpoint->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>

                        <dt class="col-sm-4">URL Scan</dt>
                        <dd class="col-sm-8">
                            <a href="{{ $checkpoint->qr_url }}" target="_blank" class="link-primary text-break">{{ $checkpoint->qr_url }}</a>
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold">Lokasi Checkpoint</div>
                <div class="card-body">
                    <div id="checkpoint-detail-map" class="border rounded" style="height: 360px;"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white fw-semibold">Aksi</div>
                <div class="card-body d-flex flex-wrap gap-2">
                    <form action="{{ route('admin.checkpoints.regenerate-qr', $checkpoint) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning">Generate Ulang QR</button>
                    </form>

                    <form action="{{ route('admin.checkpoints.destroy', $checkpoint) }}" method="POST" onsubmit="return confirm('Hapus checkpoint ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Checkpoint</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">QR Code</div>
                <div class="card-body text-center">
                    @if ($checkpoint->qr_code_url)
                        <img src="{{ $checkpoint->qr_code_url }}" alt="QR Code {{ $checkpoint->code }}" class="img-fluid border rounded bg-white p-3 mb-3" style="max-width: 320px;">
                        <div>
                            <a href="{{ $checkpoint->qr_code_url }}" download="checkpoint-{{ $checkpoint->code }}.svg" class="btn btn-outline-primary">
                                Download QR Code
                            </a>
                        </div>
                    @else
                        <p class="text-muted mb-0">QR Code belum tersedia.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const latitude = {{ (float) $checkpoint->latitude }};
            const longitude = {{ (float) $checkpoint->longitude }};
            const radius = {{ (int) $checkpoint->valid_radius }};
            const map = L.map('checkpoint-detail-map').setView([latitude, longitude], 17);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([latitude, longitude])
                .addTo(map)
                .bindPopup(@json($checkpoint->code.' - '.$checkpoint->location_name))
                .openPopup();

            L.circle([latitude, longitude], {
                radius: radius,
                color: '#0d6efd',
                fillColor: '#0d6efd',
                fillOpacity: 0.12,
                weight: 2
            }).addTo(map);

            setTimeout(function () {
                map.invalidateSize();
            }, 150);
        });
    </script>
@endpush
