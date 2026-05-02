<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $fillable = [
        'FirstName',
        'MiddleName',
        'LastName',
        'ContactNumber',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'CustomerID');
    }

    public function blockLists(): HasMany
    {
        return $this->hasMany(BlockList::class, 'CustomerID');
    }
}
