<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleMarketingCash extends Model
{
    protected $table = 'b0814_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'money_note', 'issued_on', 'paid_amount', 'method_name'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
