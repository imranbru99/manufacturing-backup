<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupSupply extends Model
{
    protected $table = 'b0190_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'lead_days', 'contact_name', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
