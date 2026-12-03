<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonMarketingCrew extends Model
{
    protected $table = 'b0716_crew';

    protected $fillable = ['role_title', 'phone_no', 'overtime_ok', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
