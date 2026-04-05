<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $fillable = ['shop', 'customer_id', 'product_id', 'variant_id'];

    protected $casts = [
        'product_id' => 'integer',
        'variant_id' => 'integer',
    ];
}
