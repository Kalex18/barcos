<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class departamentModel extends Model
{
    protected $table = "departament";


    protected $casts = [
        'extra_data' => 'json',

    ];
    protected $guarded = [];
}
