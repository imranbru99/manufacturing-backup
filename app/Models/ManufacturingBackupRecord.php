<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupRecord extends Model
{
    protected $table = 'b0190_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'opened_on', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
