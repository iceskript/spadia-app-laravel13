<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->change();
            $table->decimal('longitude', 10, 7)->nullable()->change();
            $table->timestamp('device_timestamp')->nullable()->change();
        });
    }

    public function down(): void
    {
        $hasDocumentsWithoutLocation = DB::table('dokumen')
            ->where(function ($query) {
                $query->whereNull('latitude')
                    ->orWhereNull('longitude')
                    ->orWhereNull('device_timestamp');
            })
            ->exists();

        if ($hasDocumentsWithoutLocation) {
            throw new \RuntimeException('Location metadata cannot be made required while location-free documents exist.');
        }

        Schema::table('dokumen', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable(false)->change();
            $table->decimal('longitude', 10, 7)->nullable(false)->change();
            $table->timestamp('device_timestamp')->nullable(false)->change();
        });
    }
};
