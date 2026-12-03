<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupDiary extends Model
{
    protected $table = 'b0190_diary';

    protected $fillable = ['owner_name', 'location_name', 'attachment_ref', 'cost_impact', 'next_step', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
