<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoParty extends Model
{
    protected $table = 'b0749_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'quantity_count', 'money_amount', 'tax_amount'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
