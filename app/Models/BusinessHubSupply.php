<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHubSupply extends Model
{
    protected $table = 'b0999_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'min_order', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
