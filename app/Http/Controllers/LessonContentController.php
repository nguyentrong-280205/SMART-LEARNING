<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;
use App\Models\LessonContent;
use Illuminate\Support\Facades\Storage;

class LessonContentController extends Controller
{
    public function create(Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        return view('lesson-contents.create', compact('lesson'));
    }
    public function store(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        $validated = $request->validate([
            'content' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'max:2048',
            ],

            'video_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('lesson-contents', 'public');
        }

        LessonContent::create([
            'lesson_id' => $lesson->id,
            'content' => $validated['content'] ?? null,
            'image' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()
            ->route('lessons.show', $lesson)
            ->with('success', 'Thêm nội dung bài học thành công!');
    }
    public function edit(Lesson $lesson, LessonContent $content)
    {
        $this->authorize('update', $lesson);

        abort_unless(
            $content->lesson_id === $lesson->id,
            404
        );

        return view(
            'lesson-contents.edit',
            compact('lesson', 'content')
        );
    }
    public function update(
    Request $request,
    Lesson $lesson,
    LessonContent $content
    ) {
        $this->authorize('update', $lesson);

        abort_unless(
            $content->lesson_id === $lesson->id,
            404
        );

        $validated = $request->validate([
            'content' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'max:2048',
            ],

            'video_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $data = [
            'content' => $validated['content'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'order' => $validated['order'] ?? 0,
        ];

        /*
        |--------------------------------------------------------------------------
        | Nếu upload ảnh mới
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            // Xóa ảnh cũ
            if ($content->image) {
                Storage::disk('public')->delete($content->image);
            }

            // Lưu ảnh mới
            $data['image'] = $request
                ->file('image')
                ->store('lesson-contents', 'public');
        }

        $content->update($data);

        return redirect()
            ->route('lessons.show', $lesson)
            ->with('success', 'Cập nhật nội dung thành công!');
    }
    public function destroy(
    Lesson $lesson,
    LessonContent $content
    ) {
        $this->authorize('update', $lesson);

        abort_unless(
            $content->lesson_id === $lesson->id,
            404
        );

        if ($content->image) {
            Storage::disk('public')->delete($content->image);
        }

        $content->delete();

        return redirect()
            ->route('lessons.show', $lesson)
            ->with('success', 'Xóa nội dung thành công!');
    }
}