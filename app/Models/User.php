<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, hasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }
    public function isTeacher(): bool
    {
        return $this->role === UserRole::Teacher;
    }
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class,'teacher_id','id');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class,'teacher_id','id');
    }
    public function rating(): HasMany
    {
        return $this->hasMany(Rating::class,'user_id','id');
    }
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class,'user_id','id');
    }
}
