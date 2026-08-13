<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class QuizPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isTeacher();
    }

    public function view(User $user, Quiz $quiz): bool
    {
        if ($user->isTeacher()) {
            return $quiz->lesson->subject->teacher_id === $user->id;
        }
        // Cho Student xem nếu được enroll và quiz published
        return false; // Student xem qua StudentLearningController, không dùng QuizController
    }

    public function create(User $user): bool
    {
        return $user->isTeacher();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->isTeacher() && $quiz->lesson->subject->teacher_id === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->isTeacher() && $quiz->lesson->subject->teacher_id === $user->id;
    }

    public function restore(User $user, Quiz $quiz): bool
    {
        return $user->isTeacher() && $quiz->lesson->subject->teacher_id === $user->id;
    }

    public function forceDelete(User $user, Quiz $quiz): bool
    {
        return $user->isTeacher() && $quiz->lesson->subject->teacher_id === $user->id;
    }
}
