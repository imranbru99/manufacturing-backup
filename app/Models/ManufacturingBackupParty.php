<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupParty extends Model
{
    protected $table = 'b0190_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'approved_flag', 'sequence_no'];

    protected $casts = ['approved_flag' => 'boolean'];
}
