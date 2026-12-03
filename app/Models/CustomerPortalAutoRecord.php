<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoRecord extends Model
{
    protected $table = 'b0749_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'channel_name', 'handler_name', 'external_ref'];

    protected $casts = ['due_on' => 'date'];
}
