<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'category_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class, 'product_id');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'product_id');
    }

    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class, 'product_id');
    }
}
