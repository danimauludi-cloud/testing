<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // No-op duplicate migration (kept for history). Primary migration is 2026_01_09_000001_create_categories_table.php
        return;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        return;
    }
};
