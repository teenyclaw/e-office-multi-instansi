<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_counters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instansi_id')->constrained('instansis')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_surats')->nullOnDelete();
            $table->unsignedInteger('tahun');
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();

            $table->unique(['instansi_id', 'kategori_id', 'tahun', 'jenis'], 'nomor_counter_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_counters');
    }
};
