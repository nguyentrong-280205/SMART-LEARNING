<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ __('Bài kiểm tra: ') }} {{ $quiz->title }}
            </h2>
            <a href="{{ route('learning.lessons.show', $quiz->lesson) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                &larr; Quay lại Bài học
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('points_earned'))
                <div class="mb-4 bg-amber-100 border border-amber-400 text-amber-700 px-4 py-3 rounded relative font-bold">
                    🎉 Chúc mừng! Bạn nhận được {{ session('points_earned') }} điểm thưởng!
                </div>
            @endif

            @if(session('attempt'))
                <div class="mb-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-slate-900">
                        <h3 class="text-lg font-medium mb-4">Kết quả làm bài lần gần nhất</h3>
                        <p><strong>Điểm số:</strong> {{ session('attempt')->score }} / 100</p>
                        <p><strong>Số câu đúng:</strong> {{ session('attempt')->total_correct }} / {{ session('attempt')->total_questions }}</p>
                        <p class="text-sm text-slate-500 mt-2">Hoàn thành lúc: {{ session('attempt')->completed_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-slate-900">
                    <p class="mb-6 text-slate-600">{{ $quiz->description }}</p>

                    <form action="{{ route('learning.quizzes.submit', $quiz) }}" method="POST">
                        @csrf
                        
                        @foreach($quiz->questions as $index => $question)
                            <div class="mb-8 p-4 border rounded-lg {{ $loop->even ? 'bg-slate-50' : 'bg-white' }}">
                                <h4 class="font-medium text-lg mb-3">
                                    Câu {{ $index + 1 }}: {{ $question->content }}
                                </h4>
                                
                                <div class="space-y-2 ml-4">
                                    @foreach($question->options as $option)
                                        <label class="flex items-center space-x-3 cursor-pointer">
                                            @if($question->type === 'single_choice')
                                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="form-radio h-5 w-5 text-indigo-600">
                                            @else
                                                <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option->id }}" class="form-checkbox h-5 w-5 text-indigo-600">
                                            @endif
                                            <span class="text-slate-700">{{ $option->content }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Nộp bài') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
            
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-slate-900">
                    <h3 class="text-lg font-medium mb-4">Lịch sử làm bài</h3>
                    @php
                        $attempts = \App\Models\QuizAttempt::where('user_id', Auth::id())
                                        ->where('quiz_id', $quiz->id)
                                        ->orderByDesc('completed_at')
                                        ->get();
                    @endphp
                    @if($attempts->isEmpty())
                        <p class="text-sm text-slate-500">Bạn chưa làm bài kiểm tra này lần nào.</p>
                    @else
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Thời gian</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Điểm số</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Số câu đúng</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($attempts as $att)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $att->completed_at->format('d/m/Y H:i:s') }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $att->score }}</td>
                                        <td class="px-4 py-2 text-sm text-slate-700">{{ $att->total_correct }} / {{ $att->total_questions }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
