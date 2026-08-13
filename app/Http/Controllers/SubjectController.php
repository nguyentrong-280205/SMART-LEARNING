<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use App\Http\Requests\StoreSubjectRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    /**
     * Danh sách môn học (có tìm kiếm, lọc theo level/status, phân trang).
     */
    public function index(Request $request)
    {
        $query = Subject::query()->with('teacher');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $subjects = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('subjects.index', compact('subjects'));
    }

    /**
     * Form tạo môn học mới.
     */
    public function create()
    {
        $this->authorize('create', Subject::class);

        return view('subjects.create');
    }

    /**
     * Lưu môn học mới.
     */
    public function store(StoreSubjectRequest $request)
    {
        $this->authorize('create', Subject::class);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('subjects', 'public');
        }

        Subject::create([
            'teacher_id'  => Auth::id(),
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'description' => $request->description,
            'thumbnail'   => $thumbnailPath,
            'level'       => $request->level,
            'status'      => $request->status,
        ]);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Tạo môn học thành công!');
    }

    /**
     * Xem chi tiết môn học và danh sách bài học thuộc môn.
     */
    public function show(Subject $subject)
    {
        $this->authorize('view', $subject);

        $subject->load(['teacher', 'lessons' => function ($q) {
            $q->latest();
        }]);

        return view('subjects.show', compact('subject'));
    }

    /**
     * Form chỉnh sửa môn học.
     */
    public function edit(Subject $subject)
    {
        $this->authorize('update', $subject);

        return view('subjects.edit', compact('subject'));
    }

    /**
     * Cập nhật thông tin môn học.
     */
    public function update(Request $request, Subject $subject)
    {
        $this->authorize('update', $subject);

        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subjects', 'title')->ignore($subject->id),
            ],
            'description' => ['nullable', 'string'],
            'thumbnail'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'level'       => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'status'      => ['required', Rule::in(['draft', 'published'])],
        ]);

        $data = [
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'description' => $request->description,
            'level'       => $request->level,
            'status'      => $request->status,
        ];

        // Upload ảnh mới nếu có
        if ($request->hasFile('thumbnail')) {
            if ($subject->thumbnail) {
                Storage::disk('public')->delete($subject->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')
                ->store('subjects', 'public');
        }

        $subject->update($data);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Cập nhật môn học thành công!');
    }

    /**
     * Xóa môn học.
     */
    public function destroy(Subject $subject)
    {
        $this->authorize('delete', $subject);

        if ($subject->thumbnail) {
            Storage::disk('public')->delete($subject->thumbnail);
        }

        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Xóa môn học thành công!');
    }
}
