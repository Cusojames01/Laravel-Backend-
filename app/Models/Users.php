<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;


class Users extends Authenticatable

{
    use HasApiTokens, HasFactory, Notifiable;

    // Optional: Tukuyin ang table name kung hindi sumusunod sa naming convention
    protected $table = 'users';

    // Fields na puwedeng i-fill sa mass assignment
    protected $fillable = [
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
    ];

    // Hide sensitive fields
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Auto-cast fields
    protected $casts = [
        'birthdate' => 'date',
    ];
}
