<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deck;
use App\Models\Lesson;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DeckController extends Controller
{
    use AuthorizesRequests;

    public function create(Request $request)
    {
        $lesson = Lesson::findOrFail($request->lesson_id);
        
        // Authorization check if needed, depending on how DeckPolicy is configured. 
        // We'll authorize via Lesson's subject.
        if (auth()->user()->isTeacher() && $lesson->subject->teacher_id !== auth()->id()) {
            abort(403);
        }

        return view('decks.create', compact('lesson'));
    }

    public function store(Request $request)
    {
        $lesson = Lesson::findOrFail($request->lesson_id);
        
        if (auth()->user()->isTeacher() && $lesson->subject->teacher_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $deck = Deck::create($validated);

        return redirect()->route('lessons.show', $lesson)
            ->with('success', 'Đã tạo bộ thẻ (Deck) thành công.');
    }

    public function edit(Deck $deck)
    {
        $this->authorize('update', $deck);

        return view('decks.edit', compact('deck'));
    }

    public function update(Request $request, Deck $deck)
    {
        $this->authorize('update', $deck);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $deck->update($validated);

        return redirect()->route('lessons.show', $deck->lesson_id)
            ->with('success', 'Đã cập nhật bộ thẻ thành công.');
    }

    public function destroy(Deck $deck)
    {
        $this->authorize('delete', $deck);
        $lessonId = $deck->lesson_id;
        $deck->delete();

        return redirect()->route('lessons.show', $lessonId)
            ->with('success', 'Đã xóa bộ thẻ thành công.');
    }
}
