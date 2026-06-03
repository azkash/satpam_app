<?php

namespace App\Http\Controllers\Satpam;

use App\Http\Controllers\Controller;
use App\Models\Checkpoint;
use App\Models\PatrolLog;
use App\Services\LocationValidationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function __construct(
        private readonly LocationValidationService $locationValidationService
    ) {
    }

    public function index(): View
    {
        return view('satpam.scan.index', [
            'initialQrData' => null,
        ]);
    }

    public function direct(string $qrToken): View
    {
        return view('satpam.scan.index', [
            'initialQrData' => $qrToken,
        ]);
    }

    public function checkpoint(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_data' => ['required', 'string'],
        ]);

        $qrToken = $this->extractQrToken($data['qr_data']);

        $checkpoint = Checkpoint::query()
            ->where('qr_token', $qrToken)
            ->where('status', 'active')
            ->first();

        if (! $checkpoint) {
            return response()->json([
                'message' => 'QR Code tidak valid atau checkpoint nonaktif.',
            ], 404);
        }

        return response()->json([
            'checkpoint' => [
                'id' => $checkpoint->id,
                'code' => $checkpoint->code,
                'location_name' => $checkpoint->location_name,
                'latitude' => $checkpoint->latitude,
                'longitude' => $checkpoint->longitude,
                'valid_radius' => $checkpoint->valid_radius,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'checkpoint_id' => ['required', 'exists:checkpoints,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'waktu_scan' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $checkpoint = Checkpoint::query()
            ->where('id', $data['checkpoint_id'])
            ->where('status', 'active')
            ->firstOrFail();

        $locationValidation = $this->locationValidationService->validate(
            (float) $checkpoint->latitude,
            (float) $checkpoint->longitude,
            (float) $data['latitude'],
            (float) $data['longitude'],
            (int) $checkpoint->valid_radius,
        );

        $patrolLog = PatrolLog::create([
            'user_id' => $request->user()->id,
            'checkpoint_id' => $checkpoint->id,
            'scanned_at' => Carbon::parse($data['waktu_scan']),
            'scan_latitude' => $data['latitude'],
            'scan_longitude' => $data['longitude'],
            'is_location_valid' => $locationValidation['is_valid'],
            'distance_from_checkpoint' => $locationValidation['distance'],
            'note' => $data['note'] ?? null,
        ]);

        return response()->json([
            'message' => 'Data patroli berhasil disimpan.',
            'patrol_log' => [
                'id' => $patrolLog->id,
                'checkpoint' => $checkpoint->location_name,
                'scanned_at' => $patrolLog->scanned_at->format('Y-m-d H:i:s'),
                'distance_from_checkpoint' => $patrolLog->distance_from_checkpoint,
                'is_location_valid' => $patrolLog->is_location_valid,
                'location_status' => $locationValidation['status'],
            ],
        ], 201);
    }

    private function extractQrToken(string $qrData): string
    {
        $path = parse_url($qrData, PHP_URL_PATH);

        if ($path) {
            $segments = array_values(array_filter(explode('/', $path)));
            $lastSegment = end($segments);

            if ($lastSegment) {
                return $lastSegment;
            }
        }

        return trim($qrData);
    }
}
