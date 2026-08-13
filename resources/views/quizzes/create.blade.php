<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lessons.show', $lesson->id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại: {{ $lesson->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Tạo Bài Kiểm Tra Mới
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <form action="{{ route('quizzes.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">

                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Tiêu đề bài kiểm tra <span class="text-rose-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required
                               class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                        @error('title') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Mô tả chi tiết</label>
                        <textarea id="description" name="description" rows="4"
                                  class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">{{ old('description') }}</textarea>
                        @error('description') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Trạng thái <span class="text-rose-500">*</span></label>
                        <select id="status" name="status" required
                                class="block w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm shadow-sm transition">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Xuất bản</option>
                        </select>
                        @error('status') <p class="text-sm text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-200 dark:border-slate-700">
                        <a href="{{ route('lessons.show', $lesson->id) }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 shadow-sm transition">
                            Lưu bài kiểm tra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
