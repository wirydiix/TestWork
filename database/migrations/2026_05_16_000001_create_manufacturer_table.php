<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the manufacturer dictionary table.
     */
    public function up(): void
    {
        Schema::create('manufacturer', function (Blueprint $table): void {
            $table->id('manufacturer_id');
            $table->string('manufacturer_name');
        });
    }

    /**
     * Drop the manufacturer dictionary table.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturer');
    }
};
