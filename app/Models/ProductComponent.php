<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ProductComponent extends Model
{
    protected $fillable = [
        'component_product_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function componentProduct(): BelongsTo
    {
        return $this->belongsTo(
            Product::class,
            'component_product_id'
        );
    }
}
