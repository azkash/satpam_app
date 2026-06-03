<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patrol_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('checkpoint_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamp('scanned_at');
            $table->decimal('scan_latitude', 10, 7);
            $table->decimal('scan_longitude', 10, 7);
            $table->boolean('is_location_valid')->default(false);
            $table->decimal('distance_from_checkpoint', 10, 2)->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('checkpoint_id');
            $table->index('scanned_at');
            $table->index('is_location_valid');
            $table->index(['user_id', 'scanned_at']);
            $table->index(['checkpoint_id', 'scanned_at']);
            $table->index(['user_id', 'checkpoint_id', 'scanned_at'], 'patrol_user_checkpoint_time_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patrol_logs');
    }
};
