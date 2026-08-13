<?php

namespace App\Policies;

use App\Models\Deck;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DeckPolicy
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

    public function view(User $user, Deck $deck): bool
    {
        if ($user->isTeacher()) {
            return $deck->lesson->subject->teacher_id === $user->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isTeacher();
    }

    public function update(User $user, Deck $deck): bool
    {
        return $user->isTeacher() && $deck->lesson->subject->teacher_id === $user->id;
    }

    public function delete(User $user, Deck $deck): bool
    {
        return $user->isTeacher() && $deck->lesson->subject->teacher_id === $user->id;
    }

    public function restore(User $user, Deck $deck): bool
    {
        return $user->isTeacher() && $deck->lesson->subject->teacher_id === $user->id;
    }

    public function forceDelete(User $user, Deck $deck): bool
    {
        return $user->isTeacher() && $deck->lesson->subject->teacher_id === $user->id;
    }
}
