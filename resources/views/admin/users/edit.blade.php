<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Chỉnh sửa tài khoản: {{ $user->name }}
            </h2>
            <a href="{{ route('admin.users.index') }}"
               class="text-sm text-indigo-600 hover:underline">← Quay lại danh sách</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">

                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    {{-- Tên --}}
                    <div class="mb-4">
                        <x-input-label for="name" value="Họ và tên" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full"
                            value="{{ old('name', $user->name) }}" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email"
                            class="mt-1 block w-full"
                            value="{{ old('email', $user->email) }}" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Vai trò --}}
                    <div class="mb-4">
                        <x-input-label for="role" value="Vai trò" />
                        <select id="role" name="role"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Học sinh</option>
                            <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Giáo viên</option>
                            <option value="admin"   {{ old('role', $user->role) === 'admin'   ? 'selected' : '' }}>Admin</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    {{-- Mật khẩu mới (tuỳ chọn) --}}
                    <div class="mb-4">
                        <x-input-label for="password" value="Mật khẩu mới (để trống nếu không đổi)" />
                        <x-text-input id="password" name="password" type="password"
                            class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Xác nhận mật khẩu --}}
                    <div class="mb-6">
                        <x-input-label for="password_confirmation" value="Xác nhận mật khẩu mới" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1 block w-full" autocomplete="new-password" />
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.users.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition text-sm">
                            Hủy
                        </a>
                        <x-primary-button>Lưu thay đổi</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
