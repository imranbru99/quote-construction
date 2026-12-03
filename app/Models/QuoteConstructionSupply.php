<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteConstructionSupply extends Model
{
    protected $table = 'b0270_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'preferred', 'min_order', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
