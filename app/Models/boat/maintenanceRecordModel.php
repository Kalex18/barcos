<?php

namespace App\Models\boat;

use Illuminate\Database\Eloquent\Model;

class maintenanceRecordModel extends Model
{
    //

    protected $table = 'boat_maintenance_record';

    protected $casts = [
        'extra_data' => 'json',

    ];
    protected $guarded = [];
}
