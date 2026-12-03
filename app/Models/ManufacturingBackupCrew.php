<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingBackupCrew extends Model
{
    protected $table = 'b0190_crew';

    protected $fillable = ['role_title', 'shift_name', 'active_crew', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
