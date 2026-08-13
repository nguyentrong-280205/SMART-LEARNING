<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function create(Request $request)
    {
        $lessonId = $request->query('lesson_id');
        $lesson = \App\Models\Lesson::findOrFail($lessonId);
        
        $this->authorize('update', $lesson);

        return view('quizzes.create', compact('lesson'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $lesson = \App\Models\Lesson::findOrFail($validated['lesson_id']);
        $this->authorize('update', $lesson);

        $quiz = Quiz::create($validated);

        return redirect()->route('lessons.show', $lesson)->with('success', 'Bài kiểm tra đã được tạo thành công.');
    }

    public function edit(Quiz $quiz)
    {
        $this->authorize('update', $quiz);
        $lesson = $quiz->lesson;

        return view('quizzes.edit', compact('quiz', 'lesson'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->authorize('update', $quiz);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,published',
        ]);

        $quiz->update($validated);

        return redirect()->route('lessons.show', $quiz->lesson)->with('success', 'Cập nhật bài kiểm tra thành công.');
    }

    public function destroy(Quiz $quiz)
    {
        $this->authorize('delete', $quiz);
        
        $lesson = $quiz->lesson;
        $quiz->delete();

        return redirect()->route('lessons.show', $lesson)->with('success', 'Xóa bài kiểm tra thành công.');
    }
}
