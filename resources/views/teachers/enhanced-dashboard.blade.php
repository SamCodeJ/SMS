@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-emerald-50 to-blue-50">
    <!-- Welcome Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-r from-emerald-600 via-blue-600 to-purple-600 rounded-3xl mx-6 mt-6 mb-8">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="absolute inset-0">
            <svg class="absolute right-0 top-0 h-full w-64 text-white opacity-10" fill="currentColor" viewBox="0 0 100 100">
                <path d="M0,0 L50,50 L0,100 Z"/>
            </svg>
        </div>
        <div class="relative px-8 py-12">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-white bg-opacity-20 p-3 rounded-2xl mr-4 backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-4xl font-bold text-white mb-2">
                                Good {{ date('H') < 12 ? 'Morning' : (date('H') < 18 ? 'Afternoon' : 'Evening') }}, {{ Auth::user()->name }}! 🌟
                            </h1>
                            <p class="text-xl text-blue-100">
                                Ready to inspire minds today? Let's make learning magical!
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6 text-white/90">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                            {{ now()->format('l, F j, Y') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            Academic Term: {{ $currentTerm->name ?? 'Not Set' }}
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <div class="glass rounded-2xl p-6 text-center backdrop-blur-md">
                        <div class="text-3xl font-bold text-white mb-1">{{ $totalStudents }}</div>
                        <div class="text-sm text-blue-100">Your Students</div>
                        <div class="text-lg font-semibold text-emerald-200 mt-2">{{ count($myClasses) }} Classes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Teacher Stats Grid -->
    <div class="px-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students -->
            <div class="card-base card-hover group">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">My Students</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalStudents }}</p>
                            <p class="text-sm text-emerald-600 mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Across {{ count($myClasses) }} classes
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 p-3 rounded-2xl group-hover:scale-110 transition-transform duration-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subjects Teaching -->
            <div class="card-base card-hover group">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Subjects</p>
                            <p class="text-3xl font-bold text-gray-900">{{ count($mySubjects) }}</p>
                            <p class="text-sm text-blue-600 mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Teaching this term
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-3 rounded-2xl group-hover:scale-110 transition-transform duration-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grades Submitted -->
            <div class="card-base card-hover group">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Grades This Term</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $gradesCount }}</p>
                            <p class="text-sm text-purple-600 mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd"/>
                                </svg>
                                {{ $pendingGrades ?? 0 }} pending
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-400 to-purple-600 p-3 rounded-2xl group-hover:scale-110 transition-transform duration-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="card-base card-hover group">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-1">Messages</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $unreadMessages ?? 0 }}</p>
                            <p class="text-sm text-orange-600 mt-2 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                                Unread messages
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-orange-400 to-orange-600 p-3 rounded-2xl group-hover:scale-110 transition-transform duration-200">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="px-6 grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Today's Schedule -->
        <div class="lg:col-span-2">
            <div class="card-base">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="heading-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Today's Schedule
                        </h3>
                        <span class="text-sm text-gray-500">{{ now()->format('l, F j') }}</span>
                    </div>
                </div>
                <div class="p-6">
                    @if(isset($todaySchedule) && count($todaySchedule) > 0)
                        <div class="space-y-4">
                            @foreach($todaySchedule as $schedule)
                            <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold">
                                        {{ date('H:i', strtotime($schedule->start_time)) }}
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $schedule->subject->name ?? 'Subject' }}</h4>
                                    <p class="text-sm text-gray-600">{{ $schedule->class->name ?? 'Class' }} • Room {{ $schedule->room ?? 'TBA' }}</p>
                                    <div class="flex items-center mt-2">
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                            {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="#" class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-gray-500">No classes scheduled for today</p>
                            <p class="text-sm text-gray-400 mt-1">Enjoy your free day!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions & Classes -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="card-base">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="heading-4">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('grades.create') }}" class="flex flex-col items-center p-4 rounded-xl hover:bg-purple-50 transition-colors duration-200 group">
                            <div class="bg-purple-100 p-3 rounded-full group-hover:bg-purple-200 transition-colors duration-200">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-900 mt-2 text-center">Add Grades</span>
                        </a>

                        <a href="{{ route('teacher.communications.create') }}" class="flex flex-col items-center p-4 rounded-xl hover:bg-blue-50 transition-colors duration-200 group">
                            <div class="bg-blue-100 p-3 rounded-full group-hover:bg-blue-200 transition-colors duration-200">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-900 mt-2 text-center">Send Message</span>
                        </a>

                        <a href="{{ route('teachers.attendance.index') }}" class="flex flex-col items-center p-4 rounded-xl hover:bg-emerald-50 transition-colors duration-200 group">
                            <div class="bg-emerald-100 p-3 rounded-full group-hover:bg-emerald-200 transition-colors duration-200">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-900 mt-2 text-center">Take Attendance</span>
                        </a>

                        <a href="{{ route('analytics.dashboard') }}" class="flex flex-col items-center p-4 rounded-xl hover:bg-orange-50 transition-colors duration-200 group">
                            <div class="bg-orange-100 p-3 rounded-full group-hover:bg-orange-200 transition-colors duration-200">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-900 mt-2 text-center">View Analytics</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- My Classes -->
            <div class="card-base">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="heading-4">My Classes</h3>
                </div>
                <div class="p-6">
                    @if(count($myClasses) > 0)
                        <div class="space-y-3">
                            @foreach($myClasses->take(4) as $class)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-lg flex items-center justify-center text-white text-sm font-bold mr-3">
                                        {{ substr($class->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $class->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $class->students_count ?? 0 }} students</p>
                                    </div>
                                </div>
                                <a href="{{ route('teachers.classes', $class->id) }}" class="text-indigo-600 hover:text-indigo-800 transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                            @endforeach
                        </div>
                        @if(count($myClasses) > 4)
                            <div class="mt-4 text-center">
                                <a href="{{ route('teachers.my-classes') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                    View All Classes ({{ count($myClasses) }})
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <p class="text-gray-500 text-sm">No classes assigned yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate elements on load
        const animateElements = document.querySelectorAll('.card-base, .glass');
        animateElements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            setTimeout(() => {
                element.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }, index * 100);
        });

        // Add time-based greeting
        const now = new Date();
        const hour = now.getHours();
        let greeting = 'Good day';
        let icon = '☀️';

        if (hour < 12) {
            greeting = 'Good morning';
            icon = '🌅';
        } else if (hour < 18) {
            greeting = 'Good afternoon';
            icon = '☀️';
        } else {
            greeting = 'Good evening';
            icon = '🌅';
        }

        // Update the greeting if element exists
        const greetingElement = document.querySelector('h1');
        if (greetingElement && greetingElement.textContent.includes('Good')) {
            greetingElement.innerHTML = greetingElement.innerHTML.replace(/Good (Morning|Afternoon|Evening)/, greeting);
        }
    });
</script>
@endpush
@endsection