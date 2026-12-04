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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('technician_name'); // Nama Petugas (e.g. Azizil Alim Alamsyah, Nanda Sanjaya)
            $table->date('activity_date');     // Tanggal Kegiatan
            $table->text('activity_description'); // Rincian Kegiatan
            $table->text('remarks')->nullable();  // Keterangan / Hasil
            $table->string('period')->nullable(); // Periode PM (e.g. "Oktober 2026")
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
