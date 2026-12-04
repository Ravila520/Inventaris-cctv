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
        Schema::create('cctv_devices', function (Blueprint $table) {
            $table->id();
            $table->string('camera_name');
            $table->string('ip_address'); // Non-unique untuk mendukung multiple channel / IP sama
            $table->string('area_zone');
            $table->string('device_model')->nullable();
            $table->enum('camera_type', ['Biasa', 'Thermal'])->default('Biasa');
            $table->enum('status', ['Online', 'Offline'])->default('Online');
            $table->string('last_checked')->default('100%');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cctv_devices');
    }
};
