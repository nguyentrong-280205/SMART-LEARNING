<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            🎓 Môn học của tôi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            
            @if($subjects->isEmpty())
                <div class="bg-white rounded-xl shadow p-8 text-center">
                    <p class="text-gray-500 mb-4">Bạn chưa tham gia khóa học nào hoặc chưa được phê duyệt.</p>
                    <a href="{{ route('subjects.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Khám phá các khóa học</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($subjects as $subject)
                        @php
                            $progressPercent = $subject->total_lessons > 0 ? round(($subject->completed_lessons / $subject->total_lessons) * 100) : 0;
                        @endphp
                        
                        <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden border border-gray-100 flex flex-col">
                            @if($subject->thumbnail)
                                <img src="{{ asset('storage/'.$subject->thumbnail) }}" alt="{{ $subject->title }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center">
                                    <span class="text-4xl">📚</span>
                                </div>
                            @endif
                            
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="text-xl font-bold text-gray-800 mb-2 line-clamp-1"><a href="{{ route('learning.subjects.show', $subject) }}" class="hover:text-indigo-600">{{ $subject->title }}</a></h3>
                                <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-1">{{ $subject->description ?? 'Không có mô tả' }}</p>
                                
                                <div class="mt-auto">
                                    <div class="flex justify-between items-center text-sm mb-1">
                                        <span class="text-gray-600 font-medium">Tiến độ</span>
                                        <span class="text-indigo-600 font-bold">{{ $progressPercent }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                                        <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $progressPercent }}%"></div>
                                    </div>
                                    
                                    <a href="{{ route('learning.subjects.show', $subject) }}" class="w-full block text-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                        Vào học
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>
