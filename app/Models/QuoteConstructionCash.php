<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteConstructionCash extends Model
{
    protected $table = 'b0270_cash';

    protected $fillable = ['payer_name', 'paid_amount', 'money_state', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
