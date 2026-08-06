<x-guest-layout>
    <div class="mb-8">
        <h1 class="font-display text-2xl font-semibold text-ink mb-1">Chào bạn quay lại</h1>
        <p class="text-sm text-ink/60">Đăng nhập để tiếp tục lộ trình học của bạn.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Mật khẩu')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-ink/70">
                <input type="checkbox" name="remember" class="rounded border-ink/20 text-teal-600 shadow-sm focus:ring-teal-500">
                Ghi nhớ đăng nhập
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-teal-700 hover:text-teal-800 underline" href="{{ route('password.request') }}">
                    Quên mật khẩu?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Đăng nhập') }}
        </x-primary-button>

        <p class="text-center text-sm text-ink/60">
            Chưa có tài khoản?
            <a href="{{ route('register') }}" class="font-medium text-teal-700 hover:text-teal-800 underline">Đăng ký miễn phí</a>
        </p>
    </form>
</x-guest-layout>