<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Enrollment;
use App\Models\Profile;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
        'total_study_time',
        'last_activity_at',
        'points',
        'streak',
        'streak_last_updated_at',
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
            'last_activity_at' => 'datetime',
            'streak_last_updated_at' => 'date',
        ];
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function flashcardReviews()
    {
        return $this->hasMany(FlashcardReview::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Các môn học mà User này dạy (dành cho Teacher).
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    /**
     * Tất cả enrollment của User này (dành cho Student).
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Tiến độ học tập các bài học.
     */
    public function lessonProgresses()
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Các môn học Student đã được approved.
     */
    public function enrolledSubjects()
    {
        return $this->belongsToMany(
            Subject::class,
            'enrollments',
            'user_id',
            'subject_id'
        )->wherePivot('status', 'approved');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Thêm điểm cho user.
     */
    public function addPoints(int $amount)
    {
        $this->points += $amount;
        $this->save();
    }

    /**
     * Cập nhật chuỗi ngày học liên tục.
     */
    public function updateStreak()
    {
        $today = now()->format('Y-m-d');
        
        if (!$this->streak_last_updated_at) {
            $this->streak = 1;
            $this->streak_last_updated_at = $today;
            $this->save();
            return;
        }

        $lastUpdated = $this->streak_last_updated_at->format('Y-m-d');

        if ($lastUpdated === $today) {
            // Already updated today
            return;
        }

        $yesterday = now()->subDay()->format('Y-m-d');

        if ($lastUpdated === $yesterday) {
            // Consecutive day
            $this->streak++;
        } else {
            // Streak broken
            $this->streak = 1;
        }

        $this->streak_last_updated_at = $today;
        $this->save();
    }
}
