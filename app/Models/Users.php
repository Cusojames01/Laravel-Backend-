<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class Users extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';
    protected $dates = ['deleted_at'];

protected $fillable = [
    'user_id',
    'fullname',
    'sex',
    'birthdate',
    'civil_status',
    'contact_number',
    'email',
    'address',
    'password',
    'personal_picture',
    'valid_id_front',
    'valid_id_back',
    'status',
    'role',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];
}
