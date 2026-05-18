<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'street',
        'city',
        'zip_code',
        'phone_number',
    ];

    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class, 'supplier_id');
    }
}
