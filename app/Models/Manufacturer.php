<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a product manufacturer from the manufacturer dictionary.
 */
class Manufacturer extends Model
{
    protected $table = 'manufacturer';

    protected $primaryKey = 'manufacturer_id';

    public $timestamps = false;

    protected $fillable = [
        'manufacturer_name',
    ];

    /**
     * Get products created by the manufacturer.
     *
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'manufacturer_id', 'manufacturer_id');
    }
}
