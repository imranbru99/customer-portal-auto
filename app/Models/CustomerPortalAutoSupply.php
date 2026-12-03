<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoSupply extends Model
{
    protected $table = 'b0749_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'preferred', 'supply_note', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
