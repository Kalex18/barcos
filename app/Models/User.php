<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    protected $table = 'user';
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */



    protected $casts = [
        'extra_data' => 'json',
        'email_verified_at' => 'datetime',

    ];
    protected $guarded = [];

    /*   protected $fillable = [
          'name',
          'email',
          'password',
      ]; */

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */


    public function company()
    {
        return $this->belongsTo(companyModel::class, 'company_id');
    }

    public function rol()
    {
        return $this->belongsTo(rolModel::class, 'rol_id');
    }

}
