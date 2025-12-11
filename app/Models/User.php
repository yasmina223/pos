<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;
use Laratrust\Traits\LaratrustUserTrait;



use Illuminate\Database\Eloquent\Model;

// class User extends Authenticatable
class User extends Authenticatable implements LaratrustUser
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRolesAndPermissions;
// use LaratrustUserTrait;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

         // Use Laratrust method to assign role

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'image',
    ];
    // protected $appends = ['image_path'];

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
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];



    public function getFirstNameAttribute($value)
    {
        return ucfirst($value);
    }//end of get first name

    public function getLastNameAttribute($value)
    {
        return ucfirst($value);
    }//end of get last name
    public function getImageAttribute($val)
    {
        return ($val !== null) ? asset('assets/' .$val) : "";

    }

    // public function getImagePathAttribute()
    // {
    //     return asset('uploads/user_images/' . $this->image);

    // }//end of get image path
}
