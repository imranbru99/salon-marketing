<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingDiary extends Model
{
    protected $table = 'b0716_diary';

    protected $fillable = ['next_step', 'happened_on', 'closed_flag', 'entry_body', 'minutes_spent', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
