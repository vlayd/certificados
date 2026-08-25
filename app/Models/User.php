<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Notifications\Notifiable;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Override;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    use SoftDeletes;

    public $table = 'users';

    public $fillable = [
        'name',
        'gender',
        'birth',
        'email',
        'phone',
        'photo',
        'password',
        'cpf',
        'institution',
        'profession',
        'type',
        'city',
        'email_verified_at',
        'remember_token',
        'active',
        'created_at',
        'updated_at',
        'deleted_at',
        'last_login_at',
        'rule',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    #[Override]
    public function canAccessPanel(Panel $panel): bool
    {
        $active = $this->active;
        if (!$active) {
            Filament::auth()->logout();
            session()->invalidate();
            session()->regenerateToken();
        }
        DB::table('users')
            ->where('id', $this->id)
            ->update(['last_login_at' => now()]);

        return $active;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        // Altere 'avatar_url' para o nome da coluna que você usa no banco
        // dd(Storage::url($this->photo));
        if (!empty($this->photo)) {
            return  Storage::url($this->photo);
        }

        // Gera um avatar padrão com as iniciais do nome caso não tenha foto
        // return  Storage::url('storage/images/no-foto2.png');
        return asset('images/no-foto2.png');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }

    public function qtCursosPorInstrutor(int $teacherId)
    {
        return DB::table('courses')->where('teacher_id', $teacherId)->count();
    }

    public function coursess()
    {
        return $this->hasMany(Course::class, 'student_id');
    }
}
