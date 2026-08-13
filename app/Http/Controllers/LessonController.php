<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LessonController extends Controller
{
    /**
     * Danh sách bài học.
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $subjects = Subject::query()
            ->when($user->isTeacher(), function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })
            ->orderBy('title')
            ->get();
        $query = Lesson::with('subject');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $lessons = $query
            ->orderBy('order')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('lessons.index', compact('lessons', 'subjects'));
    }

    /**
     * Form tạo Lesson.
     */
    public function create()
    {
        $this->authorize('create', Lesson::class);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $subjects = Subject::query()
            ->when(
                $user->isTeacher(),
                function ($query) use ($user) {
                    $query->where('teacher_id', $user->id);
                }
            )
            ->orderBy('title')
            ->get();

        return view('lessons.create', compact('subjects'));
    }

    /**
     * Lưu Lesson mới.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Lesson::class);

        $validated = $request->validate([
            'subject_id' => [
                'required',
                'exists:subjects,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isTeacher() && (int) $subject->teacher_id !== (int) $user->id) {
            abort(403, 'Bạn không có quyền thêm bài học vào môn này.');
        }

        $lesson = Lesson::create([
            'subject_id'  => $validated['subject_id'],
            'title'       => $validated['title'],
            'slug'        => Lesson::generateUniqueSlug($validated['title']),
            'description' => $validated['description'] ?? null,
            'order'       => $validated['order'] ?? 0,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('lessons.show', $lesson)
            ->with('success', 'Tạo bài học mới thành công!');
    }

    /**
     * Xem chi tiết Lesson.
     */
    public function show(Lesson $lesson)
    {
        $this->authorize('view', $lesson);

        $lesson->load(['subject', 'contents']);

        return view('lessons.show', compact('lesson'));
    }

    /**
     * Form sửa Lesson.
     */
    public function edit(Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $subjects = Subject::query()
            ->when(
                $user->isTeacher(),
                function ($query) use ($user) {
                    $query->where('teacher_id', $user->id);
                }
            )
            ->orderBy('title')
            ->get();

        return view('lessons.edit', compact('lesson', 'subjects'));
    }

    /**
     * Cập nhật Lesson.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        $validated = $request->validate([
            'subject_id' => [
                'required',
                'exists:subjects,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published']),
            ],
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isTeacher() && (int) $subject->teacher_id !== (int) $user->id) {
            abort(403, 'Bạn không có quyền chuyển bài học sang môn này.');
        }

        $lesson->update([
            'subject_id'  => $validated['subject_id'],
            'title'       => $validated['title'],
            'slug'        => Lesson::generateUniqueSlug($validated['title'], $lesson->id),
            'description' => $validated['description'] ?? null,
            'order'       => $validated['order'] ?? 0,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('lessons.show', $lesson)
            ->with('success', 'Cập nhật bài học thành công!');
    }

    /**
     * Xóa Lesson.
     */
    public function destroy(Lesson $lesson)
    {
        $this->authorize('delete', $lesson);

        $lesson->delete();

        return redirect()
            ->route('lessons.index')
            ->with('success', 'Xóa bài học thành công!');
    }
}