<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instansi_id')->constrained('instansis')->cascadeOnDelete();
            $table->foreignId('kategori_id')->nullable()->constrained('kategori_surats')->nullOnDelete();
            $table->string('nomor_agenda');
            $table->string('nomor_surat');
            $table->string('asal_surat');
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');
            $table->string('perihal');
            $table->text('ringkasan')->nullable();
            $table->enum('status', ['baru', 'diproses', 'disposisi', 'selesai', 'arsip'])->default('baru');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['instansi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuks');
    }
};
