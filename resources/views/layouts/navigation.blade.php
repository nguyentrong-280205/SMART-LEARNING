<nav x-data="{ open: false }" class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-40 shadow-xs">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-6">
                <!-- Logo & Brand Name -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-indigo-200 dark:shadow-none group-hover:bg-indigo-700 transition">
                            SL
                        </div>
                        <span class="font-bold text-lg text-slate-800 dark:text-white tracking-tight hidden sm:inline-block">
                            Smart<span class="text-indigo-600 dark:text-indigo-400">Learning</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:flex sm:items-center">
                    <a href="{{ route('dashboard') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                        Dashboard
                    </a>
                    
                    <a href="{{ route('subjects.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('subjects.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                        Môn học
                    </a>

                    <a href="{{ route('lessons.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('lessons.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                        Bài học
                    </a>

                    @if (Auth::user()->isStudent())
                        <a href="{{ route('learning.my-courses') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('learning.my-courses') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                            Môn học của tôi
                        </a>
                        <a href="{{ route('learning.leaderboard') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('learning.leaderboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                            Bảng xếp hạng
                        </a>
                    @endif

                    @if (Auth::user()->isAdmin() || Auth::user()->isTeacher())
                        <a href="{{ route('enrollments.index') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('enrollments.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                            Quản lý Đăng ký
                        </a>
                    @endif

                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700' }}">
                            Quản lý người dùng
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown & User Role Badge -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if(Auth::user()->isStudent())
                    <div class="flex items-center gap-4 mr-4 text-sm">
                        <div class="flex items-center gap-1 text-amber-600 font-bold" title="Điểm thưởng">
                            <span>🏆</span>
                            <span>{{ number_format(Auth::user()->points) }}</span>
                        </div>
                        <div class="flex items-center gap-1 text-rose-600 font-bold" title="Chuỗi học tập liên tục">
                            <span>🔥</span>
                            <span>{{ Auth::user()->streak }}</span>
                        </div>
                    </div>
                @endif
                <!-- User Role Badge -->
                @php
                    $roleBadge = match(Auth::user()->role) {
                        'admin'   => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                        'teacher' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800',
                        default   => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                    };
                    $roleName = match(Auth::user()->role) {
                        'admin'   => 'Admin',
                        'teacher' => 'Giáo viên',
                        default   => 'Học sinh',
                    };
                @endphp

                <span class="me-3 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $roleBadge }}">
                    {{ $roleName }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-200 dark:border-slate-700 text-sm font-medium rounded-lg text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="ms-1.5 h-4 w-4 fill-current text-slate-400" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Tài khoản
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Đăng xuất
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                Dashboard
            </a>
            <a href="{{ route('subjects.index') }}"
               class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('subjects.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                Môn học
            </a>
            <a href="{{ route('lessons.index') }}"
               class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('lessons.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                Bài học
            </a>
            @if (Auth::user()->isStudent())
                <a href="{{ route('learning.my-courses') }}"
                   class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('learning.my-courses') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                    Môn học của tôi
                </a>
                <a href="{{ route('learning.leaderboard') }}"
                   class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('learning.leaderboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                    Bảng xếp hạng
                </a>
            @endif
            @if (Auth::user()->isAdmin() || Auth::user()->isTeacher())
                <a href="{{ route('enrollments.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('enrollments.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                    Quản lý Đăng ký
                </a>
            @endif
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.users.index') }}"
                   class="block px-3 py-2 rounded-lg text-base font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'text-slate-600 dark:text-slate-300' }}">
                    Quản lý người dùng
                </a>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-slate-200 dark:border-slate-700 px-4">
            <div class="flex items-center justify-between">
                <div>
                    <div class="font-semibold text-base text-slate-800 dark:text-slate-200">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $roleBadge }}">
                    {{ $roleName }}
                </span>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}"
                   class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700">
                    Tài khoản
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                        Đăng xuất
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
