<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('subjects.show', $lesson->subject_id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại Môn: {{ $lesson->subject->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    {{ $lesson->title }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                    <a href="{{ route('lessons.edit', $lesson) }}"
                       class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg transition shadow-xs">
                        ✏️ Chỉnh sửa bài học
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Thông báo --}}
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-3">
                    <span class="text-xl">✅</span>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Thông tin bài học --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                Thứ tự: {{ $lesson->order ?? 0 }}
                            </span>
                            @if($lesson->status === 'published')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                    Đã xuất bản
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                    Bản nháp
                                </span>
                            @endif
                        </div>

                        <h3 class="text-2xl font-extrabold text-slate-800 dark:text-white">
                            {{ $lesson->title }}
                        </h3>

                        @if($lesson->description)
                            <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line border-t border-slate-100 dark:border-slate-700/60 pt-4">
                                {{ $lesson->description }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Danh sách nội dung --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <span>📑</span> Nội dung chi tiết
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Các phần nội dung của bài học
                        </p>
                    </div>

                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                        <a href="{{ route('lessons.contents.create', $lesson) }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg transition shadow-xs w-full sm:w-auto">
                            + Thêm nội dung
                        </a>
                    @endif
                </div>

                @if($lesson->contents->count() > 0)
                    <div class="space-y-8">
                        @foreach($lesson->contents as $content)
                            <div class="relative bg-slate-50 dark:bg-slate-900/40 rounded-xl p-5 border border-slate-100 dark:border-slate-700/60">
                                
                                {{-- Header của Content --}}
                                <div class="flex items-start justify-between gap-4 mb-5 pb-3 border-b border-slate-200 dark:border-slate-700">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 font-bold text-xs flex items-center justify-center">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">
                                            Khối nội dung {{ $loop->iteration }} <span class="font-normal text-slate-400 text-xs ml-2">(Thứ tự: {{ $content->order }})</span>
                                        </span>
                                    </div>

                                    {{-- Nút Sửa / Xóa --}}
                                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('lessons.contents.edit', [$lesson, $content]) }}"
                                               class="p-2 rounded-lg bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600 hover:border-indigo-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition" title="Sửa">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>

                                            <form action="{{ route('lessons.contents.destroy', [$lesson, $content]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa nội dung này không?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 rounded-lg bg-white dark:bg-slate-800 text-rose-500 border border-slate-200 dark:border-slate-600 hover:border-rose-400 hover:bg-rose-50 dark:hover:bg-rose-900/30 transition" title="Xóa">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                {{-- Text --}}
                                @if($content->content)
                                    <div class="mb-6">
                                        <div class="prose max-w-none prose-slate dark:prose-invert text-slate-700 dark:text-slate-300 leading-relaxed text-sm">
                                            {!! nl2br(e($content->content)) !!}
                                        </div>
                                    </div>
                                @endif

                                {{-- Image --}}
                                @if($content->image)
                                    <div class="mb-6 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-sm max-w-2xl bg-white dark:bg-slate-800">
                                        <img src="{{ asset('storage/' . $content->image) }}"
                                             alt="Hình ảnh minh họa"
                                             class="w-full h-auto object-cover">
                                    </div>
                                @endif

                                {{-- Video --}}
                                @if($content->video_url)
                                    <div class="mb-2">
                                        @php
                                            $videoUrl = $content->video_url;
                                            $embedUrl = null;

                                            if (str_contains($videoUrl, 'youtube.com/watch?v=')) {
                                                $videoId = explode('v=', $videoUrl)[1];
                                                $videoId = explode('&', $videoId)[0];
                                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                            } elseif (str_contains($videoUrl, 'youtu.be/')) {
                                                $videoId = explode('youtu.be/', $videoUrl)[1];
                                                $videoId = explode('?', $videoId)[0];
                                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;
                                            } elseif (str_contains($videoUrl, 'youtube.com/embed/')) {
                                                $embedUrl = $videoUrl;
                                            }
                                        @endphp

                                        @if($embedUrl)
                                            <div class="aspect-video w-full max-w-3xl overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm bg-black">
                                                <iframe src="{{ $embedUrl }}"
                                                        class="w-full h-full"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        allowfullscreen>
                                                </iframe>
                                            </div>
                                        @else
                                            <div class="inline-flex flex-col gap-2 p-4 rounded-xl border border-amber-200 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-800">
                                                <div class="flex items-center gap-2 text-amber-700 dark:text-amber-400">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                    <span class="text-sm font-semibold">Video không hỗ trợ nhúng trực tiếp</span>
                                                </div>
                                                <a href="{{ $videoUrl }}" target="_blank" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                                                    Mở liên kết video <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 p-10 text-center flex flex-col items-center justify-center">
                        <span class="text-4xl mb-3 opacity-50">📂</span>
                        <h4 class="text-slate-700 dark:text-slate-300 font-medium mb-1">Chưa có nội dung</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mb-4">Bài học này chưa có thông tin nào. Vui lòng thêm các đoạn văn bản, hình ảnh hoặc video.</p>
                        @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                            <a href="{{ route('lessons.contents.create', $lesson) }}"
                               class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-sm font-medium rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition shadow-sm">
                                Bắt đầu thêm nội dung
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Quản lý Quizzes --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <span>📝</span> Bài kiểm tra (Quizzes)
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Các bài kiểm tra đánh giá kiến thức của bài học
                        </p>
                    </div>

                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                        <a href="{{ route('quizzes.create', ['lesson_id' => $lesson->id]) }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm rounded-lg transition shadow-xs w-full sm:w-auto">
                            + Tạo bài kiểm tra
                        </a>
                    @endif
                </div>

                @if($lesson->quizzes && $lesson->quizzes->count() > 0)
                    <div class="space-y-4">
                        @foreach($lesson->quizzes as $quiz)
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-700/60">
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-slate-100">{{ $quiz->title }}</h4>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Trạng thái: 
                                        @if($quiz->status == 'published')
                                            <span class="text-emerald-600 font-semibold">Đã xuất bản</span>
                                        @else
                                            <span class="text-slate-500">Bản nháp</span>
                                        @endif
                                        | Câu hỏi: {{ $quiz->questions->count() }}
                                    </p>
                                </div>
                                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('quizzes.edit', $quiz) }}" class="px-3 py-1.5 text-sm bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200">Quản lý</a>
                                        <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" onsubmit="return confirm('Xóa bài kiểm tra này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 text-sm bg-white dark:bg-slate-800 border border-rose-300 dark:border-rose-800/50 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30">Xóa</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 p-10 text-center">
                        <span class="text-4xl mb-3 opacity-50">✍️</span>
                        <h4 class="text-slate-700 dark:text-slate-300 font-medium mb-1">Chưa có bài kiểm tra</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Tạo bài kiểm tra để đánh giá năng lực của học viên.</p>
                    </div>
                @endif
            </div>

            {{-- Quản lý Flashcard Decks --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <span>🎴</span> Bộ thẻ ghi nhớ (Flashcards)
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Các bộ thẻ giúp học viên ôn tập từ vựng, khái niệm
                        </p>
                    </div>

                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                        <a href="{{ route('decks.create', ['lesson_id' => $lesson->id]) }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-fuchsia-600 hover:bg-fuchsia-700 text-white font-medium text-sm rounded-lg transition shadow-xs w-full sm:w-auto">
                            + Tạo Bộ thẻ
                        </a>
                    @endif
                </div>

                @if($lesson->decks && $lesson->decks->count() > 0)
                    <div class="space-y-4">
                        @foreach($lesson->decks as $deck)
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-700/60">
                                <div>
                                    <h4 class="font-bold text-slate-800 dark:text-slate-100">{{ $deck->title }}</h4>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Số lượng thẻ: {{ $deck->flashcards->count() }}
                                    </p>
                                </div>
                                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('flashcards.create', ['deck_id' => $deck->id]) }}" class="px-3 py-1.5 text-sm bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200">+ Quản lý thẻ</a>
                                        <a href="{{ route('decks.edit', $deck) }}" class="px-3 py-1.5 text-sm bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200">Sửa</a>
                                        <form action="{{ route('decks.destroy', $deck) }}" method="POST" onsubmit="return confirm('Xóa bộ thẻ này và tất cả thẻ bên trong?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 text-sm bg-white dark:bg-slate-800 border border-rose-300 dark:border-rose-800/50 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/30">Xóa</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 p-10 text-center">
                        <span class="text-4xl mb-3 opacity-50">🃏</span>
                        <h4 class="text-slate-700 dark:text-slate-300 font-medium mb-1">Chưa có bộ thẻ nào</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Tạo bộ thẻ để giúp học viên dễ dàng ôn tập kiến thức.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>