<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->string('trip_id')->nullable();
            $table->timestamp('begin')->nullable();
            $table->timestamp('end')->nullable();
            $table->decimal('distance', 10, 2)->nullable();
            $table->integer('duration')->nullable();
            $table->decimal('avg_speed', 8, 2)->nullable();
            $table->decimal('max_speed', 8, 2)->nullable();
            $table->json('route_coordinates')->nullable();
            $table->json('flespi_data')->nullable();
            $table->timestamps();

            $table->index(['device_id', 'begin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
