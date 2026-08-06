<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Smart Learning') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600|inter:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-dots {
            background-image: radial-gradient(#F1F0E8 0.7px, transparent 0.7px);
            background-size: 18px 18px;
            opacity: 0.15;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen grid lg:grid-cols-2">

        {{-- Panel thương hiệu --}}
        <div class="hidden lg:flex flex-col justify-between bg-ink text-paper p-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-dots pointer-events-none"></div>

            <a href="/" class="relative flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-paper flex items-center justify-center text-ink font-display font-semibold text-sm">SL</div>
                <span class="font-display font-semibold text-lg">Smart Learning</span>
            </a>

            <div class="relative max-w-sm">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-500/20 text-indigo-100 font-mono text-xs uppercase tracking-wide mb-6">
                    Ôn tập cùng AI
                </span>
                <h2 class="font-display text-4xl font-semibold leading-tight mb-4">
                    Học một lần,<br>nhớ rất lâu.
                </h2>
                <p class="text-paper/70 leading-relaxed">
                    Flashcard nhắc đúng lúc, quiz có điểm, AI theo dõi từng lỗ hổng kiến thức của bạn.
                </p>
            </div>

            <div class="relative flex items-center gap-3">
                <div class="w-16 h-11 rounded-lg bg-teal-600 rotate-[-6deg] shadow-lg"></div>
                <div class="w-16 h-11 rounded-lg bg-amber-500 rotate-[4deg] -ml-8 shadow-lg"></div>
                <span class="text-sm text-paper/50 font-mono ml-2">Hàng nghìn thẻ đang chờ bạn ôn lại</span>
            </div>
        </div>

        {{-- Panel form --}}
        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 bg-paper lg:bg-white">
            <div class="mx-auto w-full max-w-sm">
                <div class="lg:hidden flex items-center gap-2.5 mb-10 justify-center">
                    <div class="w-9 h-9 rounded-lg bg-ink flex items-center justify-center text-paper font-display font-semibold text-sm">SL</div>
                    <span class="font-display font-semibold text-lg text-ink">Smart Learning</span>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>