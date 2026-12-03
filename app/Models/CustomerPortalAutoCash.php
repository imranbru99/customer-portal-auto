<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoCash extends Model
{
    protected $table = 'b0749_cash';

    protected $fillable = ['payer_name', 'money_state', 'chase_on', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
