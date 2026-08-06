<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-2xl font-bold">
                {{ $lesson->title }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Bài học
            </p>
        </div>

    </x-slot>


    <div class="py-8">

        <div class="max-w-5xl mx-auto px-4">

            {{-- THÔNG BÁO --}}

            @if(session('success'))

                <div class="mb-6 rounded-lg border border-green-300 bg-green-50 px-5 py-4 text-green-700">
                    {{ session('success') }}
                </div>

            @endif


            {{-- THÔNG TIN BÀI HỌC --}}

            <div class="mb-8 rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <h3 class="text-xl font-semibold">
                            {{ $lesson->title }}
                        </h3>

                        @if($lesson->description)

                            <p class="mt-3 text-gray-600">
                                {{ $lesson->description }}
                            </p>

                        @endif

                    </div>

                    {{-- SỬA LESSON --}}

                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())

                        <a
                            href="{{ route('lessons.edit', $lesson) }}"
                            class="shrink-0 px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                            Sửa bài học

                        </a>

                    @endif

                </div>

            </div>


            {{-- DANH SÁCH NỘI DUNG --}}

            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                <div class="flex items-center justify-between gap-4 mb-6">

                    <h3 class="text-lg font-semibold">
                        Nội dung bài học
                    </h3>

                    {{-- THÊM NỘI DUNG --}}

                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())

                        <a
                            href="{{ route('lessons.contents.create', $lesson) }}"
                            class="px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">

                            + Thêm nội dung

                        </a>

                    @endif

                </div>


                @if($lesson->contents->count() > 0)

                    <div class="space-y-8">

                        @foreach($lesson->contents as $content)

                            <div class="relative border-b border-gray-200 pb-8 last:border-b-0">

                                {{-- SỐ THỨ TỰ --}}

                                <div class="flex items-start justify-between gap-4 mb-5">

                                    <div class="flex items-center gap-3">

                                        <span
                                            class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center text-sm font-semibold">

                                            {{ $loop->iteration }}

                                        </span>

                                        <span class="text-sm text-gray-500">
                                            Nội dung {{ $loop->iteration }}
                                        </span>

                                    </div>


                                    {{-- NÚT SỬA / XÓA --}}

                                    @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())

                                        <div class="flex items-center gap-2">

                                            {{-- SỬA --}}

                                            <a
                                                href="{{ route('lessons.contents.edit', [$lesson, $content]) }}"
                                                class="px-3 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

                                                Sửa

                                            </a>


                                            {{-- XÓA --}}

                                            <form
                                                action="{{ route('lessons.contents.destroy', [$lesson, $content]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa nội dung này không?');">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">

                                                    Xóa

                                                </button>

                                            </form>

                                        </div>

                                    @endif

                                </div>


                                {{-- TEXT --}}

                                @if($content->content)

                                    <div class="mb-6">

                                        <div class="prose max-w-none text-gray-700 leading-relaxed">

                                            {!! nl2br(e($content->content)) !!}

                                        </div>

                                    </div>

                                @endif


                                {{-- HÌNH ẢNH --}}

                                @if($content->image)

                                    <div class="mb-6">

                                        <img
                                            src="{{ asset('storage/' . $content->image) }}"
                                            alt="Hình ảnh bài học"
                                            class="max-w-full rounded-xl border border-gray-200 shadow-sm">

                                    </div>

                                @endif


                                {{-- VIDEO --}}

                                @if($content->video_url)

                                    <div class="mb-6">

                                        <h4 class="font-medium mb-3">
                                            Video bài học
                                        </h4>

                                        @php

                                            $videoUrl = $content->video_url;
                                            $embedUrl = null;

                                            /*
                                             * YouTube:
                                             * https://www.youtube.com/watch?v=VIDEO_ID
                                             */

                                            if (str_contains($videoUrl, 'youtube.com/watch?v=')) {

                                                $videoId = explode('v=', $videoUrl)[1];

                                                $videoId = explode('&', $videoId)[0];

                                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;

                                            }

                                            /*
                                             * YouTube:
                                             * https://youtu.be/VIDEO_ID
                                             */

                                            elseif (str_contains($videoUrl, 'youtu.be/')) {

                                                $videoId = explode('youtu.be/', $videoUrl)[1];

                                                $videoId = explode('?', $videoId)[0];

                                                $embedUrl = 'https://www.youtube.com/embed/' . $videoId;

                                            }

                                            /*
                                             * YouTube embed
                                             */

                                            elseif (str_contains($videoUrl, 'youtube.com/embed/')) {

                                                $embedUrl = $videoUrl;

                                            }

                                        @endphp


                                        @if($embedUrl)

                                            <div class="aspect-video w-full overflow-hidden rounded-xl bg-black">

                                                <iframe
                                                    src="{{ $embedUrl }}"
                                                    class="w-full h-full"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                    allowfullscreen>
                                                </iframe>

                                            </div>

                                        @else

                                            <div class="rounded-lg border border-yellow-200 bg-yellow-50 px-4 py-3">

                                                <p class="text-sm text-yellow-700">
                                                    Link video chưa được hỗ trợ để phát trực tiếp.
                                                </p>

                                                <a
                                                    href="{{ $videoUrl }}"
                                                    target="_blank"
                                                    class="mt-2 inline-block text-sm font-medium text-teal-600 hover:underline">

                                                    Mở video

                                                </a>

                                            </div>

                                        @endif

                                    </div>

                                @endif


                                {{-- THÔNG TIN THỨ TỰ --}}

                                <div class="mt-4 text-xs text-gray-400">

                                    Thứ tự: {{ $content->order }}

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="rounded-lg bg-gray-50 border border-gray-200 px-5 py-6 text-gray-500 text-center">

                        Chưa có nội dung hiển thị.

                    </div>

                @endif

            </div>


            {{-- BUTTON CUỐI TRANG --}}

            <div class="mt-6 flex justify-between">

                <a
                    href="{{ route('lessons.index') }}"
                    class="px-6 py-3 rounded-lg border border-gray-300 bg-white font-medium text-gray-700 hover:bg-gray-50 transition">

                    ← Danh sách bài học

                </a>


                @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())

                    <a
                        href="{{ route('lessons.contents.create', $lesson) }}"
                        class="px-6 py-3 rounded-lg bg-teal-600 text-white font-medium hover:bg-teal-700 transition">

                        + Thêm nội dung

                    </a>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>