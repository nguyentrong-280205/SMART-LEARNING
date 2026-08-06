<x-app-layout>

    <x-slot name="header">

        <h2 class="text-2xl font-bold">
            Chỉnh sửa môn học
        </h2>

    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto">

            @include('subjects._form')

        </div>

    </div>

</x-app-layout>