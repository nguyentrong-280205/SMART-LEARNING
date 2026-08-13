<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lessons.show', $lesson) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại bài học: {{ $lesson->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    Chỉnh sửa nội dung bài học
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Thông báo lỗi --}}
            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800 dark:bg-rose-900/30 dark:border-rose-800 dark:text-rose-300">
                    <p class="font-bold text-sm mb-2">Đã có lỗi xảy ra:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form nội dung --}}
            <form action="{{ route('lessons.contents.update', [$lesson, $content]) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Khối Văn bản --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 font-bold text-xs flex items-center justify-center">
                            1
                        </span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Nội dung văn bản</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Đoạn text mô tả, kiến thức, lý thuyết cho bài học</p>
                        </div>
                    </div>

                    <div>
                        <textarea id="content" name="content" rows="12"
                                  class="mt-1 block w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                  placeholder="Nhập nội dung bài học...">{{ old('content', $content->content) }}</textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>
                </div>

                {{-- Khối Hình ảnh --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900 dark:text-emerald-300 font-bold text-xs flex items-center justify-center">
                            2
                        </span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Hình ảnh minh họa</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Cập nhật hoặc thay thế hình ảnh</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if($content->image)
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-200 dark:border-slate-700">
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-3">
                                    Hình ảnh hiện tại
                                </p>
                                <img src="{{ asset('storage/' . $content->image) }}" class="max-w-md w-full h-auto rounded-lg border border-slate-200 dark:border-slate-700 shadow-sm">
                            </div>
                        @endif

                        <div>
                            <label for="image" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                Tải lên hình ảnh mới
                            </label>
                            <input id="image" type="file" name="image" accept="image/*"
                                   class="mt-1 block w-full text-sm text-slate-500 dark:text-slate-400
                                          file:mr-4 file:py-2.5 file:px-4
                                          file:rounded-lg file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100
                                          dark:file:bg-indigo-900/30 dark:file:text-indigo-400 dark:hover:file:bg-indigo-900/50
                                          border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-900 shadow-sm">
                            <p class="mt-2 text-xs text-slate-500">Định dạng hỗ trợ: PNG, JPG, JPEG. Dung lượng tối đa: 2MB. Bỏ trống nếu muốn giữ hình ảnh cũ.</p>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </div>
                </div>

                {{-- Khối Video --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-900 dark:text-rose-300 font-bold text-xs flex items-center justify-center">
                            3
                        </span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Video bài giảng</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Đường dẫn video trực tuyến (ví dụ: YouTube)</p>
                        </div>
                    </div>

                    <div>
                        <input id="video_url" type="url" name="video_url" value="{{ old('video_url', $content->video_url) }}"
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="mt-1 block w-full rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <p class="mt-2 text-xs text-slate-500">Nên sử dụng link từ YouTube để hỗ trợ phát trực tiếp trên trang.</p>
                        <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
                    </div>
                </div>

                {{-- Khối Thứ tự --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300 font-bold text-xs flex items-center justify-center">
                            4
                        </span>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Vị trí sắp xếp</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Thứ tự hiển thị nội dung này trong bài học</p>
                        </div>
                    </div>

                    <div>
                        <input id="order" type="number" name="order" min="0" value="{{ old('order', $content->order) }}"
                               class="mt-1 block w-full max-w-xs rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <p class="mt-2 text-xs text-slate-500">Số càng nhỏ thì khối nội dung này càng hiển thị lên trên.</p>
                        <x-input-error :messages="$errors->get('order')" class="mt-2" />
                    </div>
                </div>

                {{-- Nút Lưu --}}
                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="{{ route('lessons.show', $lesson) }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-medium hover:bg-slate-50 dark:hover:bg-slate-700 transition shadow-sm text-sm">
                        Hủy bỏ
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold transition shadow-sm text-sm">
                        Cập nhật nội dung
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>