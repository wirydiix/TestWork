<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the product price history table.
     */
    public function up(): void
    {
        Schema::create('price', function (Blueprint $table): void {
            $table->id('price_id');
            $table->foreignId('product_id')
                ->constrained('product', 'product_id')
                ->cascadeOnDelete();
            $table->decimal('price', 12, 2);
            $table->date('price_date');

            $table->index(
                ['product_id', 'price_date', 'price', 'price_id'],
                'price_product_date_price_id_idx'
            );
        });
    }

    /**
     * Drop the product price history table.
     */
    public function down(): void
    {
        Schema::dropIfExists('price');
    }
};
