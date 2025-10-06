<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable =[
        'title',
        'description',
        'price',
        'is_published',
        'category_id',
        'teacher_id',
    ];
    public function users():BelongsTo
    {
        return $this->belongsTo(User::class,'teacher_id','id');
    }
    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class,'category_id','id');
    }
    public function lesson():hasMany
    {
        return $this->hasMany(Lesson::class,'course_id','id');
    }
    public function comments():hasMany
    {
        return $this->hasMany(Comment::class,'course_id','id');
    }
    public function rating():hasMany
    {
        return $this->hasMany(Rating::class,'course_id','id');
    }
    public function enrollment():hasMany
    {
        return $this->hasMany(Enrollment::class,'course_id','id');
    }
}
