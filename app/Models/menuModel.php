<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class menuModel extends Model
{
    protected $table = 'menu';

    protected $guarded = [];

  public function menu_padre()
    {
        return $this->belongsTo(menuModel::class, 'parent_id');
    }

    public function submenus()
    {
        return $this->hasMany(menuModel::class, 'parent_id')->where('level', 2)->OrderBy('order');
    }

    public function submenus3()
    {
        return $this->hasMany(menuModel::class, 'parent_id')->where('level', 3)->OrderBy('order');
    }

}
