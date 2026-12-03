<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingSupply extends Model
{
    protected $table = 'b0814_supply';

    protected $fillable = ['warehouse_name', 'pack_qty', 'last_cost', 'lead_days', 'preferred', 'min_order'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
