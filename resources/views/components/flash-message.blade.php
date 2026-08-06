@if(session('success'))
    <div
        class="mb-6 rounded-lg border border-green-300 bg-green-100 px-4 py-3 text-green-700 shadow-sm">

        {{ session('success') }}

    </div>
@endif

@if(session('error'))
    <div
        class="mb-6 rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-red-700 shadow-sm">

        {{ session('error') }}

    </div>
@endif

@if($errors->any())
    <div
        class="mb-6 rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-red-700 shadow-sm">

        <p class="font-semibold mb-2">
            Có lỗi xảy ra:
        </p>

        <ul class="list-disc ml-5 space-y-1">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>
@endif