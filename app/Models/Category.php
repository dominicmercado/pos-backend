<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;


#[Fillable(['name','slug','is_active'])]
class Category extends Model
{
   

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
