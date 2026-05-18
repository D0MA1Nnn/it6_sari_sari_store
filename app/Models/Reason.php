<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reason extends Model
{
    use HasFactory;

    protected $table = 'reasons';

    protected $fillable = [
        'title',
    ];

    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class, 'reason_id');
    }
}
