<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class Course extends Model
{
    use HasFactory, Notifiable;
    use SoftDeletes;

    public $fillable = [
        'name',
        'description',
        'desc_diploma',
        'conteudo_diploma',
        'photo',
        'start_date',
        'last_date',
        'teacher',
        'location',
        'active',
        'duration',
        'status',
        'diploma_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function qtInscritosPorCurso(int $courseId)
    {
        return DB::table('course_student')->where('course_id', $courseId)->count();
    }

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }

    public function diploma()
    {
        return $this->belongsTo(Diploma::class);
    }
}
