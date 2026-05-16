<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stores a historical product price for a specific date.
 */
class Price extends Model
{
    protected $table = 'price';

    protected $primaryKey = 'price_id';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'price',
        'price_date',
    ];

    /**
     * Get the product related to this price row.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /**
     * Get attribute casts for the model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_date' => 'date',
        ];
    }
}
