<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standar_biaya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kab_kota', 100);
            $table->string('provinsi', 100)->default('Kalimantan Timur');
            $table->decimal('uang_harian', 15, 2);
            $table->decimal('penginapan', 15, 2);
            $table->timestamps();
            $table->unique(['nama_kab_kota', 'provinsi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standar_biaya');
    }
};