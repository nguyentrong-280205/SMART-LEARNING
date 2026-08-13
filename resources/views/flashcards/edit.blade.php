<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('flashcards.create', ['deck_id' => $flashcard->deck_id]) }}" class="text-xs font-semibold text-fuchsia-600 dark:text-fuchsia-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại danh sách thẻ
                </a>
                <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                    {{ __('Chỉnh sửa thẻ') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="p-6 text-slate-900 dark:text-slate-100">
                    <form method="POST" action="{{ route('flashcards.update', $flashcard) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div>
                                <x-input-label for="front" :value="__('Mặt trước (Câu hỏi / Từ vựng)')" />
                                <textarea id="front" name="front" class="block mt-1 w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="4" required>{{ old('front', $flashcard->front) }}</textarea>
                                <x-input-error :messages="$errors->get('front')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="back" :value="__('Mặt sau (Câu trả lời / Định nghĩa)')" />
                                <textarea id="back" name="back" class="block mt-1 w-full border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="4" required>{{ old('back', $flashcard->back) }}</textarea>
                                <x-input-error :messages="$errors->get('back')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('flashcards.create', ['deck_id' => $flashcard->deck_id]) }}" class="text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100 mr-4">
                                Hủy
                            </a>
                            <x-primary-button>
                                {{ __('Cập nhật') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
