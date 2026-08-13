<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lessons.show', $deck->lesson_id) }}" class="text-xs font-semibold text-fuchsia-600 dark:text-fuchsia-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại bài học
                </a>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                    {{ __('Thêm/Sửa Thẻ ghi nhớ (Flashcards)') }} - {{ $deck->title }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="flashcardForm()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Danh sách flashcard hiện tại --}}
            @if($deck->flashcards->count() > 0)
                <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Các thẻ hiện có ({{ $deck->flashcards->count() }})</h3>
                    <div class="space-y-3">
                        @foreach($deck->flashcards as $card)
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-lg">
                                <div class="grid grid-cols-2 gap-4 w-full mr-4">
                                    <div>
                                        <span class="text-xs font-semibold text-slate-500 uppercase">Mặt trước</span>
                                        <p class="text-sm text-slate-800 dark:text-slate-200 mt-1">{{ Str::limit($card->front, 50) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs font-semibold text-slate-500 uppercase">Mặt sau</span>
                                        <p class="text-sm text-slate-800 dark:text-slate-200 mt-1">{{ Str::limit($card->back, 50) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('flashcards.edit', $card) }}" class="text-sm text-slate-500 hover:text-indigo-600">Sửa</a>
                                    <form action="{{ route('flashcards.destroy', $card) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa thẻ này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-rose-500 hover:text-rose-700">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form thêm flashcard mới --}}
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="p-6 text-slate-900 dark:text-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Thêm thẻ mới</h3>
                    
                    <form method="POST" action="{{ route('flashcards.store') }}">
                        @csrf
                        <input type="hidden" name="deck_id" value="{{ $deck->id }}">

                        <div class="space-y-4">
                            <template x-for="(card, index) in cards" :key="index">
                                <div class="p-4 border border-slate-200 dark:border-slate-700 rounded-xl relative bg-slate-50 dark:bg-slate-900/30">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-sm font-bold text-slate-500 dark:text-slate-400" x-text="'Thẻ #' + (index + 1)"></span>
                                        <button type="button" @click="removeCard(index)" x-show="cards.length > 1" class="text-rose-500 hover:text-rose-700 text-sm font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Xóa
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label x-bind:for="'front_'+index" :value="__('Mặt trước (Câu hỏi / Từ vựng)')" />
                                            <textarea x-model="card.front" x-bind:name="'cards['+index+'][front]'" class="block mt-1 w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="3" required></textarea>
                                        </div>
                                        <div>
                                            <x-input-label x-bind:for="'back_'+index" :value="__('Mặt sau (Câu trả lời / Định nghĩa)')" />
                                            <textarea x-model="card.back" x-bind:name="'cards['+index+'][back]'" class="block mt-1 w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="3" required></textarea>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4">
                            <button type="button" @click="addCard()" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-md font-semibold text-xs text-slate-700 dark:text-slate-300 uppercase tracking-widest shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 disabled:opacity-25 transition ease-in-out duration-150">
                                + Thêm thẻ nữa
                            </button>
                        </div>

                        <div class="flex items-center justify-end mt-6 pt-6 border-t border-slate-200 dark:border-slate-700">
                            <x-primary-button>
                                {{ __('Lưu tất cả thẻ') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('flashcardForm', () => ({
                cards: [
                    { front: '', back: '' }
                ],
                addCard() {
                    this.cards.push({ front: '', back: '' });
                },
                removeCard(index) {
                    if (this.cards.length > 1) {
                        this.cards.splice(index, 1);
                    }
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
