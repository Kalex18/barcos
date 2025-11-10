<?php

namespace App\Models\boat;

use Illuminate\Database\Eloquent\Model;

class boatModel extends Model
{
    protected $table = 'boat';

    
    protected $casts = [
        'extra_data' => 'json',

    ];
    protected $guarded = [];
}
