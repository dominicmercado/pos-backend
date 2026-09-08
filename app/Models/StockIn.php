<?php

namespace App\Models;

use Database\Factories\StockInFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockIn extends Model
{
    /** @use HasFactory<StockInFactory> */
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'supplier_id',
        'received_date',
        'total_cost',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'received_date' => 'date',
        'total_cost' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockInItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
