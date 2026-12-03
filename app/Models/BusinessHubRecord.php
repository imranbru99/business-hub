<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubRecord extends Model
{
    protected $table = 'b0999_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'location_name', 'window_start', 'renewal_on'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
