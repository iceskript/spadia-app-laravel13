<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('baris_matriks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perjalanan_id')->constrained('perjalanan_dinas')->onDelete('cascade');
            $table->foreignId('kode_anggaran_id')->constrained('kode_anggaran')->onDelete('restrict');
            $table->string('kegiatan');
            $table->string('tujuan');
            $table->integer('jumlah_oh');
            $table->decimal('uh_rencana', 15, 2);
            $table->decimal('representatif_rencana', 15, 2);
            $table->decimal('transport_rencana', 15, 2);
            $table->decimal('penginapan_rencana', 15, 2);
            $table->decimal('uh_realisasi', 15, 2)->nullable();
            $table->decimal('transport_realisasi', 15, 2)->nullable();
            $table->decimal('penginapan_realisasi', 15, 2)->nullable();
            $table->text('catatan_realisasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('baris_matriks');
    }
};