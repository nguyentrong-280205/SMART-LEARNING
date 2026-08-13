<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('learning.subjects.show', $lesson->subject_id) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại Môn: {{ $lesson->subject->title }}
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                    {{ $lesson->title }}
                    @if($isCompleted)
                        <span class="inline-flex items-center justify-center w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full" title="Đã hoàn thành">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                    @endif
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Thông báo --}}
            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800 flex items-center gap-3">
                    <span class="text-xl">🎉</span>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Thông tin bài học --}}
            @if($lesson->description)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-2">Mục tiêu bài học</h3>
                    <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line">
                        {{ $lesson->description }}
                    </p>
                </div>
            @endif

            {{-- Danh sách nội dung --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                
                @if($lesson->contents->count() > 0)
                    <div class="space-y-10">
                        @foreach($lesson->contents as $content)
                            <div class="content-block">
                                {{-- Text --}}
                                @if($content->content)
                                    <div class="mb-6">
                                        <div class="prose max-w-none prose-slate text-slate-800 text-base leading-relaxed">
                                            {!! nl2br(e($content->content)) !!}
                                        </div>
                                    </div>
                                @endif

                                {{-- Image --}}
                                @if($content->image)
                                    <div class="mb-6 rounded-xl overflow-hidden shadow-sm max-w-3xl mx-auto border border-slate-200">
                                        <img src="{{ asset('storage/' . $content->image) }}"
                                             alt="Hình ảnh minh họa"
                                             class="w-full h-auto object-cover">
                                    </div>
                                @endif

                                {{-- Video --}}
                                @if($content->video_url)
                                    <div class="mb-6 flex justify-center">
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
                                            <div class="aspect-video w-full max-w-4xl overflow-hidden rounded-xl border border-slate-200 shadow-sm bg-black">
                                                <iframe src="{{ $embedUrl }}"
                                                        class="w-full h-full"
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        allowfullscreen>
                                                </iframe>
                                            </div>
                                        @else
                                            <div class="inline-flex flex-col gap-2 p-4 rounded-xl border border-amber-200 bg-amber-50">
                                                <div class="flex items-center gap-2 text-amber-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                    <span class="text-sm font-semibold">Video không hỗ trợ nhúng trực tiếp</span>
                                                </div>
                                                <a href="{{ $videoUrl }}" target="_blank" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:underline">
                                                    Mở liên kết video <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                
                                @if(!$loop->last)
                                    <hr class="border-slate-100 my-8">
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-10 text-center flex flex-col items-center justify-center">
                        <span class="text-4xl mb-3 opacity-50">📂</span>
                        <h4 class="text-slate-700 font-medium mb-1">Chưa có nội dung</h4>
                        <p class="text-sm text-slate-500 max-w-sm mb-4">Bài học này hiện chưa có nội dung. Vui lòng quay lại sau.</p>
                    </div>
                @endif
                
            </div>
            
            {{-- Danh sách bài kiểm tra --}}
            @if($lesson->quizzes->where('status', 'published')->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mt-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Bài kiểm tra (Quizzes)
                    </h3>
                    <div class="space-y-4">
                        @foreach($lesson->quizzes->where('status', 'published') as $quiz)
                            <div class="bg-slate-50 rounded-xl p-5 flex flex-col sm:flex-row justify-between sm:items-center gap-4 border border-slate-200 hover:border-indigo-300 transition">
                                <div>
                                    <h4 class="font-bold text-lg text-slate-800">{{ $quiz->title }}</h4>
                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $quiz->questions()->count() }} câu hỏi
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('learning.quizzes.show', $quiz) }}" class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-white hover:bg-indigo-700 transition">
                                        Làm bài ngay
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Danh sách Bộ thẻ (Flashcards) --}}
            @if($lesson->decks->count() > 0)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mt-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Thẻ ghi nhớ (Flashcards)
                    </h3>
                    <div class="space-y-4">
                        @foreach($lesson->decks as $deck)
                            <div class="bg-slate-50 rounded-xl p-5 flex flex-col sm:flex-row justify-between sm:items-center gap-4 border border-slate-200 hover:border-fuchsia-300 transition">
                                <div>
                                    <h4 class="font-bold text-lg text-slate-800">{{ $deck->title }}</h4>
                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $deck->flashcards()->count() }} thẻ
                                    </p>
                                </div>
                                <div>
                                    <a href="{{ route('learning.decks.show', $deck) }}" class="inline-flex items-center justify-center w-full sm:w-auto px-5 py-2.5 bg-fuchsia-600 border border-transparent rounded-lg font-semibold text-white hover:bg-fuchsia-700 transition">
                                        Ôn tập ngay
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            
            {{-- Hoàn thành bài học --}}
            <div class="flex justify-between items-center mt-8">
                <a href="{{ route('learning.subjects.show', $lesson->subject_id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 rounded-lg transition">
                    ← Trở về danh sách
                </a>
                
                @if(!$isCompleted)
                    <form action="{{ route('learning.lessons.complete', $lesson) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Đánh dấu đã hoàn thành
                        </button>
                    </form>
                @else
                    <div class="inline-flex items-center px-6 py-3 bg-emerald-100 text-emerald-800 font-bold rounded-lg border border-emerald-200">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Đã hoàn thành bài học
                    </div>
                @endif
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const PING_INTERVAL = 60000; // 60 seconds
            let pingTimer;
            let lastPingTime = Date.now();

            function sendPing() {
                const now = Date.now();
                // Nếu vượt quá nhiều (ví dụ máy ngủ gật), ta chỉ gửi max 60s để tránh spam.
                // Hoặc cứ gửi đúng 60s vì ta ping mỗi 60s
                let duration = Math.round((now - lastPingTime) / 1000);
                if (duration > 120) duration = 60; // Giới hạn nếu tab bị đóng băng lâu
                
                fetch('{{ route("learning.lessons.ping", $lesson) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ duration: duration })
                })
                .then(response => response.json())
                .then(data => {
                    lastPingTime = Date.now();
                })
                .catch(error => console.error('Ping error:', error));
            }

            function startPingTimer() {
                lastPingTime = Date.now();
                pingTimer = setInterval(sendPing, PING_INTERVAL);
            }

            function stopPingTimer() {
                clearInterval(pingTimer);
                // Gửi nốt thời gian còn lại nếu > 5s
                const now = Date.now();
                let duration = Math.round((now - lastPingTime) / 1000);
                if (duration > 5 && duration <= 120) {
                    sendPing();
                }
            }

            // Xử lý sự kiện khi tab được ẩn/hiện
            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    stopPingTimer();
                } else {
                    startPingTimer();
                }
            });

            // Bắt đầu đếm giờ
            startPingTimer();
        });
    </script>
    @endpush
</x-app-layout>
