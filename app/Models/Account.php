<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Auth\Access\Authorizable;

class Account extends Authenticatable implements AuthorizableContract
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firts_name',
        'last_name',
        'telephone',
        'user',
        'email',
        'password',
        'code',
        'remember_token',
        'active',
        'newsletter'
    ];

    /**
     * The attributes that should be hidden for arrays or JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
