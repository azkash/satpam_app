@extends('layouts.satpam')

@section('title', 'Scan QR Checkpoint')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h1 class="h3 mb-1">Scan QR Checkpoint</h1>
                <p class="text-muted mb-0">Arahkan kamera ke QR Code checkpoint untuk mencatat patroli.</p>
            </div>

            <div id="scan-alert" class="alert d-none" role="alert"></div>

            <div class="card border-0 shadow-sm mb-4 scanner-card">
                <div class="card-body">
                    <div id="qr-reader" class="mx-auto" style="max-width: 520px;"></div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Data Scan</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Checkpoint</dt>
                        <dd class="col-sm-8" id="checkpoint-name">Belum discan</dd>

                        <dt class="col-sm-4">Latitude Scan</dt>
                        <dd class="col-sm-8" id="scan-latitude">-</dd>

                        <dt class="col-sm-4">Longitude Scan</dt>
                        <dd class="col-sm-8" id="scan-longitude">-</dd>

                        <dt class="col-sm-4">Waktu Scan</dt>
                        <dd class="col-sm-8" id="scan-time">-</dd>

                        <dt class="col-sm-4">Status Lokasi</dt>
                        <dd class="col-sm-8" id="location-status">-</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        window.satpamScanConfig = {
            initialQrData: @json($initialQrData),
            checkpointUrl: @json(route('satpam.scan.checkpoint')),
            storeUrl: @json(route('satpam.scan.store')),
            csrfToken: @json(csrf_token()),
        };
    </script>
    <script src="{{ asset('js/satpam-scan.js') }}"></script>
@endpush
