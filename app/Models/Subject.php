<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Enrollment;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'teacher_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'level',
        'status',
    ];

    /**
     * Tự động cast kiểu dữ liệu.
     */
    protected function casts(): array
    {
        return [
            'teacher_id' => 'integer',
        ];
    }

    /**
     * Giáo viên phụ trách môn học.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Danh sách bài học thuộc môn học.
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'subject_id');
    }

    /**
     * Tất cả enrollment của môn học này.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Danh sách Student đã được approved vào môn học.
     */
    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'enrollments',
            'subject_id',
            'user_id'
        )->wherePivot('status', 'approved');
    }
}
