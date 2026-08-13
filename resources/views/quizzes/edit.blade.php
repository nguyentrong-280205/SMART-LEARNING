<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lessons.show', $lesson->id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại: {{ $lesson->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Chỉnh sửa Bài Kiểm Tra: {{ $quiz->title }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 flex items-center gap-3">
                    <span class="text-xl">✅</span>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <span>📝</span> Thông tin chung
                    </h3>
                </div>
                <form action="{{ route('quizzes.update', $quiz) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Tiêu đề bài kiểm tra <span class="text-rose-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $quiz->title) }}" required
                               class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                        @error('title') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Mô tả chi tiết</label>
                        <textarea id="description" name="description" rows="3"
                                  class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">{{ old('description', $quiz->description) }}</textarea>
                        @error('description') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Trạng thái <span class="text-rose-500">*</span></label>
                        <select id="status" name="status" required
                                class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                            <option value="draft" {{ old('status', $quiz->status) == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                            <option value="published" {{ old('status', $quiz->status) == 'published' ? 'selected' : '' }}>Xuất bản</option>
                        </select>
                        @error('status') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 shadow-sm transition">
                            Cập nhật thông tin
                        </button>
                    </div>
                </form>
            </div>

            {{-- Quản lý Câu hỏi --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                        <span>❓</span> Danh sách câu hỏi
                    </h3>
                    <a href="{{ route('questions.create', ['quiz_id' => $quiz->id]) }}"
                       class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition shadow-sm">
                        + Thêm câu hỏi
                    </a>
                </div>

                <div class="p-6">
                    @if($quiz->questions->count() > 0)
                        <div class="space-y-4">
                            @foreach($quiz->questions as $question)
                                <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200 dark:border-slate-700">
                                    <div class="flex justify-between items-start gap-4">
                                        <div>
                                            <h4 class="font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                                                <span class="w-6 h-6 flex items-center justify-center bg-indigo-100 text-indigo-700 rounded text-xs">{{ $loop->iteration }}</span>
                                                {{ $question->content }}
                                            </h4>
                                            <p class="text-xs text-slate-500 mt-1">Loại: {{ $question->type == 'single_choice' ? 'Một đáp án' : 'Nhiều đáp án' }} | Thứ tự: {{ $question->order }}</p>
                                            
                                            <ul class="mt-3 space-y-1 pl-8">
                                                @foreach($question->options as $option)
                                                    <li class="text-sm {{ $option->is_correct ? 'text-emerald-600 font-semibold flex items-center gap-1' : 'text-slate-600 dark:text-slate-400' }}">
                                                        @if($option->is_correct)
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                        @else
                                                            <span class="w-4 h-4 inline-block text-center text-slate-400">-</span>
                                                        @endif
                                                        {{ $option->content }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('questions.edit', $question) }}" class="p-2 bg-white border border-slate-300 rounded hover:bg-slate-50 text-slate-600">
                                                Sửa
                                            </a>
                                            <form action="{{ route('questions.destroy', $question) }}" method="POST" onsubmit="return confirm('Xóa câu hỏi này?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-white border border-rose-300 text-rose-600 rounded hover:bg-rose-50">Xóa</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 opacity-60">
                            <p class="text-slate-500 dark:text-slate-400">Chưa có câu hỏi nào.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
