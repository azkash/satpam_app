@csrf

<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label">Kode Checkpoint</label>
        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $checkpoint->code) }}" placeholder="CP-001" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="location_name" class="form-label">Nama Lokasi</label>
        <input type="text" name="location_name" id="location_name" class="form-control @error('location_name') is-invalid @enderror" value="{{ old('location_name', $checkpoint->location_name) }}" placeholder="Pos Gerbang Utama" required>
        @error('location_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="latitude" class="form-label">Latitude</label>
        <input type="number" step="0.0000001" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $checkpoint->latitude) }}" placeholder="-7.0501234" required>
        @error('latitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="longitude" class="form-label">Longitude</label>
        <input type="number" step="0.0000001" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $checkpoint->longitude) }}" placeholder="110.4091234" required>
        @error('longitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="valid_radius" class="form-label">Radius Valid (meter)</label>
        <input type="number" min="1" max="10000" name="valid_radius" id="valid_radius" class="form-control @error('valid_radius') is-invalid @enderror" value="{{ old('valid_radius', $checkpoint->valid_radius ?? 50) }}" required>
        @error('valid_radius')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" @selected(old('status', $checkpoint->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $checkpoint->status) === 'inactive')>Nonaktif</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Pilih Lokasi Checkpoint</label>
        <div id="checkpoint-map" class="border rounded" style="height: 420px;"></div>
        <div class="form-text">Klik peta untuk mengisi latitude dan longitude checkpoint.</div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('admin.checkpoints.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const radiusInput = document.getElementById('valid_radius');
                const mapElement = document.getElementById('checkpoint-map');

                if (!mapElement || !latitudeInput || !longitudeInput) {
                    return;
                }

                const defaultLatitude = -7.0470350;
                const defaultLongitude = 110.4215570;
                const currentLatitude = parseFloat(latitudeInput.value) || defaultLatitude;
                const currentLongitude = parseFloat(longitudeInput.value) || defaultLongitude;
                const currentRadius = parseInt(radiusInput.value || '50', 10);

                const map = L.map('checkpoint-map').setView([currentLatitude, currentLongitude], 17);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 20,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                const marker = L.marker([currentLatitude, currentLongitude], {
                    draggable: true
                }).addTo(map);

                const radiusCircle = L.circle([currentLatitude, currentLongitude], {
                    radius: currentRadius,
                    color: '#0d6efd',
                    fillColor: '#0d6efd',
                    fillOpacity: 0.12,
                    weight: 2
                }).addTo(map);

                function updateInputs(latlng) {
                    latitudeInput.value = latlng.lat.toFixed(7);
                    longitudeInput.value = latlng.lng.toFixed(7);
                    marker.setLatLng(latlng);
                    radiusCircle.setLatLng(latlng);
                }

                map.on('click', function (event) {
                    updateInputs(event.latlng);
                });

                marker.on('dragend', function (event) {
                    updateInputs(event.target.getLatLng());
                });

                radiusInput.addEventListener('input', function () {
                    radiusCircle.setRadius(parseInt(radiusInput.value || '1', 10));
                });

                setTimeout(function () {
                    map.invalidateSize();
                }, 150);
            });
        </script>
    @endpush
@endonce
