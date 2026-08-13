<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    /**
     * Danh sách các enrollments chờ duyệt (Dành cho Teacher/Admin)
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Admin thấy tất cả, Teacher chỉ thấy enrollments của môn mình dạy
        $query = Enrollment::with(['user', 'subject'])
            ->latest();

        if ($user->isTeacher()) {
            $query->whereHas('subject', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            });
        } elseif (!$user->isAdmin()) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $enrollments = $query->paginate(15)->withQueryString();
        
        $subjects = Subject::query()
            ->when($user->isTeacher(), function ($query) use ($user) {
                $query->where('teacher_id', $user->id);
            })
            ->orderBy('title')
            ->get();

        return view('enrollments.index', compact('enrollments', 'subjects'));
    }

    /**
     * Student đăng ký vào một môn học.
     */
    public function store(Request $request, Subject $subject)
    {
        $user = Auth::user();

        if (!$user->isStudent()) {
            return back()->with('error', 'Chỉ học sinh mới có thể đăng ký môn học.');
        }

        // Kiểm tra xem đã đăng ký chưa
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('subject_id', $subject->id)
            ->first();

        if ($existingEnrollment) {
            return back()->with('info', 'Bạn đã đăng ký môn học này rồi. Trạng thái hiện tại: ' . $existingEnrollment->status);
        }

        Enrollment::create([
            'user_id'     => $user->id,
            'subject_id'  => $subject->id,
            'status'      => 'pending',
            'enrolled_at' => now(),
        ]);

        return back()->with('success', 'Đăng ký thành công! Vui lòng chờ giáo viên duyệt.');
    }

    /**
     * Student hủy đăng ký (chỉ khi còn pending).
     */
    public function destroy(Enrollment $enrollment)
    {
        $user = Auth::user();

        if ($enrollment->user_id !== $user->id) {
            abort(403, 'Bạn không thể hủy đăng ký của người khác.');
        }

        if ($enrollment->status !== 'pending') {
            return back()->with('error', 'Không thể hủy đăng ký đã được duyệt hoặc từ chối.');
        }

        $enrollment->delete();

        return back()->with('success', 'Đã hủy đăng ký môn học.');
    }

    /**
     * Teacher/Admin duyệt đăng ký.
     */
    public function approve(Enrollment $enrollment)
    {
        $user = Auth::user();
        
        // Kiểm tra quyền (Admin hoặc Teacher của môn học đó)
        if (!$user->isAdmin() && !($user->isTeacher() && $enrollment->subject->teacher_id === $user->id)) {
            abort(403, 'Bạn không có quyền duyệt đăng ký này.');
        }

        $enrollment->update([
            'status' => 'approved'
        ]);

        return back()->with('success', 'Đã duyệt cho học sinh ' . $enrollment->user->name . ' vào môn học.');
    }

    /**
     * Teacher/Admin từ chối đăng ký.
     */
    public function reject(Enrollment $enrollment)
    {
        $user = Auth::user();
        
        // Kiểm tra quyền (Admin hoặc Teacher của môn học đó)
        if (!$user->isAdmin() && !($user->isTeacher() && $enrollment->subject->teacher_id === $user->id)) {
            abort(403, 'Bạn không có quyền từ chối đăng ký này.');
        }

        $enrollment->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Đã từ chối đăng ký của học sinh ' . $enrollment->user->name . '.');
    }
}
