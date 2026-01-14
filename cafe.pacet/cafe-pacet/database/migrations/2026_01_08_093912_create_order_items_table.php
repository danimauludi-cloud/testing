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
        // Duplicate migration - no-op. Full migration is 2026_01_09_000005_create_order_items_table.php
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
