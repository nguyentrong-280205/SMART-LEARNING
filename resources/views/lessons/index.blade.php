<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <h2 class="text-2xl font-bold text-gray-800">
                📖 Danh sách bài học
            </h2>

            @if(Auth::user()->isTeacher() || Auth::user()->isAdmin())

                <a
                    href="{{ route('lessons.create') }}"
                    class="inline-flex items-center px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition"
                >
                    + Thêm bài học
                </a>

            @endif

        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto px-4">

            {{-- Flash message --}}

            @if(session('success'))

                <div class="mb-6 rounded-lg border border-green-300 bg-green-100 p-4 text-green-700">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Search + Filter --}}

            <div class="bg-white rounded-xl shadow p-5 mb-6">

                <form
                    action="{{ route('lessons.index') }}"
                    method="GET"
                >

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="🔍 Tìm bài học..."
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        >

                        <select
                            name="subject_id"
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        >
                            <option value="">Tất cả môn học</option>
                            @foreach($subjects as $subj)
                                <option
                                    value="{{ $subj->id }}"
                                    {{ request('subject_id') == $subj->id ? 'selected' : '' }}
                                >
                                    {{ Str::limit($subj->title, 30) }}
                                </option>
                            @endforeach
                        </select>

                        <select
                            name="status"
                            class="rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        >

                            <option value="">
                                Tất cả Status
                            </option>

                            <option
                                value="draft"
                                {{ request('status') == 'draft' ? 'selected' : '' }}
                            >
                                Draft
                            </option>

                            <option
                                value="published"
                                {{ request('status') == 'published' ? 'selected' : '' }}
                            >
                                Published
                            </option>

                        </select>

                        <div class="flex gap-2">

                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 transition"
                            >
                                🔍 Lọc
                            </button>

                            <a
                                href="{{ route('lessons.index') }}"
                                class="rounded-lg bg-gray-300 px-4 py-2 hover:bg-gray-400 transition"
                            >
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

                            <th class="px-5 py-4 text-left">
                                STT
                            </th>

                            <th class="px-5 py-4 text-left">
                                Tên bài học
                            </th>

                            <th class="px-5 py-4 text-left">
                                Môn học
                            </th>

                            <th class="px-5 py-4 text-center">
                                Thứ tự
                            </th>

                            <th class="px-5 py-4 text-left">
                                Status
                            </th>

                            <th class="px-5 py-4 text-center">
                                Thao tác
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($lessons as $lesson)

                            <tr class="border-t hover:bg-gray-50 transition">

                                <td class="px-5 py-4">
                                    {{ $lessons->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ $lesson->title }}
                                </td>

                                <td class="px-5 py-4">

                                    {{ $lesson->subject->title ?? 'Không xác định' }}

                                </td>

                                <td class="px-5 py-4 text-center">

                                    {{ $lesson->order }}

                                </td>

                                <td class="px-5 py-4">

                                    @if($lesson->status === 'published')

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

                                    <div class="flex justify-center gap-2">

                                        {{-- Xem --}}

                                        <a
                                            href="{{ route('lessons.show', $lesson) }}"
                                            class="rounded-lg bg-blue-500 px-4 py-2 text-white hover:bg-blue-600"
                                        >
                                            👁️
                                        </a>


                                        {{-- Teacher/Admin --}}

                                        @if(
                                            Auth::user()->isAdmin() ||
                                            (
                                                Auth::user()->isTeacher() &&
                                                $lesson->subject->teacher_id === Auth::id()
                                            )
                                        )

                                            <a
                                                href="{{ route('lessons.edit', $lesson) }}"
                                                class="rounded-lg bg-yellow-500 px-4 py-2 text-white hover:bg-yellow-600"
                                            >
                                                ✏️
                                            </a>


                                            <form
                                                action="{{ route('lessons.destroy', $lesson) }}"
                                                method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn xóa bài học này?')"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700"
                                                >
                                                    🗑️
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="py-10 text-center text-gray-500"
                                >

                                    Chưa có bài học nào.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}

            <div class="mt-6">

                {{ $lessons->links() }}

            </div>

        </div>

    </div>

</x-app-layout>