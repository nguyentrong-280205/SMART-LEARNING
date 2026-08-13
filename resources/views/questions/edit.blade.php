<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('quizzes.edit', $quiz->id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại Quiz: {{ $quiz->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Chỉnh sửa Câu Hỏi
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden" 
                 x-data="{
                    type: '{{ old('type', $question->type) }}',
                    options: {{ Js::from(old('options', $question->options->map(fn($opt) => ['id' => $opt->id, 'content' => $opt->content])->toArray())) }},
                    correct_options: {{ Js::from(old('correct_options', $question->options->map(fn($opt, $index) => $opt->is_correct ? (string)$index : null)->filter(fn($val) => $val !== null)->values()->toArray())) }},
                    
                    addOption() {
                        this.options.push({ id: null, content: '' });
                    },
                    removeOption(index) {
                        if (this.options.length > 2) {
                            this.options.splice(index, 1);
                            // Also update correct_options index logic if we really want to be precise, 
                            // but usually it's fine since user will re-check visually.
                            // To be safe, we clear correct_options on remove
                            this.correct_options = [];
                        } else {
                            alert('Phải có ít nhất 2 đáp án.');
                        }
                    }
                 }">
                <form action="{{ route('questions.update', $question) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Question Info --}}
                    <div class="space-y-4 border-b border-slate-200 dark:border-slate-700 pb-6">
                        <div class="space-y-2">
                            <label for="content" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Nội dung câu hỏi <span class="text-rose-500">*</span></label>
                            <textarea id="content" name="content" rows="3" required
                                      class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">{{ old('content', $question->content) }}</textarea>
                            @error('content') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label for="type" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Loại câu hỏi <span class="text-rose-500">*</span></label>
                                <select id="type" name="type" x-model="type" @change="correct_options = []" required
                                        class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                                    <option value="single_choice">Một đáp án đúng (Radio)</option>
                                    <option value="multiple_choice">Nhiều đáp án đúng (Checkbox)</option>
                                </select>
                                @error('type') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="order" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Thứ tự hiển thị</label>
                                <input type="number" id="order" name="order" value="{{ old('order', $question->order) }}"
                                       class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                                @error('order') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Options Info --}}
                    <div class="space-y-4 pt-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Các đáp án <span class="text-rose-500">*</span></label>
                            <button type="button" @click="addOption()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium bg-indigo-50 px-3 py-1 rounded-lg">
                                + Thêm đáp án
                            </button>
                        </div>
                        <p class="text-xs text-slate-500">Đánh dấu check vào các đáp án đúng.</p>

                        @error('options') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                        @error('correct_options') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
                        @error('options.*') <p class="text-sm text-rose-600">Nội dung đáp án không được để trống.</p> @enderror

                        <div class="space-y-3">
                            <template x-for="(option, index) in options" :key="index">
                                <div class="flex items-start gap-3 bg-slate-50 dark:bg-slate-900/50 p-3 border border-slate-200 dark:border-slate-700 rounded-xl">
                                    <div class="pt-2">
                                        <input :type="type === 'single_choice' ? 'radio' : 'checkbox'" 
                                               name="correct_options[]" 
                                               x-model="correct_options"
                                               :value="index" 
                                               class="w-5 h-5 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500">
                                    </div>
                                    <div class="flex-1">
                                        <!-- Hidden ID if option exists -->
                                        <template x-if="option.id">
                                            <input type="hidden" :name="`options[${index}][id]`" :value="option.id">
                                        </template>

                                        <input type="text" :name="`options[${index}][content]`" x-model="option.content" required placeholder="Nhập nội dung đáp án..."
                                               class="block w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-800 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm">
                                    </div>
                                    <button type="button" @click="removeOption(index)" class="pt-2 text-rose-500 hover:text-rose-700" title="Xóa">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-6 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                        <a href="{{ route('quizzes.edit', $quiz->id) }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 shadow-sm transition">
                            Cập nhật câu hỏi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
