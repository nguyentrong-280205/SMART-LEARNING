<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('learning.lessons.show', $deck->lesson_id) }}" class="text-xs font-semibold text-fuchsia-600 dark:text-fuchsia-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại bài học: {{ $deck->lesson->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                    🎴 {{ $deck->title }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="flashcardViewer()">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($deck->flashcards->count() > 0)
                <div class="mb-4 flex items-center justify-between text-sm font-medium text-slate-500">
                    <span>Thẻ <span x-text="currentIndex + 1"></span> / {{ $deck->flashcards->count() }}</span>
                    <span>Tương tác để lật mặt sau</span>
                </div>

                {{-- Flashcard Container --}}
                <div class="relative w-full aspect-[4/3] sm:aspect-[3/2] cursor-pointer group perspective-1000" @click="flipCard()">
                    
                    {{-- 3D Card --}}
                    <div class="w-full h-full transition-transform duration-500 transform-style-3d relative rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700" 
                         :class="{'rotate-y-180': isFlipped}">
                        
                        {{-- Front Side --}}
                        <div class="absolute inset-0 w-full h-full backface-hidden bg-white dark:bg-slate-800 rounded-2xl flex flex-col items-center justify-center p-8 text-center border-b-4 border-fuchsia-500">
                            <span class="absolute top-4 left-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Mặt trước</span>
                            <div class="text-2xl sm:text-4xl font-bold text-slate-800 dark:text-slate-100 whitespace-pre-line break-words max-w-full" x-html="currentCard.front"></div>
                        </div>

                        {{-- Back Side --}}
                        <div class="absolute inset-0 w-full h-full backface-hidden bg-fuchsia-50 dark:bg-slate-900 rounded-2xl flex flex-col items-center justify-center p-8 text-center rotate-y-180 border-b-4 border-indigo-500">
                            <span class="absolute top-4 left-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Mặt sau</span>
                            <div class="text-xl sm:text-3xl font-medium text-slate-700 dark:text-slate-200 whitespace-pre-line break-words max-w-full" x-html="currentCard.back"></div>
                        </div>

                    </div>
                </div>

                {{-- Controls --}}
                <div class="mt-8 flex flex-col items-center gap-4">
                    
                    {{-- Default control before flip --}}
                    <div x-show="!isFlipped" class="flex gap-4">
                        <button @click="flipCard()" class="px-8 py-3 rounded-xl bg-indigo-600 text-white font-bold shadow-md hover:bg-indigo-700 hover:shadow-lg transition transform hover:-translate-y-0.5">
                            Xem đáp án
                        </button>
                    </div>

                    {{-- Review controls after flip --}}
                    <div x-show="isFlipped" class="flex gap-4 w-full justify-center max-w-sm" x-cloak>
                        <button @click="submitReview('forget')" class="flex-1 px-4 py-3 rounded-xl bg-rose-100 text-rose-700 font-bold border border-rose-200 hover:bg-rose-200 transition flex items-center justify-center gap-2">
                            <span>❌</span> Quên
                        </button>
                        <button @click="submitReview('remember')" class="flex-1 px-4 py-3 rounded-xl bg-emerald-100 text-emerald-700 font-bold border border-emerald-200 hover:bg-emerald-200 transition flex items-center justify-center gap-2">
                            <span>✅</span> Nhớ
                        </button>
                    </div>
                </div>

                {{-- Báo cáo nếu hết thẻ --}}
                <div x-show="isFinished" class="bg-white dark:bg-slate-800 rounded-2xl p-10 text-center border border-slate-200 dark:border-slate-700 mt-8" x-cloak>
                    <span class="text-4xl mb-4 opacity-50 block">🎉</span>
                    <h4 class="text-slate-800 dark:text-slate-100 font-bold mb-2">Đã học xong!</h4>
                    <p class="text-slate-500 mb-6">Bạn đã hoàn thành các thẻ trong phiên ôn tập này.</p>
                    <a href="{{ route('learning.lessons.show', $deck->lesson_id) }}" class="inline-block px-6 py-2.5 bg-slate-200 text-slate-800 rounded-lg hover:bg-slate-300 font-medium">Trở lại bài học</a>
                </div>

                <style>
                    .perspective-1000 { perspective: 1000px; }
                    .transform-style-3d { transform-style: preserve-3d; }
                    .backface-hidden { backface-visibility: hidden; }
                    .rotate-y-180 { transform: rotateY(180deg); }
                    [x-cloak] { display: none !important; }
                </style>

            @else
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-10 text-center border border-slate-200 dark:border-slate-700">
                    <span class="text-4xl mb-4 opacity-50 block">📭</span>
                    <h4 class="text-slate-800 dark:text-slate-100 font-bold mb-2">Bộ thẻ trống</h4>
                    <p class="text-slate-500">Bộ thẻ này hiện chưa có nội dung nào.</p>
                </div>
            @endif

        </div>
    </div>

    @if($flashcards->count() > 0)
        @push('scripts')
        @php
            $mappedCards = $flashcards->map(function($card) {
                return [
                    'id' => $card->id,
                    'front' => nl2br(e($card->front)),
                    'back' => nl2br(e($card->back)),
                    'next_review_at' => $card->next_review_at
                ];
            });
        @endphp
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('flashcardViewer', () => ({
                    cards: @json($mappedCards),
                    currentIndex: 0,
                    isFlipped: false,
                    isFinished: false,
                    
                    get currentCard() {
                        return this.cards[this.currentIndex] || { front: '', back: '' };
                    },
                    
                    flipCard() {
                        this.isFlipped = !this.isFlipped;
                    },
                    
                    async submitReview(result) {
                        const cardId = this.currentCard.id;
                        
                        // Proceed to next card immediately for UX
                        this.isFlipped = false;
                        setTimeout(() => {
                            if (this.currentIndex < this.cards.length - 1) {
                                this.currentIndex++;
                            } else {
                                this.isFinished = true;
                                document.querySelector('.perspective-1000').style.display = 'none';
                                document.querySelector('.mt-8.flex').style.display = 'none';
                                document.querySelector('.mb-4.flex').style.display = 'none';
                            }
                        }, 150);

                        // Send AJAX
                        try {
                            const response = await fetch(`/learning/flashcards/${cardId}/review`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ result: result })
                            });
                        } catch (error) {
                            console.error('Error saving review:', error);
                        }
                    }
                }));
            });
        </script>
        @endpush
    @endif
</x-app-layout>
