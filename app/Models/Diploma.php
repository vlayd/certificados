<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diploma extends Model
{
    public $fillable = [
        'name',
        'photo',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
