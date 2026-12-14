<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kode_anggaran')) {
            Schema::create('kode_anggaran', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pok');
                $table->string('uraian');
                $table->decimal('pagu_anggaran', 15, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_anggaran');
    }
};