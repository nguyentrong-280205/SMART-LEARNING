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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //search
        $query = Subject::query()->with('teacher');

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');

            });

        }
         // Filter Level
        if ($request->filled('level')) {

            $query->where('level', $request->level);

        }

        // Filter Status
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Subject::class);

        return view('subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubjectRequest $request)
    {
        $this->authorize('create', Subject::class);
        $thumbnailPath = null;

        // Upload ảnh
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('subjects', 'public');
        }

        // Lưu dữ liệu
        Subject::create([
            'teacher_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'thumbnail' => $thumbnailPath,
            'level' => $request->level,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Tạo môn học thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $this->authorize('update', $subject);
        return view('subjects.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    

    public function update(Request $request, Subject $subject)
    {
        $this->authorize('update', $subject);
        $request->validate([

            'title' => [
                'required',
                'max:255',
            ],

            'description' => [
                'nullable',
            ],

            'thumbnail' => [
                'nullable',
                'image',
                'max:2048',
            ],

            'level' => [
                Rule::in([
                    'beginner',
                    'intermediate',
                    'advanced',
                ]),
            ],

            'status' => [
                Rule::in([
                    'draft',
                    'published',
                ]),
            ],

        ]);

        $data = [

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'description' => $request->description,

            'level' => $request->level,

            'status' => $request->status,

        ];

        // Upload ảnh mới
        if ($request->hasFile('thumbnail')) {

            // Xóa ảnh cũ
            if ($subject->thumbnail) {

                Storage::disk('public')->delete($subject->thumbnail);

            }

            $data['thumbnail'] = $request
                ->file('thumbnail')
                ->store('subjects', 'public');
        }

        $subject->update($data);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Cập nhật môn học thành công!');
    }

    /**
     * Remove the specified resource from storage.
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
