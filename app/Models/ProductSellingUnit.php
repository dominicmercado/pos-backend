<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSellingUnit extends Model
{
    

    protected $fillable = [
        'product_id',
        'display_name',
        'unit',
        'conversion_qty',
        'price',
        'sku',
        'barcode',
        'is_base_unit',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'unit_id' => 'integer',
        'conversion_qty' => 'decimal:3',
        'price' => 'decimal:2',
        'is_base_unit' => 'boolean',
    ];

      public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
