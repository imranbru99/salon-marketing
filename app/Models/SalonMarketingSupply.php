<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingSupply extends Model
{
    protected $table = 'b0716_supply';

    protected $fillable = ['item_name', 'lead_days', 'preferred', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
