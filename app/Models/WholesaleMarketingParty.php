<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingParty extends Model
{
    protected $table = 'b0814_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'quantity_count', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
