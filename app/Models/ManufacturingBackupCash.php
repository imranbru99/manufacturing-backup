<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupCash extends Model
{
    protected $table = 'b0190_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'reference_code', 'chase_on', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
