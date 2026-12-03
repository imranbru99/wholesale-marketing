<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingDiary extends Model
{
    protected $table = 'b0814_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'witness_name', 'minutes_spent', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean'];
}
