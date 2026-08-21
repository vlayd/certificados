<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Course extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    public $fillable = [
        'name',
        'description',
        'photo',
        'start_date',
        'last_date',
        'teacher',
        'location',
        'active',
        'duration',
        'status',
        'diploma',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function students()
    {
        return $this->hasMany(Course::class, 'course_id');
    }
}
