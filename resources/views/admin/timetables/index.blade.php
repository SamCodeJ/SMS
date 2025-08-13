@extends('layouts.admin')

@section('title', 'Timetable Management')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 opacity-90"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"4\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] animate-float"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <div class="inline-flex items-center justify-center h-20 w-20 bg-white bg-opacity-20 rounded-2xl backdrop-blur-sm mb-6 animate-bounce-subtle">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4 animate-fade-in">Timetable Management</h1>
                <p class="text-xl text-white text-opacity-90 animate-fade-in-delay">
                    Comprehensive scheduling system for all classes, teachers, and subjects
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-16">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            @php
                $totalTimetables = $timetables->count();
                $activeTeachers = collect($timetables)->pluck('teacher_id')->unique()->count();
                $totalClasses = collect($timetables)->pluck('class_id')->unique()->count();
                $conflictsCount = 0; // This would be calculated based on actual conflict detection
            @endphp
            
            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Schedules</p>
                        <p class="text-3xl font-bold text-indigo-600">{{ $totalTimetables }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Teachers</p>
                        <p class="text-3xl font-bold text-green-600">{{ $activeTeachers }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl p-6 hover:scale-105 transition-all duration-300 animate-slide-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Scheduled Classes</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalClasses }}</p>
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
                        <p class="text-sm font-medium text-gray-600">Conflicts</p>
                        <p class="text-3xl font-bold text-red-600">{{ $conflictsCount }}</p>
                    </div>
                    <div class="h-12 w-12 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation & Actions -->
        <div class="glass-effect rounded-2xl p-6 mb-8 animate-fade-in">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center space-x-4 mb-4 lg:mb-0">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">
                        ← Back to Dashboard
                    </a>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.timetables.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Create Schedule
                    </a>
                    <button onclick="checkConflicts()" 
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-orange-500 to-red-600 text-white rounded-lg hover:from-orange-600 hover:to-red-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        Check Conflicts
                    </button>
                    <button onclick="exportTimetables()" 
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="glass-effect rounded-2xl p-6 mb-8 animate-fade-in">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">View Type</label>
                    <select name="view" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="this.form.submit()">
                        <option value="grid" {{ $view === 'grid' ? 'selected' : '' }}>Grid View</option>
                        <option value="calendar" {{ $view === 'calendar' ? 'selected' : '' }}>Calendar View</option>
                        <option value="list" {{ $view === 'list' ? 'selected' : '' }}>List View</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filter By</label>
                    <select name="filter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="this.form.submit()">
                        <option value="class" {{ $filter === 'class' ? 'selected' : '' }}>Class</option>
                        <option value="teacher" {{ $filter === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="subject" {{ $filter === 'subject' ? 'selected' : '' }}>Subject</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Item</label>
                    <select name="filter_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" onchange="this.form.submit()">
                        <option value="">All</option>
                        @if($filter === 'class')
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $filterId == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }} {{ $class->section }}
                                </option>
                            @endforeach
                        @elseif($filter === 'teacher')
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ $filterId == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @endforeach
                        @elseif($filter === 'subject')
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ $filterId == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Academic Term</label>
                    <select name="term_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Current Term</option>
                        @foreach($academicTerms as $term)
                            <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                {{ $term->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>

        <!-- Timetable Display -->
        @if($view === 'grid')
            @include('admin.timetables.partials.grid-view')
        @elseif($view === 'calendar')
            @include('admin.timetables.partials.calendar-view')
        @else
            @include('admin.timetables.partials.list-view')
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

    .timetable-entry {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px;
        margin: 2px 0;
        border-radius: 8px;
        font-size: 0.85em;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        cursor: pointer;
    }

    .timetable-entry:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }

    .conflict-entry {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: 2px solid #fca5a5;
    }
</style>
@endpush

@push('scripts')
<script>
function checkConflicts() {
    // Add conflict checking functionality
    alert('Checking for scheduling conflicts...');
    // This would make an AJAX call to check for conflicts
}

function exportTimetables() {
    // Get current filters
    const teacherFilter = document.getElementById('teacherFilter')?.value || '';
    const classFilter = document.getElementById('classFilter')?.value || '';
    const subjectFilter = document.getElementById('subjectFilter')?.value || '';
    const dayFilter = document.getElementById('dayFilter')?.value || '';
    const statusFilter = document.getElementById('statusFilter')?.value || '';
    
    // Build URL with filters
    const url = new URL('{{ route("admin.timetables.export") }}', window.location.origin);
    if (teacherFilter) url.searchParams.set('teacher_id', teacherFilter);
    if (classFilter) url.searchParams.set('class_id', classFilter);
    if (subjectFilter) url.searchParams.set('subject_id', subjectFilter);
    if (dayFilter) url.searchParams.set('day_of_week', dayFilter);
    if (statusFilter) url.searchParams.set('is_active', statusFilter);
    
    window.open(url.toString(), '_blank');
}

// Add drag and drop functionality for grid view
document.addEventListener('DOMContentLoaded', function() {
    // Initialize drag and drop if needed
    console.log('Admin timetable management loaded');
});
</script>
@endpush
@endsection 