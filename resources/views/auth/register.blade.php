<x-guest-layout>
    <div class="mb-8">
        <h1 class="font-display text-2xl font-semibold text-ink mb-1">Tạo tài khoản học tập</h1>
        <p class="text-sm text-ink/60">Miễn phí, chỉ mất chưa đến một phút.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Họ và tên')" />
            <x-text-input id="name" class="mt-1" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Mật khẩu')" />
            <x-text-input id="password" class="mt-1" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Xác nhận mật khẩu')" />
            <x-text-input id="password_confirmation" class="mt-1" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Tạo tài khoản') }}
        </x-primary-button>

        <p class="text-center text-sm text-ink/60">
            Đã có tài khoản?
            <a href="{{ route('login') }}" class="font-medium text-teal-700 hover:text-teal-800 underline">Đăng nhập</a>
        </p>
    </form>
</x-guest-layout>