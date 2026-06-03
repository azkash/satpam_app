<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatrolLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'checkpoint_id',
        'scanned_at',
        'scan_latitude',
        'scan_longitude',
        'is_location_valid',
        'distance_from_checkpoint',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'scanned_at' => 'datetime',
            'scan_latitude' => 'decimal:7',
            'scan_longitude' => 'decimal:7',
            'is_location_valid' => 'boolean',
            'distance_from_checkpoint' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function checkpoint(): BelongsTo
    {
        return $this->belongsTo(Checkpoint::class);
    }
}
