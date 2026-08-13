<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('learning.my-courses') }}" class="text-gray-500 hover:text-indigo-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $subject->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            
            <div class="bg-white rounded-xl shadow p-6 mb-8 border border-gray-100 flex flex-col md:flex-row gap-6 items-center">
                @if($subject->thumbnail)
                    <img src="{{ asset('storage/'.$subject->thumbnail) }}" alt="{{ $subject->title }}" class="w-32 h-32 rounded-lg object-cover">
                @else
                    <div class="w-32 h-32 rounded-lg bg-indigo-100 flex items-center justify-center text-4xl">📚</div>
                @endif
                
                <div class="flex-1 w-full">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Tiến độ học tập</h3>
                    <div class="flex justify-between items-center text-sm mb-2">
                        <span class="text-gray-600">Đã hoàn thành {{ $completedLessons }}/{{ $totalLessons }} bài học</span>
                        <span class="text-indigo-600 font-bold text-lg">{{ $progressPercent }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-emerald-500 h-3 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-800">Danh sách bài học</h3>
                </div>
                
                <div class="divide-y divide-gray-100">
                    @forelse($subject->lessons as $lesson)
                        @php
                            $isCompleted = $lesson->progresses->first()?->is_completed ?? false;
                        @endphp
                        
                        <a href="{{ route('learning.lessons.show', $lesson) }}" class="flex items-center p-5 hover:bg-indigo-50 transition group">
                            <div class="mr-4">
                                @if($isCompleted)
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center group-hover:bg-indigo-100 group-hover:text-indigo-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold {{ $isCompleted ? 'text-gray-500' : 'text-gray-800' }} group-hover:text-indigo-600 transition">
                                    Bài {{ $lesson->order }}: {{ $lesson->title }}
                                </h4>
                                @if($lesson->description)
                                    <p class="text-sm text-gray-500 line-clamp-1 mt-1">{{ $lesson->description }}</p>
                                @endif
                            </div>
                            
                            <div class="ml-4 text-gray-400 group-hover:text-indigo-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </a>
                    @empty
                        <div class="p-10 text-center text-gray-500">
                            Môn học này chưa có bài học nào.
                        </div>
                    @endforelse
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
