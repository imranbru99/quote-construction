<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteConstructionParty extends Model
{
    protected $table = 'b0270_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'credit_ok', 'money_amount', 'approved_flag'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
