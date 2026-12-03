<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubParty extends Model
{
    protected $table = 'b0999_party';

    protected $fillable = ['account_name', 'phone_no', 'open_balance', 'since_on', 'priority_band', 'renewal_on'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date', 'renewal_on' => 'date'];
}
