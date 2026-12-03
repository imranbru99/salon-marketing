<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingParty extends Model
{
    protected $table = 'b0716_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'quantity_count', 'money_amount', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
