<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingCash extends Model
{
    protected $table = 'b0716_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
