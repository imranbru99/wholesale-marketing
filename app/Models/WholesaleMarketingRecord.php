<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingRecord extends Model
{
    protected $table = 'b0814_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'handler_name', 'external_ref', 'source_name'];

    protected $casts = [];
}
