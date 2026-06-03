<?php

namespace App\Services;

class LocationValidationService
{
    public const STATUS_VALID = 'VALID';
    public const STATUS_OUTSIDE_AREA = 'DI LUAR AREA';

    private const EARTH_RADIUS_IN_METERS = 6371000;

    /**
     * @return array{distance: float, is_valid: bool, status: string}
     */
    public function validate(
        float $checkpointLatitude,
        float $checkpointLongitude,
        float $satpamLatitude,
        float $satpamLongitude,
        int $radiusMeter
    ): array {
        $distance = $this->calculateDistanceInMeters(
            $checkpointLatitude,
            $checkpointLongitude,
            $satpamLatitude,
            $satpamLongitude
        );

        $isValid = $distance <= $radiusMeter;

        return [
            'distance' => round($distance, 2),
            'is_valid' => $isValid,
            'status' => $isValid ? self::STATUS_VALID : self::STATUS_OUTSIDE_AREA,
        ];
    }

    public function calculateDistanceInMeters(
        float $fromLatitude,
        float $fromLongitude,
        float $toLatitude,
        float $toLongitude
    ): float {
        $fromLatitudeRad = deg2rad($fromLatitude);
        $fromLongitudeRad = deg2rad($fromLongitude);
        $toLatitudeRad = deg2rad($toLatitude);
        $toLongitudeRad = deg2rad($toLongitude);

        $latitudeDelta = $toLatitudeRad - $fromLatitudeRad;
        $longitudeDelta = $toLongitudeRad - $fromLongitudeRad;

        $haversine = pow(sin($latitudeDelta / 2), 2)
            + cos($fromLatitudeRad)
            * cos($toLatitudeRad)
            * pow(sin($longitudeDelta / 2), 2);

        $centralAngle = 2 * asin(sqrt($haversine));

        return self::EARTH_RADIUS_IN_METERS * $centralAngle;
    }
}
