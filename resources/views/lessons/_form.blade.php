<form
    action="{{ isset($lesson) ? route('lessons.update', $lesson) : route('lessons.store') }}"
    method="POST"
    class="space-y-8">

    @csrf

    @isset($lesson)
        @method('PUT')
    @endisset


    {{-- ====================== --}}
    {{-- THÔNG TIN BÀI HỌC --}}
    {{-- ====================== --}}

    <div class="relative rounded-2xl border border-ink/10 bg-white shadow-sm p-8 sm:p-10 overflow-hidden">

        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-teal-600"></div>

        <div class="flex items-center gap-3 mb-8">

            <span class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center font-mono text-xs shrink-0">
                01
            </span>

            <h3 class="font-display text-lg font-semibold text-ink">
                Thông tin bài học
            </h3>

        </div>


        {{-- SUBJECT --}}

        <div class="mb-6">

            <x-input-label
                for="subject_id"
                value="Môn học"
                :required="true"
            />

            <select
                id="subject_id"
                name="subject_id"
                required
                class="block mt-1 w-full rounded-lg border border-ink/20 bg-white px-4 py-2.5 text-base text-ink shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition"
            >

                <option value="">
                    -- Chọn môn học --
                </option>

                @foreach($subjects as $subject)

                    <option
                        value="{{ $subject->id }}"
                        {{ old('subject_id', $lesson->subject_id ?? '') == $subject->id ? 'selected' : '' }}
                    >
                        {{ $subject->title }}
                    </option>

                @endforeach

            </select>

            <x-input-error
                :messages="$errors->get('subject_id')"
                class="mt-2"
            />

        </div>


        {{-- TITLE --}}

        <div class="mb-6">

            <x-input-label
                for="title"
                value="Tên bài học"
                :required="true"
            />

            <x-text-input
                id="title"
                type="text"
                name="title"
                placeholder="Ví dụ: Giới thiệu về lập trình hướng đối tượng"
                value="{{ old('title', $lesson->title ?? '') }}"
                required
            />

            <x-input-error
                :messages="$errors->get('title')"
                class="mt-2"
            />

        </div>


        {{-- SLUG --}}

        <div class="mb-6">

            <x-input-label
                for="slug"
                value="Slug"
            />

            <input
                id="slug"
                type="text"
                readonly
                value="{{ old('slug', $lesson->slug ?? '') }}"
                class="block w-full rounded-lg border border-ink/10 bg-paper text-ink/50 font-mono text-sm px-4 py-2.5 cursor-not-allowed"
            >

            <p class="mt-1.5 text-xs text-ink/40">
                Tự động tạo từ tên bài học.
            </p>

        </div>


        {{-- DESCRIPTION --}}

        <div>

            <x-input-label
                for="description"
                value="Mô tả"
            />

            <textarea
                id="description"
                name="description"
                rows="5"
                class="block w-full rounded-lg border border-ink/20 bg-white px-4 py-2.5 text-base text-ink placeholder:text-ink/30 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition"
                placeholder="Nhập mô tả bài học..."
            >{{ old('description', $lesson->description ?? '') }}</textarea>

            <x-input-error
                :messages="$errors->get('description')"
                class="mt-2"
            />

        </div>

    </div>


    {{-- ====================== --}}
    {{-- THÔNG TIN BỔ SUNG --}}
    {{-- ====================== --}}

    <div class="relative rounded-2xl border border-ink/10 bg-white shadow-sm p-8 sm:p-10 overflow-hidden">

        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-500"></div>

        <div class="flex items-center gap-3 mb-8">

            <span class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-mono text-xs shrink-0">
                02
            </span>

            <h3 class="font-display text-lg font-semibold text-ink">
                Thông tin bổ sung
            </h3>

        </div>


        {{-- ORDER --}}

        <div class="mb-8">

            <x-input-label
                for="order"
                value="Thứ tự bài học"
            />

            <x-text-input
                id="order"
                type="number"
                name="order"
                min="0"
                value="{{ old('order', $lesson->order ?? 0) }}"
                placeholder="0"
            />

            <p class="mt-1.5 text-xs text-ink/40">
                Số càng nhỏ thì bài học càng được hiển thị trước.
            </p>

            <x-input-error
                :messages="$errors->get('order')"
                class="mt-2"
            />

        </div>


        {{-- STATUS --}}

        <div>

            <x-input-label
                value="Trạng thái"
            />

            <div class="flex flex-wrap gap-3">

                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="status"
                        value="draft"
                        class="sr-only peer"
                        {{ old('status', $lesson->status ?? 'draft') === 'draft' ? 'checked' : '' }}
                    >

                    <span class="chip chip-amber">
                        Draft
                    </span>

                </label>


                <label class="cursor-pointer">

                    <input
                        type="radio"
                        name="status"
                        value="published"
                        class="sr-only peer"
                        {{ old('status', $lesson->status ?? '') === 'published' ? 'checked' : '' }}
                    >

                    <span class="chip chip-amber">
                        Published
                    </span>

                </label>

            </div>

            <x-input-error
                :messages="$errors->get('status')"
                class="mt-2"
            />

        </div>

    </div>


    {{-- ====================== --}}
    {{-- META --}}
    {{-- ====================== --}}

    <div class="rounded-2xl border border-ink/10 bg-paper/50 p-6 sm:p-8">

        <div class="grid sm:grid-cols-2 gap-6">

            <div>

                <x-input-label value="Người tạo" />

                <input
                    type="text"
                    value="{{ Auth::user()->name }}"
                    readonly
                    class="block w-full rounded-lg border border-ink/10 bg-white text-ink/60 text-base px-4 py-2.5 cursor-not-allowed"
                >

            </div>


            <div>

                <x-input-label value="Ngày tạo" />

                <input
                    type="text"
                    value="{{ now()->format('d/m/Y') }}"
                    readonly
                    class="block w-full rounded-lg border border-ink/10 bg-white text-ink/60 text-base px-4 py-2.5 cursor-not-allowed"
                >

            </div>

        </div>

    </div>


    {{-- ====================== --}}
    {{-- BUTTON --}}
    {{-- ====================== --}}

    <div class="flex justify-end gap-4 pt-2">

        <a
            href="{{ route('lessons.index') }}"
            class="px-6 py-3 rounded-lg border border-ink/15 font-medium text-ink bg-white hover:bg-ink/5 transition"
        >
            Huỷ
        </a>

        <x-primary-button type="submit">

            {{ isset($lesson) ? 'Cập nhật bài học' : 'Lưu bài học' }}

        </x-primary-button>

    </div>

</form>


<style>

    .chip {

        display: inline-flex;
        align-items: center;

        padding: 0.55rem 1.1rem;

        border-radius: 9999px;

        border: 1.5px solid rgba(28, 35, 51, 0.15);

        font-size: 0.9rem;

        font-weight: 500;

        color: #1C2333;

        transition: all 0.15s ease;

    }

    .peer:checked + .chip-amber {

        background-color: #E8A33D;

        border-color: #E8A33D;

        color: white;

    }

    .peer:focus-visible + .chip {

        outline: 2px solid #1F6F5C;

        outline-offset: 2px;

    }

</style>


<script>

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    titleInput?.addEventListener('input', () => {

        slugInput.value = titleInput.value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

    });

</script>