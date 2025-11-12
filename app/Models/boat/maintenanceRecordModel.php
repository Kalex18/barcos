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


    public function part()
    {
        return $this->belongsTo(partModel::class, 'part_id');

    }
    protected $guarded = [];
}
