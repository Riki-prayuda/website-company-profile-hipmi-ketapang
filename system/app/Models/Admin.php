<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model implements Authenticatable
{
    use HasFactory, AuthenticatableTrait;

    protected $table = 'admin';

    protected $fillable = [
        'nama_admin',
        'email',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
