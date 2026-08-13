<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_id',
        'status',
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id'     => 'integer',
            'subject_id'  => 'integer',
            'enrolled_at' => 'datetime',
        ];
    }

    /**
     * Student đã đăng ký.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Môn học được đăng ký.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // ──────────── Scopes ────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
