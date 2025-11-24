<?php

namespace App\Models\boat;

use Illuminate\Database\Eloquent\Model;

class partModel extends Model
{
    protected $table = 'boat_part';

    protected $casts = [
        'extra_data' => 'json',
        'extra_fields' => 'json'

    ];
    protected $guarded = [];


    public function category()
    {
        return $this->belongsTo(partCategoryModel::class, 'category_id');

    }
}
