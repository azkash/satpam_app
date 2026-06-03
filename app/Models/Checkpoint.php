<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Checkpoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'location_name',
        'latitude',
        'longitude',
        'valid_radius',
        'qr_token',
        'qr_code_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'valid_radius' => 'integer',
        ];
    }

    public function getQrUrlAttribute(): string
    {
        return url('/satpam/scan/'.$this->qr_token);
    }

    public function getQrCodeUrlAttribute(): ?string
    {
        if (! $this->qr_code_path) {
            return null;
        }

        return '/storage/'.ltrim($this->qr_code_path, '/');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function patrolLogs(): HasMany
    {
        return $this->hasMany(PatrolLog::class);
    }
}
