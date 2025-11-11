<?php

namespace App\Models\boat;

use Illuminate\Database\Eloquent\Model;

class partCategoryModel extends Model
{

    protected $table = 'boat_part_category';

    protected $casts = [
        'extra_data' => 'json',
    ];
    protected $guarded = [];

      public function parts()
    {
        return $this->hasMany(partModel::class, 'category_id');
    }

}
