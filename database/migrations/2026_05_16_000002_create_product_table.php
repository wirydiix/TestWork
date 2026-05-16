<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the product catalog table.
     */
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table): void {
            $table->id('product_id');
            $table->string('product_name');
            $table->unsignedBigInteger('category_id');
            $table->foreignId('manufacturer_id')
                ->constrained('manufacturer', 'manufacturer_id')
                ->restrictOnDelete();

            $table->index(
                ['category_id', 'manufacturer_id', 'product_id'],
                'product_category_manufacturer_product_idx'
            );
        });
    }

    /**
     * Drop the product catalog table.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
