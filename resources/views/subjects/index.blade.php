<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <h2 class="text-2xl font-bold text-gray-800">
                📚 Danh sách môn học
            </h2>

            @can('create', \App\Models\Subject::class)

                <a
                    href="{{ route('subjects.create') }}"
                    class="inline-flex items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">

                    + Thêm môn học

                </a>

            @endcan

        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4">

            {{-- Flash Message --}}
            <x-flash-message />

            {{-- Search + Filter --}}
            <div class="bg-white rounded-xl shadow p-5 mb-6">

                <form action="{{ route('subjects.index') }}" method="GET">

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="🔍 Tìm môn học..."
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">

                        <select
                            name="level"
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">

                            <option value="">Tất cả Level</option>

                            <option value="beginner"
                                {{ request('level') == 'beginner' ? 'selected' : '' }}>
                                Beginner
                            </option>

                            <option value="intermediate"
                                {{ request('level') == 'intermediate' ? 'selected' : '' }}>
                                Intermediate
                            </option>

                            <option value="advanced"
                                {{ request('level') == 'advanced' ? 'selected' : '' }}>
                                Advanced
                            </option>

                        </select>

                        <select
                            name="status"
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">

                            <option value="">Tất cả Status</option>

                            <option value="draft"
                                {{ request('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ request('status') == 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>

                        <div class="flex gap-2">

                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 transition">

                                🔍 Lọc

                            </button>

                            <a
                                href="{{ route('subjects.index') }}"
                                class="rounded-lg bg-gray-300 px-4 py-2 hover:bg-gray-400 transition">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

            {{-- Table --}}
            <div class="overflow-hidden rounded-xl bg-white shadow">

                <table class="min-w-full">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="px-5 py-4 text-left">Ảnh</th>

                            <th class="px-5 py-4 text-left">Tên môn học</th>

                            <th class="px-5 py-4 text-left">Level</th>

                            <th class="px-5 py-4 text-left">Status</th>

                            <th class="px-5 py-4 text-left">Giáo viên</th>

                            <th class="px-5 py-4 text-center">Thao tác</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($subjects as $subject)

                            <tr class="border-t hover:bg-gray-50 transition">

                                <td class="px-5 py-4">

                                    @if($subject->thumbnail)

                                        <img
                                            src="{{ asset('storage/'.$subject->thumbnail) }}"
                                            class="h-16 w-24 rounded-lg object-cover">

                                    @else

                                        <span class="text-gray-400">Không có</span>

                                    @endif

                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    <a href="{{ route('subjects.show', $subject) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                        {{ $subject->title }}
                                    </a>
                                </td>

                                <td class="px-5 py-4">
                                    @switch($subject->level)
                                        @case('beginner')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700">
                                                Beginner
                                            </span>
                                            @break
                                        @case('intermediate')
                                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm text-yellow-700">
                                                Intermediate
                                            </span>
                                            @break
                                        @default
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-sm text-red-700">
                                                Advanced
                                            </span>
                                    @endswitch
                                </td>

                                <td class="px-5 py-4">
                                    @if($subject->status == 'published')
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700">
                                            Published
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-3 py-1 text-sm text-gray-700">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    {{ $subject->teacher->name }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2">
                                        {{-- Xem chi tiết --}}
                                        <a href="{{ route('subjects.show', $subject) }}"
                                           class="rounded-lg bg-indigo-600 px-3 py-2 text-white hover:bg-indigo-700" title="Xem chi tiết">
                                            👁️
                                        </a>

                                        {{-- Teacher/Admin được sửa nếu Policy cho phép --}}
                                        @can('update', $subject)
                                            <a href="{{ route('subjects.edit', $subject) }}"
                                               class="rounded-lg bg-yellow-500 px-3 py-2 text-white hover:bg-yellow-600" title="Chỉnh sửa">
                                                ✏️
                                            </a>
                                        @endcan

                                        {{-- Teacher/Admin được xóa nếu Policy cho phép --}}
                                        @can('delete', $subject)
                                            <form action="{{ route('subjects.destroy', $subject) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa môn học này không?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-red-600 px-3 py-2 text-white hover:bg-red-700" title="Xóa">
                                                    🗑️
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="py-10 text-center text-gray-500">

                                    @if(request()->filled('search') || request()->filled('level') || request()->filled('status'))

                                        Không tìm thấy môn học phù hợp.

                                    @else

                                        Chưa có môn học nào.

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">

                {{ $subjects->links() }}

            </div>

        </div>

    </div>

</x-app-layout>