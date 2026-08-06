<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubjectPolicy
{
    /**
     * ai cũng xem được danh sahcs 
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * ai đăng nhập cũng xem được chi tiết 
     */
    public function view(User $user, Subject $subject): bool
    {
        return true;
    }

    /**
     * Chỉ Teacher và Admin được tạo môn học.
     */
    public function create(User $user): bool
    {
        return $user->isTeacher() || $user->isAdmin();
    }

    /**
     * teacher chỉ sửa được môn học của chính mình, admin sửa all
     */
    public function update(User $user, Subject $subject): bool
    {
        if($user->isAdmin()){
            return true;
        }
        return $user->isTeacher() && $subject->teacher_id === $user->id;
    }

    /**
     * này chỉ xóa 
     */
    public function delete(User $user, Subject $subject): bool
    {
        if($user->isAdmin()){
            return true;
        }
        return $user->isTeacher() && $subject->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Subject $subject): bool
    {
        return $this->delete($user, $subject);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Subject $subject): bool
    {
        return $user->isAdmin();
    }
}
