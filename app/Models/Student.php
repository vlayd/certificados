<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends User
{
    // use HasFactory, Notifiable;
    // use SoftDeletes;

    // public $table = 'users';

    // public $fillable = [
    //     'name',
    //     'gender',
    //     'email',
    //     'phone',
    //     'email_verified_at',
    //     'password',
    //     'rule',
    //     'active',
    //     'photo',
    //     'cpf',
    //     'birth',
    //     'rg',
    //     'phone',
    //     'cellphone',
    //     'street',
    //     'number',
    //     'complement',
    //     'neighborhood',
    //     'city',
    //     'state',
    //     'last_login_at',
    //     'zip_code'
    // ];

    // /**
    //  * Get the attributes that should be cast.
    //  *
    //  * @return array<string, string>
    //  */
    // public function casts(): array
    // {
    //     return [
    //         'email_verified_at' => 'datetime',
    //         'password' => 'hashed',
    //     ];
    // }
}
