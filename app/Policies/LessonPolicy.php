<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
{
    /**
     * Ai đăng nhập cũng được xem danh sách Lesson.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Admin/Teacher xem tự do.
     * Student phải có enrollment đã duyệt.
     */
    public function view(User $user, Lesson $lesson): bool
    {
        if ($user->isAdmin() || $user->isTeacher()) {
            return true;
        }

        // Student kiểm tra enrollment
        return $user->enrollments()
            ->where('subject_id', $lesson->subject_id)
            ->where('status', 'approved')
            ->exists();
    }

    /**
     * Chỉ Teacher và Admin được tạo Lesson.
     */
    public function create(User $user): bool
    {
        return $user->isTeacher() || $user->isAdmin();
    }

    /**
     * Admin sửa tất cả.
     * Teacher chỉ sửa Lesson thuộc Subject của mình.
     */
    public function update(User $user, Lesson $lesson): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isTeacher()
            && $lesson->subject->teacher_id === $user->id;
    }

    /**
     * Admin xóa tất cả.
     * Teacher chỉ xóa Lesson thuộc Subject của mình.
     */
    public function delete(User $user, Lesson $lesson): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isTeacher()
            && $lesson->subject->teacher_id === $user->id;
    }

    /**
     * Restore.
     */
    public function restore(User $user, Lesson $lesson): bool
    {
        return $this->delete($user, $lesson);
    }

    /**
     * Chỉ Admin được force delete.
     */
    public function forceDelete(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin();
    }
}