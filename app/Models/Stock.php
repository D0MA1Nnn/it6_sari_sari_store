<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';

    protected $fillable = [
        'product_id',
        'selling_price',
        'stock_quantity',
        'status',
        'version',
    ];

    protected static function booted(): void
    {
        static::creating(function (Stock $stock): void {
            if ($stock->version === null) {
                $stock->version = 1;
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
