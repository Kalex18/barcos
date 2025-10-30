<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class companyModel extends Model
{
    protected $table = 'company';

    protected $casts = [
        'extra_data' => 'json',
    ];

    protected $guarded = [];
}
