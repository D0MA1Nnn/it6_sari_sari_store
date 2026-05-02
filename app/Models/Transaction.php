<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'ProductID',
        'CustomerID',
        'PaymentMethodID',
        'PaymentTermID',
        'Quantity',
        'Price',
        'Total',
    ];

    protected $casts = [
        'Price' => 'decimal:2',
        'Total' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'ProductID');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'CustomerID');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'PaymentMethodID');
    }

    public function paymentTerm(): BelongsTo
    {
        return $this->belongsTo(PaymentTerm::class, 'PaymentTermID');
    }

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'Transaction_ID');
    }
}
