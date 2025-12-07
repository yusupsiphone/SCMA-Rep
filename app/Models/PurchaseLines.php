<?php

namespace App\Models;

use App\Models\Item;
use App\Models\Purchase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseLines extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseLinesFactory> */
    use HasFactory;

    public function item(): HasMany
    {
        return $this->hasMany(Item::class);
    }
    

}
