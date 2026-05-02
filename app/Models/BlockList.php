<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockList extends Model
{
    use HasFactory;

    protected $table = 'block_lists';

    protected $fillable = [
        'CustomerID',
        'ViolationID',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'CustomerID');
    }

    public function violation(): BelongsTo
    {
        return $this->belongsTo(Violation::class, 'ViolationID');
    }
}
