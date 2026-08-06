<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-2xl font-bold">
                Sửa nội dung bài học
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                {{ $lesson->title }}
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto px-4">

            <form
                action="{{ route('lessons.contents.update', [$lesson, $content]) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-8">

                @csrf
                @method('PUT')


                {{-- TEXT --}}

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                    <h3 class="text-lg font-semibold mb-6">
                        Nội dung văn bản
                    </h3>

                    <x-input-label
                        for="content"
                        value="Nội dung bài học" />

                    <textarea
                        id="content"
                        name="content"
                        rows="12"
                        class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-3">{{ old('content', $content->content) }}</textarea>

                    <x-input-error
                        :messages="$errors->get('content')"
                        class="mt-2" />

                </div>


                {{-- IMAGE --}}

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                    <h3 class="text-lg font-semibold mb-6">
                        Hình ảnh
                    </h3>

                    @if($content->image)

                        <div class="mb-4">

                            <p class="text-sm text-gray-500 mb-2">
                                Hình ảnh hiện tại
                            </p>

                            <img
                                src="{{ asset('storage/' . $content->image) }}"
                                class="max-w-md rounded-xl border">

                        </div>

                    @endif

                    <x-input-label
                        for="image"
                        value="Thay hình ảnh mới" />

                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-3">

                    <p class="mt-2 text-xs text-gray-500">
                        Nếu không chọn ảnh mới thì ảnh hiện tại được giữ nguyên.
                    </p>

                    <x-input-error
                        :messages="$errors->get('image')"
                        class="mt-2" />

                </div>


                {{-- VIDEO --}}

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                    <h3 class="text-lg font-semibold mb-6">
                        Video
                    </h3>

                    <x-input-label
                        for="video_url"
                        value="Link video YouTube" />

                    <input
                        id="video_url"
                        type="url"
                        name="video_url"
                        value="{{ old('video_url', $content->video_url) }}"
                        class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-3">

                    <x-input-error
                        :messages="$errors->get('video_url')"
                        class="mt-2" />

                </div>


                {{-- ORDER --}}

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-8">

                    <x-input-label
                        for="order"
                        value="Thứ tự" />

                    <input
                        id="order"
                        type="number"
                        name="order"
                        min="0"
                        value="{{ old('order', $content->order) }}"
                        class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-3">

                </div>


                {{-- BUTTON --}}

                <div class="flex justify-end gap-4">

                    <a
                        href="{{ route('lessons.show', $lesson) }}"
                        class="px-6 py-3 rounded-lg border border-gray-300 bg-white font-medium">

                        Huỷ

                    </a>

                    <x-primary-button type="submit">

                        Cập nhật nội dung

                    </x-primary-button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>