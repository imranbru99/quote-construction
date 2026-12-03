<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteConstructionRecord extends Model
{
    protected $table = 'b0270_record';

    protected $fillable = ['quote_no', 'prospect_name', 'valid_until', 'owner_name', 'quantity_count', 'sequence_no'];

    protected $casts = ['valid_until' => 'date'];
}
