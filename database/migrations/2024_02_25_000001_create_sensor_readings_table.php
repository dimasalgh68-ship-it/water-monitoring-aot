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
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();
            $table->string('device_id')->default('device_01');
            $table->decimal('ph', 5, 2);
            $table->decimal('tds', 8, 2);
            $table->decimal('turbidity', 8, 2);
            $table->integer('timestamp');
            $table->string('quality_level')->nullable();
            $table->integer('quality_score')->nullable();
            $table->timestamps();
            
            $table->index(['device_id', 'created_at']);
            $table->index('timestamp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};
