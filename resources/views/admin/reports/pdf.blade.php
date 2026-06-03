<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Patroli</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .muted {
            color: #6b7280;
        }

        .summary {
            margin: 14px 0;
            width: 100%;
        }

        .summary td {
            padding: 3px 0;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
        }

        table.report th,
        table.report td {
            border: 1px solid #d1d5db;
            padding: 7px;
            vertical-align: top;
        }

        table.report th {
            background: #f3f4f6;
            font-weight: bold;
            text-align: left;
        }

        .status-valid {
            color: #047857;
            font-weight: bold;
        }

        .status-invalid {
            color: #b45309;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Laporan Patroli Satpam</h1>
    <div class="muted">Dicetak pada {{ $generatedAt->format('d/m/Y H:i:s') }}</div>

    <table class="summary">
        <tr>
            <td style="width: 120px;">Tanggal Mulai</td>
            <td>: {{ ! empty($filters['tanggal_mulai']) ? date('d/m/Y', strtotime($filters['tanggal_mulai'])) : 'Semua' }}</td>
        </tr>
        <tr>
            <td>Tanggal Selesai</td>
            <td>: {{ ! empty($filters['tanggal_selesai']) ? date('d/m/Y', strtotime($filters['tanggal_selesai'])) : 'Semua' }}</td>
        </tr>
        <tr>
            <td>Satpam</td>
            <td>: {{ $satpam?->name ?? 'Semua Satpam' }}</td>
        </tr>
        <tr>
            <td>Total Data</td>
            <td>: {{ $patrolLogs->count() }}</td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th>Nama Satpam</th>
                <th>Checkpoint</th>
                <th>Jam Scan</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($patrolLogs as $patrolLog)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $patrolLog->user?->name ?? '-' }}</td>
                    <td>{{ $patrolLog->checkpoint?->location_name ?? '-' }}</td>
                    <td>{{ $patrolLog->scanned_at?->format('d/m/Y H:i:s') }}</td>
                    <td>
                        Lat: {{ $patrolLog->scan_latitude }}<br>
                        Lng: {{ $patrolLog->scan_longitude }}
                    </td>
                    <td class="{{ $patrolLog->is_location_valid ? 'status-valid' : 'status-invalid' }}">
                        {{ $patrolLog->is_location_valid ? 'VALID' : 'DI LUAR AREA' }}
                    </td>
                    <td>{{ $patrolLog->note ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Data patroli tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
