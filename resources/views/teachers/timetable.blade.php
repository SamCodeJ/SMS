@extends('layouts.teacher')

@section('title', 'My Timetable')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 opacity-90"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="4"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] animate-float"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <div class="inline-flex items-center justify-center h-20 w-20 bg-white bg-opacity-20 rounded-2xl backdrop-blur-sm mb-6 animate-bounce-subtle">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4 animate-fade-in">My Teaching Schedule</h1>
                <p class="text-xl text-white text-opacity-90 animate-fade-in-delay">
                    View your weekly timetable and manage your classes efficiently
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-16">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            @php
                $totalPeriods = collect($timetable)->flatten()->count();
                $todaySchedule = collect($timetable)->get(now()->dayOfWeek, collect())->count();
                $uniqueClasses = collect($timetable)->flatten()->pluck('class.name')->unique()->count();
                $uniqueSubjects = collect($timetable)->flatten()->pluck('subject.name')->unique()->count();
            @endphp
            
            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Periods</p>
                        <p class="text-3xl font-bold text-indigo-600">{{ $totalPeriods }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Today's Classes</p>
                        <p class="text-3xl font-bold text-green-600">{{ $todaySchedule }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Classes</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $uniqueClasses }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Subjects</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $uniqueSubjects }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="glass-effect rounded-2xl p-6 mb-8 animate-fade-in">
            <nav class="flex items-center justify-between">
                <div class="flex space-x-4">
                    <a href="{{ route('teacher.dashboard') }}" 
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">
                        ← Back to Dashboard
                    </a>
                </div>
                <div class="flex space-x-3">
                    <button onclick="printTimetable()" 
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print Schedule
                    </button>
                    <button onclick="exportTimetable()" 
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export PDF
                    </button>
                </div>
            </nav>
        </div>

        <!-- Weekly Timetable -->
        @if($timetable->isNotEmpty())
            <div class="glass-effect rounded-2xl overflow-hidden shadow-2xl animate-fade-in">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white">Weekly Schedule</h2>
                </div>
                
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Time</th>
                                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                        <th class="text-center py-4 px-4 font-semibold text-gray-700">{{ $day }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $timeSlots = [];
                                    foreach($timetable as $daySchedule) {
                                        foreach($daySchedule as $entry) {
                                            $timeSlot = \Carbon\Carbon::parse($entry->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($entry->end_time)->format('H:i');
                                            if (!in_array($timeSlot, $timeSlots)) {
                                                $timeSlots[] = $timeSlot;
                                            }
                                        }
                                    }
                                    sort($timeSlots);
                                @endphp
                                
                                @foreach($timeSlots as $timeSlot)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                        <td class="py-4 px-6 font-medium text-gray-600 bg-gray-50 rounded-l-lg">
                                            {{ $timeSlot }}
                                        </td>
                                        @for($day = 1; $day <= 7; $day++)
                                            <td class="py-4 px-4 text-center">
                                                @php
                                                    $daySchedule = $timetable->get($day, collect());
                                                    $classAtTime = $daySchedule->first(function($entry) use ($timeSlot) {
                                                        $entryTime = \Carbon\Carbon::parse($entry->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($entry->end_time)->format('H:i');
                                                        return $entryTime === $timeSlot;
                                                    });
                                                @endphp
                                                
                                                @if($classAtTime)
                                                    <div class="group relative">
                                                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white p-3 rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 cursor-pointer transform hover:scale-105 shadow-lg">
                                                            <div class="font-semibold text-sm">{{ $classAtTime->subject->name ?? 'N/A' }}</div>
                                                            <div class="text-xs opacity-90">{{ $classAtTime->class->name ?? 'N/A' }}</div>
                                                            @if($classAtTime->room)
                                                                <div class="text-xs opacity-75">Room: {{ $classAtTime->room }}</div>
                                                            @endif
                                                        </div>
                                                        
                                                        <!-- Tooltip -->
                                                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-2 bg-black text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none z-10 whitespace-nowrap">
                                                            {{ $classAtTime->subject->name ?? 'N/A' }} - {{ $classAtTime->class->name ?? 'N/A' }}
                                                            @if($classAtTime->room)
                                                                <br>Room: {{ $classAtTime->room }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="h-16 flex items-center justify-center text-gray-400">
                                                        <span class="text-sm">Free</span>
                                                    </div>
                                                @endif
                                            </td>
                                        @endfor
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="glass-effect rounded-2xl p-12 text-center animate-fade-in">
                <div class="max-w-md mx-auto">
                    <div class="h-32 w-32 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-8">
                        <svg class="h-16 w-16 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">No Schedule Available</h3>
                    <p class="text-gray-600 mb-8">
                        Your timetable hasn't been set up yet. Contact your administrator to get your teaching schedule configured.
                    </p>
                    <div class="space-y-4">
                        <a href="{{ route('teacher.dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 font-medium shadow-lg">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                        <div>
                            <a href="{{ route('teacher.help') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">
                                Need help? Contact support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        @if($timetable->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('teacher.attendance.index') }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Mark Attendance
                        </a>
                        <a href="{{ route('teacher.grades.index') }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Manage Grades
                        </a>
                        <a href="{{ route('teacher.classes') }}" 
                           class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            View Classes
                        </a>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.1s">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Today's Schedule</h3>
                    @php
                        $todayClasses = collect($timetable)->get(now()->dayOfWeek, collect());
                    @endphp
                    
                    @if($todayClasses->count() > 0)
                        <div class="space-y-2 max-h-32 overflow-y-auto">
                            @foreach($todayClasses->sortBy('start_time') as $class)
                                <div class="flex items-center justify-between p-2 bg-indigo-50 rounded-lg">
                                    <div>
                                        <div class="font-medium text-sm">{{ $class->subject->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ $class->class->name ?? 'N/A' }}</div>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($class->start_time)->format('H:i') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No classes scheduled for today</p>
                    @endif
                </div>

                <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.2s">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Next Class</h3>
                    @php
                        $now = now();
                        $nextClass = null;
                        $todayClasses = collect($timetable)->get($now->dayOfWeek, collect());
                        
                        foreach($todayClasses as $class) {
                            $classTime = \Carbon\Carbon::parse($class->start_time);
                            if ($classTime->gt($now)) {
                                if (!$nextClass || $classTime->lt(\Carbon\Carbon::parse($nextClass->start_time))) {
                                    $nextClass = $class;
                                }
                            }
                        }
                    @endphp
                    
                    @if($nextClass)
                        <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                            <div class="font-semibold text-gray-900">{{ $nextClass->subject->name ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-600">{{ $nextClass->class->name ?? 'N/A' }}</div>
                            <div class="text-sm text-green-600 font-medium mt-2">
                                {{ \Carbon\Carbon::parse($nextClass->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($nextClass->end_time)->format('H:i') }}
                            </div>
                            @if($nextClass->room)
                                <div class="text-xs text-gray-500 mt-1">Room: {{ $nextClass->room }}</div>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No more classes today</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    @keyframes fade-in {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fade-in-delay {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slide-in {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .animate-float {
        animation: float 20s ease-in-out infinite;
    }

    .animate-fade-in {
        animation: fade-in 0.6s ease-out forwards;
    }

    .animate-fade-in-delay {
        animation: fade-in-delay 0.8s ease-out 0.2s forwards;
        opacity: 0;
    }

    .animate-slide-in {
        animation: slide-in 0.6s ease-out forwards;
    }

    .animate-bounce-subtle {
        animation: bounce-subtle 2s ease-in-out infinite;
    }

    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .glass-effect { 
            background: white !important; 
            backdrop-filter: none !important;
            box-shadow: none !important;
            border: 1px solid #e5e7eb !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
function printTimetable() {
    window.print();
}

function exportTimetable() {
    // Get current filters
    const classId = document.getElementById('classFilter')?.value || '';
    const subjectId = document.getElementById('subjectFilter')?.value || '';
    const dayFilter = document.getElementById('dayFilter')?.value || '';
    
    // Build URL with filters
    const url = new URL('{{ route("admin.timetables.export") }}', window.location.origin);
    if (classId) url.searchParams.set('class_id', classId);
    if (subjectId) url.searchParams.set('subject_id', subjectId);
    if (dayFilter) url.searchParams.set('day_of_week', dayFilter);
    url.searchParams.set('teacher_id', '{{ auth()->user()->teacher->id }}');
    url.searchParams.set('is_active', '1');
    
    window.open(url.toString(), '_blank');
}

// Add some interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to timetable entries
    const timetableEntries = document.querySelectorAll('.group');
    timetableEntries.forEach(entry => {
        entry.addEventListener('mouseenter', function() {
            this.querySelector('div').style.transform = 'scale(1.05)';
        });
        
        entry.addEventListener('mouseleave', function() {
            this.querySelector('div').style.transform = 'scale(1)';
        });
    });
});
</script>
@endpush
@endsection 