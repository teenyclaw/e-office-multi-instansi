<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instansi_id')->constrained('instansis')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_surats')->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('template_surats')->nullOnDelete();
            $table->string('nomor_surat')->nullable();
            $table->string('tujuan');
            $table->string('perihal');
            $table->longText('isi')->nullable();
            $table->enum('status', ['draft', 'review', 'ditandatangani', 'dikirim', 'arsip'])->default('draft');
            $table->foreignId('ttd_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditandatangani_at')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['instansi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
