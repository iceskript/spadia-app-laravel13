<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('pejabat_ttd');
    }

    public function down(): void
    {
        // The removed signature registry is intentionally not recreated.
    }
};
