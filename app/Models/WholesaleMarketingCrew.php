<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingCrew extends Model
{
    protected $table = 'b0814_crew';

    protected $fillable = ['skill_name', 'review_on', 'badge_code', 'emergency_name', 'shift_name', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'active_crew' => 'boolean'];
}
