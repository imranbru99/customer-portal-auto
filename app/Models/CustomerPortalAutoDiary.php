<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalAutoDiary extends Model
{
    protected $table = 'b0749_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'attachment_ref', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
