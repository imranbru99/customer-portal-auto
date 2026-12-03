<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoCrew extends Model
{
    protected $table = 'b0749_crew';

    protected $fillable = ['phone_no', 'active_crew', 'review_on', 'crew_note', 'shift_name', 'hourly_rate'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
