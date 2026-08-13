<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-slate-100 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">

            {{-- Quick Actions --}}
            @if(Auth::user()->isTeacher() || Auth::user()->isAdmin())
            <div>
                <h3 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Thao tác nhanh</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('subjects.create') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-indigo-500 to-indigo-700 text-white shadow-lg shadow-indigo-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Tạo môn học mới</h4>
                        <p class="text-sm text-indigo-100 mt-0.5">Xây dựng một khóa học mới</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('subjects.index') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-lg shadow-emerald-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Quản lý Tài nguyên</h4>
                        <p class="text-sm text-emerald-100 mt-0.5">Quản lý Bài giảng & Nội dung</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('enrollments.index') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-orange-400 to-rose-500 text-white shadow-lg shadow-rose-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Quản lý Đăng ký</h4>
                        <p class="text-sm text-rose-100 mt-0.5">Duyệt đơn đăng ký học viên</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-violet-500 to-purple-700 text-white shadow-lg shadow-purple-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Cài đặt tài khoản</h4>
                        <p class="text-sm text-purple-100 mt-0.5">Chỉnh sửa hồ sơ cá nhân</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>
                </div>
            </div>
            @endif

            {{-- Student Quick Actions --}}
            @if(Auth::user()->isStudent())
            <div>
                <h3 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Thao tác nhanh</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('learning.my-courses') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-indigo-500 to-indigo-700 text-white shadow-lg shadow-indigo-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Môn học của tôi</h4>
                        <p class="text-sm text-indigo-100 mt-0.5">Tiếp tục các khóa học đã đăng ký</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('subjects.index') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-lg shadow-emerald-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Khám phá môn học</h4>
                        <p class="text-sm text-emerald-100 mt-0.5">Tìm khóa học mới để đăng ký</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('learning.leaderboard') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-orange-400 to-rose-500 text-white shadow-lg shadow-rose-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Bảng xếp hạng</h4>
                        <p class="text-sm text-rose-100 mt-0.5">Xem vị trí của bạn</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="group relative overflow-hidden rounded-2xl p-5 bg-gradient-to-br from-violet-500 to-purple-700 text-white shadow-lg shadow-purple-200 dark:shadow-none hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <svg class="w-5 h-5 opacity-60 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                        <h4 class="font-bold text-base">Cài đặt tài khoản</h4>
                        <p class="text-sm text-purple-100 mt-0.5">Chỉnh sửa thông tin cá nhân</p>
                        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full"></div>
                    </a>
                </div>
            </div>
            @endif

            {{-- Platform Overview (Statistics) --}}
            <div>
                <h3 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Tổng quan</h3>
                @php
                    $totalStudents = \App\Models\User::where('role', 'student')->count();
                    $totalTeachers = \App\Models\User::where('role', 'teacher')->count();
                    $totalSubjects = \App\Models\Subject::count();
                    $totalLessons = \App\Models\Lesson::count();
                    $totalEnrollments = \App\Models\Enrollment::where('status', 'approved')->count();
                    $pendingEnrollments = \App\Models\Enrollment::where('status', 'pending')->count();
                @endphp
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Tổng Học sinh</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($totalStudents) }}</p>
                        <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            Đang hoạt động
                        </p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Môn học</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($totalSubjects) }}</p>
                        <p class="text-xs text-indigo-600 dark:text-indigo-400 mt-1">{{ $totalLessons }} bài học</p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Đã ghi danh</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($totalEnrollments) }}</p>
                        <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">Đã duyệt</p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Giáo viên</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($totalTeachers) }}</p>
                        <p class="text-xs text-indigo-600 dark:text-indigo-400 mt-1">Đang giảng dạy</p>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Chờ duyệt</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($pendingEnrollments) }}</p>
                        @if($pendingEnrollments > 0)
                            <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">Cần xử lý</p>
                        @else
                            <p class="text-xs text-slate-400 mt-1">Không có đơn mới</p>
                        @endif
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Tổng Bài học</p>
                        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ number_format($totalLessons) }}</p>
                        <p class="text-xs text-indigo-600 dark:text-indigo-400 mt-1">Nội dung được tạo</p>
                    </div>
                </div>
            </div>

            {{-- Bottom Section: Welcome + Top Students --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Welcome/Info Card --}}
                <div class="lg:col-span-2">
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 text-white shadow-lg p-6 sm:p-8">
                        <div class="relative z-10 max-w-xl">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-semibold text-white mb-3">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Hệ thống học tập thông minh
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                                Xin chào, {{ Auth::user()->name }}! 👋
                            </h1>
                            <p class="mt-2 text-indigo-100 text-sm sm:text-base leading-relaxed">
                                Chào mừng bạn đến với hệ thống Smart Learning. Hãy tiếp tục hành trình học tập hôm nay!
                            </p>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="absolute right-10 top-6 w-20 h-20 bg-white/5 rounded-full pointer-events-none"></div>
                    </div>
                </div>

                {{-- Top Students Card --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-slate-800 dark:text-white text-sm">Top học sinh</h4>
                    </div>
                    @php
                        $topStudents = \App\Models\User::where('role', 'student')->orderByDesc('points')->take(5)->get();
                    @endphp
                    @if($topStudents->count() > 0)
                        <div class="space-y-3">
                            @foreach($topStudents as $student)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-800 dark:text-white">{{ $student->name }}</p>
                                            <p class="text-xs text-slate-400">{{ number_format($student->points) }} điểm</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold px-2 py-1 rounded-full
                                        {{ $loop->iteration === 1 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                        {{ $loop->iteration === 1 ? '🥇' : ($loop->iteration === 2 ? '🥈' : ($loop->iteration === 3 ? '🥉' : '#'.$loop->iteration)) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-400 text-center py-4">Chưa có dữ liệu</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
