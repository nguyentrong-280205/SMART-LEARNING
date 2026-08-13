<form
    action="{{ isset($subject) ? route('subjects.update', $subject) : route('subjects.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-8">

    @csrf

    @isset($subject)
        @method('PUT')
    @endisset

    <!-- ====================== -->
    <!-- THÔNG TIN MÔN HỌC -->
    <!-- ====================== -->

    <div class="relative rounded-2xl border border-ink/10 bg-white shadow-sm p-8 sm:p-10 overflow-hidden">

        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-teal-600"></div>

        <div class="flex items-center gap-3 mb-8">

            <span
                class="w-8 h-8 rounded-full bg-teal-600 text-white flex items-center justify-center font-mono text-xs shrink-0">

                01

            </span>

            <h3 class="font-display text-lg font-semibold text-ink">

                Thông tin môn học

            </h3>

        </div>

        <!-- TITLE -->

        <div class="mb-6">

            <x-input-label
                for="title"
                value="Tên môn học"
                :required="true" />

            <x-text-input

                id="title"

                type="text"

                name="title"

                placeholder="Ví dụ: Lập trình hướng đối tượng"

                value="{{ old('title', $subject->title ?? '') }}"

                required

            />

            <x-input-error
                :messages="$errors->get('title')"
                class="mt-2" />

        </div>

        <!-- SLUG -->

        <div class="mb-6">

            <x-input-label
                for="slug"
                value="Slug" />

            <input

                id="slug"

                type="text"

                readonly

                value="{{ old('slug', $subject->slug ?? '') }}"

                class="block w-full rounded-lg border border-ink/10 bg-paper text-ink/50 font-mono text-sm px-4 py-2.5 cursor-not-allowed"

            >

            <p class="mt-1.5 text-xs text-ink/40">

                Tự động tạo từ tên môn học.

            </p>

        </div>

        <!-- DESCRIPTION -->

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

                placeholder="Nhập mô tả môn học..."

            >{{ old('description', $subject->description ?? '') }}</textarea>

            <x-input-error

                :messages="$errors->get('description')"

                class="mt-2"

            />

        </div>

    </div>
    <!-- ====================== -->
    <!-- THÔNG TIN BỔ SUNG -->
    <!-- ====================== -->
    <div class="relative rounded-2xl border border-ink/10 bg-white shadow-sm p-8 sm:p-10 overflow-hidden">
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-500"></div>

        <div class="flex items-center gap-3 mb-8">
            <span class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center font-mono text-xs shrink-0">02</span>
            <h3 class="font-display text-lg font-semibold text-ink">
                Thông tin bổ sung
            </h3>
        </div>

        <div class="mb-8 grid sm:grid-cols-2 gap-6">
            <div>
                <x-input-label for="thumbnail" value="Ảnh đại diện" />
                <label for="thumbnail"
                        class="mt-1 flex flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-ink/20 hover:border-teal-400 hover:bg-teal-50/40 transition px-4 py-8 cursor-pointer text-center">
                    <span class="text-sm font-medium text-ink/70">Chọn ảnh đại diện môn học</span>
                    <span class="text-xs text-ink/40">PNG, JPG — tối đa 2MB</span>
                    <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="hidden">
                </label>
            </div>

            <div>
                <x-input-label value="Xem trước" />
                <div class="rounded-lg border border-ink/10 bg-paper/60 h-[152px] flex items-center justify-center overflow-hidden">
                    <img id="preview"
                         src="{{ isset($subject) && $subject->thumbnail ? asset('storage/'.$subject->thumbnail) : '' }}"
                         class="{{ isset($subject) && $subject->thumbnail ? '' : 'hidden' }} w-full h-full object-cover">
                    <span id="previewPlaceholder" class="{{ isset($subject) && $subject->thumbnail ? 'hidden' : '' }} text-xs text-ink/30 font-mono">Chưa có ảnh</span>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <x-input-label value="Cấp độ" />
            <div class="flex flex-wrap gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="level" value="beginner" {{ old('level', $subject->level ?? 'beginner') === 'beginner' ? 'checked' : '' }} class="sr-only peer">
                    <span class="chip chip-teal">Beginner</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="level" value="intermediate" {{ old('level', $subject->level ?? '') === 'intermediate' ? 'checked' : '' }} class="sr-only peer">
                    <span class="chip chip-teal">Intermediate</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="level" value="advanced" {{ old('level', $subject->level ?? '') === 'advanced' ? 'checked' : '' }} class="sr-only peer">
                    <span class="chip chip-teal">Advanced</span>
                </label>
            </div>
        </div>

        <div class="mb-2">
            <x-input-label value="Trạng thái" />
            <div class="flex flex-wrap gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="draft" {{ old('status', $subject->status ?? 'draft') === 'draft' ? 'checked' : '' }} class="sr-only peer">
                    <span class="chip chip-amber">Draft</span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="published" {{ old('status', $subject->status ?? '') === 'published' ? 'checked' : '' }} class="sr-only peer">
                    <span class="chip chip-amber">Published</span>
                </label>
            </div>
        </div>
    </div>

    <!-- ====================== -->
    <!-- META -->
    <!-- ====================== -->
    <div class="rounded-2xl border border-ink/10 bg-paper/50 p-6 sm:p-8">
        <div class="grid sm:grid-cols-2 gap-6">
            <div>
                <x-input-label value="Người tạo" />
                <input
                    type="text"
                    value="{{ Auth::user()->name }}"
                    readonly
                    class="block w-full rounded-lg border border-ink/10 bg-white text-ink/60 text-base px-4 py-2.5 cursor-not-allowed">
            </div>
            <div>
                <x-input-label value="Ngày tạo" />
                <input
                    type="text"
                    value="{{ now()->format('d/m/Y') }}"
                    readonly
                    class="block w-full rounded-lg border border-ink/10 bg-white text-ink/60 text-base px-4 py-2.5 cursor-not-allowed">
            </div>
        </div>
    </div>

    <!-- Button -->
    <div class="flex justify-end gap-4 pt-2">
        <a href="{{ route('subjects.index') }}"
            class="px-6 py-3 rounded-lg border border-ink/15 font-medium text-ink bg-white hover:bg-ink/5 transition">
            Huỷ
        </a>
        <x-primary-button type="submit">
            Lưu môn học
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
        .chip-teal ~ input,
        .peer:checked + .chip-teal {
            background-color: #1F6F5C;
            border-color: #1F6F5C;
            color: white;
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
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd').replace(/Đ/g, 'D')
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        });

        const thumbInput = document.getElementById('thumbnail');
        const preview = document.getElementById('preview');
        const placeholder = document.getElementById('previewPlaceholder');
        thumbInput?.addEventListener('change', () => {
            const file = thumbInput.files[0];
            if (!file) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        });
    </script>