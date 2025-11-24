<?php

namespace App\Models\boat;

use Illuminate\Database\Eloquent\Model;

class partCategoryModel extends Model
{

    protected $table = 'machine';

    protected $casts = [
        'extra_data' => 'json',
        'extra_fields'=>'json'
    ];
    protected $guarded = [];

    public function parts()
    {
        return $this->hasMany(partModel::class, 'category_id');
    }

}
