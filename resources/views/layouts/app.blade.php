<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Learning System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 min-h-screen" x-data="{ mobileSidebarOpen: false }">

        {{-- Sidebar (Desktop) --}}
        @auth
            @include('layouts.sidebar')
        @endauth

        {{-- Mobile Top Bar --}}
        @auth
        <div class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 z-40 flex items-center justify-between px-4">
            <div class="flex items-center gap-3">
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">SL</div>
                    <span class="font-bold text-slate-800 dark:text-white">Smart<span class="text-indigo-600">Learning</span></span>
                </a>
            </div>
            <div class="flex items-center gap-2">
                @if(Auth::user()->isStudent())
                    <span class="text-amber-600 font-bold text-sm">🏆 {{ number_format(Auth::user()->points) }}</span>
                    <span class="text-rose-600 font-bold text-sm">🔥 {{ Auth::user()->streak }}</span>
                @endif
            </div>
        </div>
        @endauth

        {{-- Mobile Sidebar Overlay --}}
        @auth
        <div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="lg:hidden fixed inset-0 bg-black/50 z-50" @click="mobileSidebarOpen = false" x-cloak></div>
        <div x-show="mobileSidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="lg:hidden fixed inset-y-0 left-0 w-64 z-50" x-cloak>
            @include('layouts.sidebar')
        </div>
        @endauth

        {{-- Main Content Area --}}
        <div class="lg:ml-64 min-h-screen flex flex-col">
            {{-- Top Header Bar --}}
            @auth
            <header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 shadow-sm sticky top-0 z-30 hidden lg:block">
                <div class="flex items-center justify-between px-6 lg:px-8 h-16">
                    {{-- Page Title / Header Slot --}}
                    <div class="flex-1">
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    {{-- Right Side: Gamification + User --}}
                    <div class="flex items-center gap-4">
                        @if(Auth::user()->isStudent())
                            <div class="flex items-center gap-4 text-sm">
                                <div class="flex items-center gap-1.5 text-amber-600 font-bold" title="Điểm thưởng">
                                    <span>🏆</span>
                                    <span>{{ number_format(Auth::user()->points) }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-rose-600 font-bold" title="Chuỗi học tập">
                                    <span>🔥</span>
                                    <span>{{ Auth::user()->streak }}</span>
                                </div>
                            </div>
                            <div class="w-px h-6 bg-slate-200 dark:bg-slate-700"></div>
                        @endif

                        {{-- Role Badge --}}
                        @php
                            $roleBadge = match(Auth::user()->role) {
                                'admin'   => 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                                'teacher' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800',
                                default   => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                            };
                            $roleLabel = match(Auth::user()->role) {
                                'admin'   => 'Admin',
                                'teacher' => 'Giáo viên',
                                default   => 'Học sinh',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $roleBadge }}">{{ $roleLabel }}</span>

                        {{-- Notification Bell --}}
                        <button class="relative p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </button>

                        {{-- User Avatar --}}
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-xs">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200 hidden xl:inline">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">Tài khoản</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Đăng xuất
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </header>
            @endauth

            {{-- Global Flash Messages --}}
            @if(session('success') || session('error'))
                <div class="px-4 sm:px-6 lg:px-8 mt-4">
                    @if(session('success'))
                        <div class="flex items-center p-4 mb-2 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950 dark:text-emerald-300 rounded-xl border border-emerald-200 dark:border-emerald-800 shadow-sm" role="alert">
                            <svg class="w-5 h-5 me-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flex items-center p-4 mb-2 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950 dark:text-rose-300 rounded-xl border border-rose-200 dark:border-rose-800 shadow-sm" role="alert">
                            <svg class="w-5 h-5 me-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 pt-16 lg:pt-0">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <footer class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 py-4 mt-auto">
                <div class="px-4 text-center text-xs text-slate-500 dark:text-slate-400">
                    &copy; {{ date('Y') }} Smart Learning System. Tất cả quyền được bảo lưu.
                </div>
            </footer>
        </div>

        @stack('scripts')

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </body>
</html>
