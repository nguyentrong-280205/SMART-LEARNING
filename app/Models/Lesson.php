<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject_id',
        'title',
        'slug',
        'description',
        'order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subject_id' => 'integer',
            'order'      => 'integer',
        ];
    }

    /**
     * Môn học chứa bài học này.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * Các nội dung bài học, sắp xếp theo thứ tự.
     */
    public function contents()
    {
        return $this->hasMany(LessonContent::class)
            ->orderBy('order');
    }

    /**
     * Tiến độ học tập của bài học này từ các Student.
     */
    public function progresses()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function decks()
    {
        return $this->hasMany(Deck::class);
    }

    /**
     * Tự động tạo slug duy nhất từ title.
     */
    public static function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}