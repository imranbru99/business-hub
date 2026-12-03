<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubDiary extends Model
{
    protected $table = 'b0999_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'severity', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
