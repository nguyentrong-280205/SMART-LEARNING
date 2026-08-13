<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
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
        $quizId = $request->query('quiz_id');
        $quiz = \App\Models\Quiz::findOrFail($quizId);

        $this->authorize('update', $quiz); // Require ability to update quiz

        return view('questions.create', compact('quiz'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'content' => 'required|string',
            'type' => 'required|in:single_choice,multiple_choice',
            'order' => 'nullable|integer',
            'options' => 'required|array|min:2',
            'options.*.content' => 'required|string',
            'correct_options' => 'required|array|min:1',
        ]);

        $quiz = \App\Models\Quiz::findOrFail($validated['quiz_id']);
        $this->authorize('update', $quiz);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'content' => $validated['content'],
            'type' => $validated['type'],
            'order' => $validated['order'] ?? 0,
        ]);

        foreach ($validated['options'] as $index => $optData) {
            $isCorrect = in_array((string)$index, $validated['correct_options']);
            \App\Models\Option::create([
                'question_id' => $question->id,
                'content' => $optData['content'],
                'is_correct' => $isCorrect,
            ]);
        }

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Thêm câu hỏi thành công.');
    }

    public function edit(Question $question)
    {
        $this->authorize('update', $question);
        $quiz = $question->quiz;

        return view('questions.edit', compact('question', 'quiz'));
    }

    public function update(Request $request, Question $question)
    {
        $this->authorize('update', $question);

        $validated = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:single_choice,multiple_choice',
            'order' => 'nullable|integer',
            'options' => 'required|array|min:2', // We expect options to have an ID or be new
            'options.*.id' => 'nullable|exists:options,id',
            'options.*.content' => 'required|string',
            'correct_options' => 'required|array|min:1',
        ]);

        $question->update([
            'content' => $validated['content'],
            'type' => $validated['type'],
            'order' => $validated['order'] ?? 0,
        ]);

        // Keep track of which options we updated/created
        $keepOptionIds = [];
        
        foreach ($validated['options'] as $index => $optData) {
            $isCorrect = in_array((string)$index, $validated['correct_options']);
            if (isset($optData['id'])) {
                // Update existing
                $option = \App\Models\Option::find($optData['id']);
                if ($option && $option->question_id == $question->id) {
                    $option->update([
                        'content' => $optData['content'],
                        'is_correct' => $isCorrect,
                    ]);
                    $keepOptionIds[] = $option->id;
                }
            } else {
                // Create new
                $newOption = \App\Models\Option::create([
                    'question_id' => $question->id,
                    'content' => $optData['content'],
                    'is_correct' => $isCorrect,
                ]);
                $keepOptionIds[] = $newOption->id;
            }
        }

        // Delete options that were removed
        $question->options()->whereNotIn('id', $keepOptionIds)->delete();

        return redirect()->route('quizzes.edit', $question->quiz_id)->with('success', 'Cập nhật câu hỏi thành công.');
    }

    public function destroy(Question $question)
    {
        $this->authorize('delete', $question);
        $quiz = $question->quiz;
        
        $question->delete();

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Xóa câu hỏi thành công.');
    }
}
