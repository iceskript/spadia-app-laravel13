<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\StatusPerjalanan;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('perjalanan_dinas')) {
            Schema::create('perjalanan_dinas', function (Blueprint $table) {
                $table->id();
                $table->string('no_st');
                $table->string('perihal');
                $table->date('tanggal_mulai');
                $table->date('tanggal_selesai');
                $table->string('status')->default(StatusPerjalanan::DRAFT->value);
                $table->foreignId('pelaksana_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('perjalanan_dinas');
    }
};