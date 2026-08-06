<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-2xl font-bold">
                Thêm nội dung bài học
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Bài học: {{ $lesson->title }}
            </p>
        </div>

    </x-slot>


    <div class="py-8">

        <div class="max-w-5xl mx-auto px-4">

            {{-- THÔNG BÁO LỖI --}}

            @if ($errors->any())

                <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-700">

                    <p class="font-semibold mb-2">
                        Có lỗi xảy ra:
                    </p>

                    <ul class="list-disc list-inside text-sm">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- THÔNG TIN LESSON --}}

            <div class="mb-8 rounded-2xl border border-ink/10 bg-white shadow-sm p-8">

                <div class="flex items-center gap-3 mb-4">

                    <span
                        class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center font-mono text-xs">
                        01
                    </span>

                    <h3 class="text-lg font-semibold">
                        Thông tin bài học
                    </h3>

                </div>

                <h4 class="text-xl font-semibold text-gray-800">
                    {{ $lesson->title }}
                </h4>

                @if($lesson->description)

                    <p class="mt-3 text-gray-600">
                        {{ $lesson->description }}
                    </p>

                @endif

            </div>


            {{-- FORM NỘI DUNG --}}

            <form
                action="{{ route('lessons.contents.store', $lesson) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-8">

                @csrf


                {{-- TEXT --}}

                <div class="rounded-2xl border border-ink/10 bg-white shadow-sm p-8">

                    <div class="flex items-center gap-3 mb-6">

                        <span
                            class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center font-mono text-xs">
                            02
                        </span>

                        <h3 class="text-lg font-semibold">
                            Nội dung văn bản
                        </h3>

                    </div>


                    <div>

                        <x-input-label
                            for="content"
                            value="Nội dung bài học" />

                        <textarea
                            id="content"
                            name="content"
                            rows="12"
                            class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-base shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500"
                            placeholder="Nhập nội dung bài học...">{{ old('content') }}</textarea>

                        <x-input-error
                            :messages="$errors->get('content')"
                            class="mt-2" />

                    </div>

                </div>


                {{-- HÌNH ẢNH --}}

                <div class="rounded-2xl border border-ink/10 bg-white shadow-sm p-8">

                    <div class="flex items-center gap-3 mb-6">

                        <span
                            class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-mono text-xs">
                            03
                        </span>

                        <h3 class="text-lg font-semibold">
                            Hình ảnh
                        </h3>

                    </div>


                    <div>

                        <x-input-label
                            for="image"
                            value="Hình ảnh minh họa" />

                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept="image/*"
                            class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-3">

                        <p class="mt-2 text-xs text-gray-500">
                            PNG, JPG, JPEG — tối đa 2MB.
                        </p>

                        <x-input-error
                            :messages="$errors->get('image')"
                            class="mt-2" />

                    </div>

                </div>


                {{-- VIDEO --}}

                <div class="rounded-2xl border border-ink/10 bg-white shadow-sm p-8">

                    <div class="flex items-center gap-3 mb-6">

                        <span
                            class="w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center font-mono text-xs">
                            04
                        </span>

                        <h3 class="text-lg font-semibold">
                            Video
                        </h3>

                    </div>


                    <div>

                        <x-input-label
                            for="video_url"
                            value="Link video" />

                        <input
                            id="video_url"
                            type="url"
                            name="video_url"
                            value="{{ old('video_url') }}"
                            placeholder="https://www.youtube.com/watch?v=..."
                            class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-3">

                        <p class="mt-2 text-xs text-gray-500">
                            Có thể sử dụng link YouTube hoặc video trực tuyến.
                        </p>

                        <x-input-error
                            :messages="$errors->get('video_url')"
                            class="mt-2" />

                    </div>

                </div>


                {{-- THỨ TỰ --}}

                <div class="rounded-2xl border border-ink/10 bg-white shadow-sm p-8">

                    <div class="flex items-center gap-3 mb-6">

                        <span
                            class="w-8 h-8 rounded-full bg-gray-600 text-white flex items-center justify-center font-mono text-xs">
                            05
                        </span>

                        <h3 class="text-lg font-semibold">
                            Thứ tự nội dung
                        </h3>

                    </div>


                    <x-input-label
                        for="order"
                        value="Thứ tự" />

                    <input
                        id="order"
                        type="number"
                        name="order"
                        min="0"
                        value="{{ old('order', 0) }}"
                        class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-3">

                    <p class="mt-2 text-xs text-gray-500">
                        Số càng nhỏ thì nội dung càng xuất hiện trước.
                    </p>

                    <x-input-error
                        :messages="$errors->get('order')"
                        class="mt-2" />

                </div>


                {{-- BUTTON --}}

                <div class="flex justify-end gap-4 pt-2">

                    <a
                        href="{{ route('lessons.show', $lesson) }}"
                        class="px-6 py-3 rounded-lg border border-gray-300 bg-white font-medium hover:bg-gray-50 transition">

                        Quay lại bài học

                    </a>


                    <x-primary-button type="submit">

                        Lưu nội dung

                    </x-primary-button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>