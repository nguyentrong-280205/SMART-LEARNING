<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('subjects.index') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1 mb-1">
                    ← Quay lại danh sách môn học
                </a>
                <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
                    {{ $subject->title }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @can('update', $subject)
                    <a href="{{ route('subjects.edit', $subject) }}"
                       class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg transition shadow-xs">
                        ✏️ Chỉnh sửa
                    </a>
                @endcan

                @can('delete', $subject)
                    <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa môn học này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-medium text-sm rounded-lg transition shadow-xs">
                            🗑️ Xóa môn học
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Subject Banner / Details Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-3 gap-6 p-6 sm:p-8">
                
                <!-- Left/Main Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        @switch($subject->level)
                            @case('beginner')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                    🟢 Beginner (Cơ bản)
                                </span>
                                @break
                            @case('intermediate')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                    🟡 Intermediate (Trung cấp)
                                </span>
                                @break
                            @default
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                    🔴 Advanced (Nâng cao)
                                </span>
                        @endswitch

                        @if($subject->status === 'published')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 dark:bg-indigo-950 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                📢 Published (Đã xuất bản)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                📝 Draft (Bản nháp)
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-white">
                        {{ $subject->title }}
                    </h1>

                    <div class="text-sm text-slate-500 dark:text-slate-400 flex flex-wrap items-center gap-4 border-y border-slate-100 dark:border-slate-700/60 py-3">
                        <div>
                            Giáo viên: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $subject->teacher->name }}</span>
                        </div>
                        <div>•</div>
                        <div>
                            Slug: <code class="bg-slate-100 dark:bg-slate-900 px-2 py-0.5 rounded text-xs text-indigo-600 dark:text-indigo-400">{{ $subject->slug }}</code>
                        </div>
                        <div>•</div>
                        <div>
                            Ngày tạo: {{ $subject->created_at->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                            Mô tả môn học
                        </h3>
                        <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                            {{ $subject->description ?: 'Chưa có mô tả cho môn học này.' }}
                        </p>
                    </div>
                </div>

                <!-- Right Thumbnail -->
                <div class="flex items-center justify-center">
                    @if($subject->thumbnail)
                        <img src="{{ asset('storage/'.$subject->thumbnail) }}"
                             alt="{{ $subject->title }}"
                             class="w-full h-48 sm:h-64 object-cover rounded-xl border border-slate-200 dark:border-slate-700 shadow-xs">
                    @else
                        <div class="w-full h-48 sm:h-64 bg-slate-100 dark:bg-slate-900 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 flex flex-col items-center justify-center text-slate-400">
                            <span class="text-3xl mb-2">📚</span>
                            <span class="text-xs">Chưa có ảnh đại diện</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lessons & Enrollment Section -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6 sm:p-8">
                
                @php
                    $user = auth()->user();
                    $enrollment = null;
                    $canViewLessons = true;

                    if ($user && $user->isStudent()) {
                        $enrollment = $user->enrollments()->where('subject_id', $subject->id)->first();
                        $canViewLessons = $enrollment && $enrollment->status === 'approved';
                    }
                @endphp

                @if(!$canViewLessons)
                    <div class="text-center py-10">
                        <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-4">
                            Đăng ký môn học
                        </h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-6">
                            Bạn cần đăng ký môn học này và được giáo viên duyệt để xem danh sách bài học.
                        </p>

                        @if(!$enrollment)
                            <form action="{{ route('enrollments.store', $subject) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition">
                                    Đăng ký học môn này
                                </button>
                            </form>
                        @elseif($enrollment->status === 'pending')
                            <div class="inline-block px-6 py-3 bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 font-semibold rounded-xl border border-amber-200 dark:border-amber-800">
                                ⏳ Đăng ký của bạn đang chờ giáo viên duyệt
                            </div>
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="mt-4" onsubmit="return confirm('Bạn có chắc muốn hủy đăng ký?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-rose-600 hover:underline">
                                    Hủy đăng ký
                                </button>
                            </form>
                        @elseif($enrollment->status === 'rejected')
                            <div class="inline-block px-6 py-3 bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-300 font-semibold rounded-xl border border-rose-200 dark:border-rose-800">
                                ❌ Đăng ký của bạn đã bị từ chối
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Lessions List -->
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">
                                <span>📖</span> Danh sách Bài học ({{ $subject->lessons->count() }})
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Các bài học thuộc môn {{ $subject->title }}
                            </p>
                        </div>

                        @can('create', \App\Models\Lesson::class)
                            <a href="{{ route('lessons.create', ['subject_id' => $subject->id]) }}"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs rounded-lg transition">
                                + Thêm bài học mới
                            </a>
                        @endcan
                    </div>

                    @if($subject->lessons->count() > 0)
                        <div class="space-y-3">
                            @foreach($subject->lessons as $index => $lesson)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700 hover:border-indigo-300 transition">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 font-bold text-xs flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                        <div>
                                            <a href="{{ route('lessons.show', $lesson) }}" class="font-bold text-slate-800 dark:text-slate-200 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                                {{ $lesson->title }}
                                            </a>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                Thứ tự: {{ $lesson->order ?? ($index + 1) }} • Trạng thái: {{ $lesson->status ?? 'published' }}
                                            </div>
                                        </div>
                                    </div>

                                    <a href="{{ route('lessons.show', $lesson) }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                        Xem bài học →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10 text-slate-400 dark:text-slate-500">
                            <p class="text-sm">Chưa có bài học nào trong môn này.</p>
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
