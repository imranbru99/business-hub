<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubCash extends Model
{
    protected $table = 'b0999_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
