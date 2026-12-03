<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubCrew extends Model
{
    protected $table = 'b0999_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'station_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
