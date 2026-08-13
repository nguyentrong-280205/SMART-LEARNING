<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class QuestionPolicy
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

    public function view(User $user, Question $question): bool
    {
        if ($user->isTeacher()) {
            return $question->quiz->lesson->subject->teacher_id === $user->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isTeacher();
    }

    public function update(User $user, Question $question): bool
    {
        return $user->isTeacher() && $question->quiz->lesson->subject->teacher_id === $user->id;
    }

    public function delete(User $user, Question $question): bool
    {
        return $user->isTeacher() && $question->quiz->lesson->subject->teacher_id === $user->id;
    }

    public function restore(User $user, Question $question): bool
    {
        return $user->isTeacher() && $question->quiz->lesson->subject->teacher_id === $user->id;
    }

    public function forceDelete(User $user, Question $question): bool
    {
        return $user->isTeacher() && $question->quiz->lesson->subject->teacher_id === $user->id;
    }
}
