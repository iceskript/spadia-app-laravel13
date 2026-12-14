<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('baris_matriks', function (Blueprint $table) {
            $table->foreignId('standar_biaya_id')
                ->nullable()
                ->constrained('standar_biaya')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('baris_matriks', function (Blueprint $table) {
            $table->dropForeign(['standar_biaya_id']);
            $table->dropColumn('standar_biaya_id');
        });
    }
};