<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instansi_id')->constrained('instansis')->cascadeOnDelete();
            $table->foreignId('surat_masuk_id')->constrained('surat_masuks')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('disposisis')->nullOnDelete();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->enum('prioritas', ['rendah', 'normal', 'tinggi', 'urgent'])->default('normal');
            $table->date('deadline')->nullable();
            $table->enum('status_tindak_lanjut', ['menunggu', 'proses', 'selesai'])->default('menunggu');
            $table->timestamp('ditindaklanjuti_at')->nullable();
            $table->timestamps();

            $table->index(['instansi_id', 'to_user_id', 'status_tindak_lanjut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
