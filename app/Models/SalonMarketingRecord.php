<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingRecord extends Model
{
    protected $table = 'b0716_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'priority_band', 'channel_name', 'condition_note'];

    protected $casts = ['retail_added' => 'boolean'];
}
