<x-app-layout>

    <x-slot name="header">

        <h2 class="text-2xl font-bold">
            Tạo bài học
        </h2>

    </x-slot>

    <div class="py-8">

        <div class="max-w-5xl mx-auto px-4">

            @include('lessons._form')

        </div>

    </div>

</x-app-layout>