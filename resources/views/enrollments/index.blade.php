<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">
            Quản lý đăng ký học (Enrollments)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filters -->
            <div class="bg-white dark:bg-slate-800 rounded-xl p-4 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col sm:flex-row gap-4 items-center">
                <form method="GET" action="{{ route('enrollments.index') }}" class="flex flex-col sm:flex-row gap-4 w-full">
                    <select name="status" class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ duyệt (Pending)</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt (Approved)</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Từ chối (Rejected)</option>
                    </select>

                    <select name="subject_id" class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm w-full sm:w-64">
                        <option value="">Tất cả môn học</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->title }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg transition shadow-sm">
                        Lọc
                    </button>
                    
                    @if(request()->hasAny(['status', 'subject_id']))
                        <a href="{{ route('enrollments.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600 font-medium text-sm rounded-lg transition">
                            Xóa bộ lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- Enrollments Table -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
                        <thead class="bg-slate-50 dark:bg-slate-900/80 text-slate-700 dark:text-slate-300 uppercase text-xs font-semibold border-b border-slate-200 dark:border-slate-700">
                            <tr>
                                <th class="px-6 py-4">Học sinh</th>
                                <th class="px-6 py-4">Môn học</th>
                                <th class="px-6 py-4">Ngày đăng ký</th>
                                <th class="px-6 py-4">Trạng thái</th>
                                <th class="px-6 py-4 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700/80">
                            @forelse($enrollments as $enrollment)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-200">
                                        {{ $enrollment->user->name }}
                                        <div class="text-xs text-slate-500 font-normal">{{ $enrollment->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-800 dark:text-slate-300">
                                        {{ $enrollment->subject->title }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($enrollment->status === 'pending')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                                Chờ duyệt
                                            </span>
                                        @elseif($enrollment->status === 'approved')
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                                Đã duyệt
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-md bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300 border border-rose-200 dark:border-rose-800">
                                                Từ chối
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        @if($enrollment->status === 'pending')
                                            <form action="{{ route('enrollments.approve', $enrollment) }}" method="POST" class="inline-block" onsubmit="return confirm('Xác nhận duyệt học sinh này?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium">
                                                    Duyệt
                                                </button>
                                            </form>
                                            
                                            <span class="text-slate-300 dark:text-slate-600">|</span>
                                            
                                            <form action="{{ route('enrollments.reject', $enrollment) }}" method="POST" class="inline-block" onsubmit="return confirm('Xác nhận từ chối học sinh này?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 font-medium">
                                                    Từ chối
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-400 italic text-xs">Đã xử lý</span>
                                            @if($enrollment->status === 'rejected')
                                                <form action="{{ route('enrollments.approve', $enrollment) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Xác nhận duyệt lại học sinh này?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs text-emerald-600 hover:underline">
                                                        (Duyệt lại)
                                                    </button>
                                                </form>
                                            @elseif($enrollment->status === 'approved')
                                                <form action="{{ route('enrollments.reject', $enrollment) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Xác nhận từ chối lại học sinh này?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-xs text-rose-600 hover:underline">
                                                        (Từ chối lại)
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                        Không có đăng ký nào.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($enrollments->hasPages())
                    <div class="p-4 border-t border-slate-200 dark:border-slate-700">
                        {{ $enrollments->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
