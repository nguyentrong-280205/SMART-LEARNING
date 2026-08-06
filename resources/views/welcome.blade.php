<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Learning — Học một lần, nhớ rất lâu</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600|inter:400,500,600|jetbrains-mono:500&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-dots {
            background-image: radial-gradient(#1C2333 0.7px, transparent 0.7px);
            background-size: 18px 18px;
            opacity: 0.06;
        }
        .flip-card { perspective: 1200px; }
        .flip-card-inner {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s cubic-bezier(0.4, 0.2, 0.2, 1);
        }
        .flip-card.is-flipped .flip-card-inner { transform: rotateY(180deg); }
        .flip-face {
            position: absolute; inset: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        .flip-face-back { transform: rotateY(180deg); }
        .punch-hole {
            width: 10px; height: 10px; border-radius: 9999px;
            background: #F1F0E8;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.15);
        }
        .reveal { opacity: 0; transform: translateY(16px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @media (prefers-reduced-motion: reduce) {
            .reveal { opacity: 1; transform: none; transition: none; }
            .flip-card-inner { transition: none; }
        }
    </style>
</head>
<body class="font-sans antialiased bg-paper text-ink">

    <header class="border-b border-ink/10">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-ink flex items-center justify-center text-paper font-display font-semibold text-sm">SL</div>
                <span class="font-display font-semibold text-lg tracking-tight">Smart Learning</span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-5">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-teal-700">Vào học</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-ink/70 hover:text-ink">Đăng nhập</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
                                Bắt đầu học miễn phí
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <main class="relative overflow-hidden">
        <div class="absolute inset-0 bg-dots pointer-events-none"></div>

        <section class="relative max-w-6xl mx-auto px-6 pt-20 pb-24 grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-100 text-indigo-700 font-mono text-xs uppercase tracking-wide mb-6">
                    Phương pháp lặp lại ngắt quãng
                </span>
                <h1 class="font-display text-5xl sm:text-6xl font-semibold leading-[1.05] tracking-tight mb-6">
                    Học một lần,<br>nhớ rất lâu.
                </h1>
                <p class="text-lg text-ink/70 max-w-md mb-8 leading-relaxed">
                    Smart Learning theo dõi từng thẻ bạn từng quên, rồi dùng AI để nhắc bạn ôn lại đúng thẻ, đúng lúc — trước khi trí nhớ kịp phai.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-lg bg-teal-600 text-white font-medium hover:bg-teal-700 transition">
                        Bắt đầu học miễn phí
                    </a>
                    <a href="#how" class="px-6 py-3.5 rounded-lg border border-ink/15 font-medium hover:bg-ink/5 transition">
                        Xem cách hoạt động
                    </a>
                </div>
            </div>

            <div class="flex justify-center lg:justify-end">
                <div class="flip-card w-72 h-44 cursor-pointer" onclick="this.classList.toggle('is-flipped')">
                    <div class="absolute w-full h-full rounded-2xl bg-teal-100 rotate-6 translate-x-3 translate-y-3"></div>
                    <div class="absolute w-full h-full rounded-2xl bg-amber-100 -rotate-3 -translate-x-2 translate-y-1"></div>
                    <div class="flip-card-inner w-full h-full">
                        <div class="flip-face flex flex-col justify-between rounded-2xl bg-ink text-paper p-6 shadow-lg">
                            <div class="flex justify-between items-start">
                                <span class="punch-hole"></span>
                                <span class="font-mono text-xs text-paper/50 uppercase">Câu hỏi</span>
                            </div>
                            <p class="font-display text-xl">Bạn muốn đạt được một kết quả học tập thật tốt chứ?</p>
                            <span class="font-mono text-xs text-paper/40">Nhấn để lật thẻ →</span>
                        </div>
                        <div class="flip-face flip-face-back flex flex-col justify-between rounded-2xl bg-teal-600 text-white p-6 shadow-lg">
                            <div class="flex justify-between items-start">
                                <span class="punch-hole"></span>
                                <span class="font-mono text-xs text-white/60 uppercase">Trả lời</span>
                            </div>
                            <p class="font-display text-xl">Tất nhiên rồi!</p>
                            <span class="font-mono text-xs text-white/50">Ôn lại sau 3 ngày</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="how" class="reveal relative max-w-6xl mx-auto px-6 py-20 border-t border-ink/10">
            <h2 class="font-display text-3xl font-semibold mb-12 text-center">Cách Smart Learning hoạt động</h2>
            <div class="grid sm:grid-cols-3 gap-10">
                <div>
                    <span class="font-mono text-sm text-teal-700">01</span>
                    <h3 class="font-display text-lg font-semibold mt-2 mb-2">Ghi nhớ ban đầu</h3>
                    <p class="text-ink/70">Học theo bộ flashcard giáo viên đã chuẩn bị sẵn cho từng môn, từng chủ đề.</p>
                </div>
                <div>
                    <span class="font-mono text-sm text-teal-700">02</span>
                    <h3 class="font-display text-lg font-semibold mt-2 mb-2">AI phát hiện lỗ hổng</h3>
                    <p class="text-ink/70">Hệ thống ghi nhận thẻ bạn hay trả lời sai, phân tích để tìm điểm cần củng cố.</p>
                </div>
                <div>
                    <span class="font-mono text-sm text-teal-700">03</span>
                    <h3 class="font-display text-lg font-semibold mt-2 mb-2">Ôn đúng lúc</h3>
                    <p class="text-ink/70">Thuật toán lặp lại ngắt quãng lên lịch ôn tập tối ưu, không sớm không muộn.</p>
                </div>
            </div>
        </section>

        <section class="reveal relative max-w-6xl mx-auto px-6 py-20 border-t border-ink/10">
            <h2 class="font-display text-3xl font-semibold mb-12 text-center">Mọi thứ bạn cần để học nghiêm túc</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['tag' => 'Flashcard', 'color' => 'teal', 'title' => 'Flashcard AI', 'desc' => 'Nhắc lại thông minh, gợi ý nội dung ôn theo mức độ quên của bạn.'],
                        ['tag' => 'Quiz', 'color' => 'amber', 'title' => 'Quiz học tập', 'desc' => 'Học dạng game, có điểm, tăng tương tác và động lực học mỗi ngày.'],
                        ['tag' => 'Tracking', 'color' => 'indigo', 'title' => 'Theo dõi tiến độ', 'desc' => 'Theo dõi mục tiêu, chuỗi ngày học, tránh bỏ cuộc giữa chừng.'],
                        ['tag' => 'AI', 'color' => 'indigo', 'title' => 'Gợi ý lộ trình', 'desc' => 'Phân tích điểm yếu, cá nhân hóa thứ tự bài học cho riêng bạn.'],
                        ['tag' => 'Quản lý', 'color' => 'teal', 'title' => 'Hệ thống toàn diện', 'desc' => 'Học viên, giáo viên, điểm số, lộ trình — quản lý trong một nơi.'],
                    ];
                @endphp
                @foreach ($features as $f)
                    <div class="relative rounded-2xl bg-white border border-ink/10 p-6 pt-8">
                        <span class="punch-hole absolute -top-1 left-6 border border-ink/10"></span>
                        <span class="font-mono text-xs uppercase tracking-wide text-{{ $f['color'] }}-700">{{ $f['tag'] }}</span>
                        <h3 class="font-display text-lg font-semibold mt-2 mb-2">{{ $f['title'] }}</h3>
                        <p class="text-ink/70 text-sm leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="reveal relative max-w-6xl mx-auto px-6 py-20 border-t border-ink/10">
            <h2 class="font-display text-3xl font-semibold mb-12 text-center">Dù bạn là ai trong lớp học</h2>
            <div class="grid sm:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-teal-50 p-7">
                    <h3 class="font-display font-semibold text-lg mb-2">Học viên</h3>
                    <p class="text-ink/70 text-sm leading-relaxed">Ôn flashcard, làm quiz, theo dõi tiến độ và nhận gợi ý học tập cá nhân hóa từ AI.</p>
                </div>
                <div class="rounded-2xl bg-amber-100 p-7">
                    <h3 class="font-display font-semibold text-lg mb-2">Giáo viên</h3>
                    <p class="text-ink/70 text-sm leading-relaxed">Tạo môn học, bộ flashcard, đề quiz và xem học viên nào cần hỗ trợ thêm.</p>
                </div>
                <div class="rounded-2xl bg-indigo-100 p-7">
                    <h3 class="font-display font-semibold text-lg mb-2">Quản trị viên</h3>
                    <p class="text-ink/70 text-sm leading-relaxed">Quản lý toàn hệ thống, tài khoản và số liệu tổng quan trong một dashboard.</p>
                </div>
            </div>
        </section>

        <section class="relative bg-ink text-paper">
            <div class="max-w-6xl mx-auto px-6 py-20 text-center">
                <h2 class="font-display text-3xl sm:text-4xl font-semibold mb-6">Sẵn sàng để nhớ lâu hơn?</h2>
                <a href="{{ route('register') }}" class="inline-block px-7 py-3.5 rounded-lg bg-teal-600 text-white font-medium hover:bg-teal-500 transition">
                    Bắt đầu học miễn phí
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-ink/10 py-8">
        <div class="max-w-6xl mx-auto px-6 text-center text-sm text-ink/50">
            © {{ date('Y') }} Smart Learning. Học một lần, nhớ rất lâu.
        </div>
    </footer>

    <script>
        const revealEls = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('is-visible'); });
        }, { threshold: 0.15 });
        revealEls.forEach(el => io.observe(el));
    </script>
</body>
</html>