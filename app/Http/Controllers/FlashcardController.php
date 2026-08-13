<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deck;
use App\Models\Flashcard;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FlashcardController extends Controller
{
    use AuthorizesRequests;

    public function create(Request $request)
    {
        $deck = Deck::findOrFail($request->deck_id);
        
        $this->authorize('update', $deck);

        return view('flashcards.create', compact('deck'));
    }

    public function store(Request $request)
    {
        $deck = Deck::findOrFail($request->deck_id);
        
        $this->authorize('update', $deck);

        $validated = $request->validate([
            'deck_id' => 'required|exists:decks,id',
            'cards' => 'required|array|min:1',
            'cards.*.front' => 'required|string',
            'cards.*.back' => 'required|string',
        ]);

        foreach ($validated['cards'] as $cardData) {
            $deck->flashcards()->create([
                'front' => $cardData['front'],
                'back' => $cardData['back']
            ]);
        }

        return redirect()->route('lessons.show', $deck->lesson_id)
            ->with('success', 'Đã thêm flashcards thành công.');
    }

    public function edit(Flashcard $flashcard)
    {
        $this->authorize('update', $flashcard->deck);

        return view('flashcards.edit', compact('flashcard'));
    }

    public function update(Request $request, Flashcard $flashcard)
    {
        $this->authorize('update', $flashcard->deck);

        $validated = $request->validate([
            'front' => 'required|string',
            'back' => 'required|string',
        ]);

        $flashcard->update($validated);

        return redirect()->route('lessons.show', $flashcard->deck->lesson_id)
            ->with('success', 'Đã cập nhật flashcard thành công.');
    }

    public function destroy(Flashcard $flashcard)
    {
        $this->authorize('update', $flashcard->deck);
        $lessonId = $flashcard->deck->lesson_id;
        $flashcard->delete();

        return redirect()->route('lessons.show', $lessonId)
            ->with('success', 'Đã xóa flashcard thành công.');
    }
}
