<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Create the report schema for report-related tables.
     */
    public function up(): void
    {
        DB::statement('CREATE SCHEMA IF NOT EXISTS rpt');
    }

    /**
     * Drop the report schema on migration rollback.
     */
    public function down(): void
    {
        DB::statement('DROP SCHEMA IF EXISTS rpt');
    }
};
