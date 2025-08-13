@extends('layouts.teacher')

@section('title', 'My Classes')

@push('styles')
<style>
    .class-card {
        transition: all 0.4s ease;
        transform: translateY(0) scale(1);
        background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
    }
    
    .class-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }
    
    .class-type-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 4px 14px 0 rgba(102, 126, 234, 0.4);
    }
    
    .student-avatar {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .animate-fade-in-scale {
        animation: fadeInScale 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px) scale(0.9);
    }
    
    @keyframes fadeInScale {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .header-pattern {
        background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'%3E%3Cpath d='m0 40 40-40h-40v40z'/%3E%3C/g%3E%3C/svg%3E");
    }
    
    .glass-effect {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header Section -->
    <div class="relative overflow-hidden header-pattern">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 opacity-95"></div>
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <div class="inline-flex items-center justify-center h-24 w-24 bg-white bg-opacity-20 rounded-3xl backdrop-blur-sm mb-8 shadow-2xl">
                    <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h1 class="text-6xl font-bold text-white mb-6 tracking-tight">My Classes</h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
                    Manage your classroom assignments, track student progress, and access teaching resources
                </p>
                
                <!-- Stats Overview -->
                <div class="flex items-center justify-center space-x-12 mt-12">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">{{ $assignedClasses->count() + $classTeacherClasses->count() }}</div>
                        <div class="text-sm text-blue-100 font-medium">Total Classes</div>
                    </div>
                    <div class="h-12 w-px bg-white bg-opacity-30"></div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">{{ $assignedClasses->count() }}</div>
                        <div class="text-sm text-blue-100 font-medium">Subject Classes</div>
                    </div>
                    <div class="h-12 w-px bg-white bg-opacity-30"></div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-white mb-2">{{ $classTeacherClasses->count() }}</div>
                        <div class="text-sm text-blue-100 font-medium">As Class Teacher</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 pb-16">
        @if($assignedClasses->isEmpty() && $classTeacherClasses->isEmpty())
            <!-- Empty State -->
            <div class="glass-effect rounded-3xl shadow-2xl p-12 text-center">
                <div class="max-w-lg mx-auto">
                    <div class="h-40 w-40 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl flex items-center justify-center mx-auto mb-8">
                        <svg class="h-20 w-20 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-4">No Classes Assigned</h3>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        You haven't been assigned to any classes yet. Contact your administrator to get your teaching assignments set up.
                    </p>
                    <div class="space-y-4">
                        <a href="{{ route('teacher.dashboard') }}" 
                           class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-300 font-semibold shadow-xl text-lg">
                            <svg class="h-6 w-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
        @else
            <!-- Subject Classes Section -->
            @if($assignedClasses->isNotEmpty())
                <div class="mb-16">
                    <div class="glass-effect rounded-2xl p-8 mb-8 shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-2">
                                    Subject Classes
                                </h2>
                                <p class="text-gray-600">Classes where you teach specific subjects</p>
                            </div>
                            <div class="hidden md:flex items-center space-x-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-indigo-600">{{ $assignedClasses->count() }}</div>
                                    <div class="text-sm text-gray-500">Classes</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">
                                        {{ $assignedClasses->sum(function($subjects) { return $subjects->sum(function($subject) { return $subject->class->students->count(); }); }) }}
                                    </div>
                                    <div class="text-sm text-gray-500">Students</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($assignedClasses as $classId => $subjects)
                            @php
                                $class = $subjects->first()->class;
                                $studentCount = $class->students->count();
                            @endphp
                            <div class="class-card rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-scale" style="animation-delay: {{ $loop->index * 0.1 }}s">
                                <!-- Class Header -->
                                <div class="relative p-6 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-600">
                                    <div class="absolute top-4 right-4">
                                        <span class="class-type-badge inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white">
                                            Subject Teacher
                                        </span>
                                    </div>
                                    
                                    <div class="pr-24">
                                        <h3 class="text-2xl font-bold text-white mb-2">{{ $class->name }}</h3>
                                        <p class="text-indigo-100 text-sm">
                                            {{ $subjects->count() }} {{ $subjects->count() === 1 ? 'subject' : 'subjects' }} assigned
                                        </p>
                                    </div>
                                    
                                    <!-- Student Avatars Preview -->
                                    <div class="flex items-center mt-4 space-x-2">
                                        @foreach($class->students->take(4) as $student)
                                            <div class="student-avatar h-8 w-8 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                {{ substr($student->user->name, 0, 1) }}
                                            </div>
                                        @endforeach
                                        @if($class->students->count() > 4)
                                            <div class="h-8 w-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                +{{ $class->students->count() - 4 }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Class Details -->
                                <div class="p-6">
                                    <!-- Stats -->
                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                            <div class="text-2xl font-bold text-blue-600 mb-1">{{ $studentCount }}</div>
                                            <div class="text-xs text-blue-500 font-medium">Students</div>
                                        </div>
                                        <div class="text-center p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                            <div class="text-2xl font-bold text-green-600 mb-1">{{ $subjects->count() }}</div>
                                            <div class="text-xs text-green-500 font-medium">Subjects</div>
                                        </div>
                                    </div>

                                    <!-- Subjects List -->
                                    <div class="mb-6">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                            </svg>
                                            Teaching Subjects
                                        </h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($subjects as $subject)
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700 border border-indigo-200">
                                                    {{ $subject->subject->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="space-y-3">
                                        <div class="grid grid-cols-2 gap-3">
                                            <a href="{{ route('teacher.students.index', ['class_id' => $class->id]) }}" 
                                               class="text-center px-4 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                </svg>
                                                Students
                                            </a>
                                            
                                            <a href="{{ route('teacher.grades.index', ['class_id' => $class->id]) }}" 
                                               class="text-center px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Grades
                                            </a>
                                        </div>
                                        
                                        <a href="{{ route('teacher.attendance.index', ['class_id' => $class->id]) }}" 
                                           class="w-full text-center px-4 py-2.5 border-2 border-gray-200 text-gray-700 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 text-sm font-medium">
                                            <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                            </svg>
                                            Take Attendance
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Class Teacher Classes Section -->
            @if($classTeacherClasses->isNotEmpty())
                <div class="mb-16">
                    <div class="glass-effect rounded-2xl p-8 mb-8 shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-2">
                                    Class Teacher Responsibilities
                                </h2>
                                <p class="text-gray-600">Classes where you serve as the primary class teacher</p>
                            </div>
                            <div class="hidden md:flex items-center space-x-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ $classTeacherClasses->count() }}</div>
                                    <div class="text-sm text-gray-500">Classes</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-pink-600">
                                        {{ $classTeacherClasses->sum(function($class) { return $class->students->count(); }) }}
                                    </div>
                                    <div class="text-sm text-gray-500">Students</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                        @foreach($classTeacherClasses as $class)
                            <div class="class-card rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in-scale" style="animation-delay: {{ ($assignedClasses->count() + $loop->index) * 0.1 }}s">
                                <!-- Class Header -->
                                <div class="relative p-6 bg-gradient-to-br from-purple-500 via-pink-600 to-red-500">
                                    <div class="absolute top-4 right-4">
                                        <span class="class-type-badge inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold text-white" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                                            Class Teacher
                                        </span>
                                    </div>
                                    
                                    <div class="pr-24">
                                        <h3 class="text-2xl font-bold text-white mb-2">{{ $class->name }}</h3>
                                        <p class="text-pink-100 text-sm">
                                            Primary responsibility for this class
                                        </p>
                                    </div>
                                    
                                    <!-- Student Avatars Preview -->
                                    <div class="flex items-center mt-4 space-x-2">
                                        @foreach($class->students->take(4) as $student)
                                            <div class="student-avatar h-8 w-8 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                                                {{ substr($student->user->name, 0, 1) }}
                                            </div>
                                        @endforeach
                                        @if($class->students->count() > 4)
                                            <div class="h-8 w-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                                +{{ $class->students->count() - 4 }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Class Details -->
                                <div class="p-6">
                                    <!-- Stats -->
                                    <div class="grid grid-cols-2 gap-4 mb-6">
                                        <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                                            <div class="text-2xl font-bold text-purple-600 mb-1">{{ $class->students->count() }}</div>
                                            <div class="text-xs text-purple-500 font-medium">Students</div>
                                        </div>
                                        <div class="text-center p-4 bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl border border-pink-100">
                                            <div class="text-2xl font-bold text-pink-600 mb-1">{{ $class->subjects->count() }}</div>
                                            <div class="text-xs text-pink-500 font-medium">Subjects</div>
                                        </div>
                                    </div>

                                    <!-- Class Teacher Responsibilities -->
                                    <div class="mb-6">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                            <svg class="h-4 w-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Responsibilities
                                        </h4>
                                        <div class="grid grid-cols-2 gap-2 text-xs">
                                            <span class="flex items-center px-2 py-1 bg-purple-50 text-purple-700 rounded">
                                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Overall Progress
                                            </span>
                                            <span class="flex items-center px-2 py-1 bg-purple-50 text-purple-700 rounded">
                                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Discipline
                                            </span>
                                            <span class="flex items-center px-2 py-1 bg-purple-50 text-purple-700 rounded">
                                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Parent Contact
                                            </span>
                                            <span class="flex items-center px-2 py-1 bg-purple-50 text-purple-700 rounded">
                                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Report Cards
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="space-y-3">
                                        <div class="grid grid-cols-2 gap-3">
                                            <a href="{{ route('teacher.students.index', ['class_id' => $class->id]) }}" 
                                               class="text-center px-4 py-2.5 bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-lg hover:from-purple-600 hover:to-pink-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                </svg>
                                                Students
                                            </a>
                                            
                                            <a href="{{ route('teacher.report-cards.index', ['class_id' => $class->id]) }}" 
                                               class="text-center px-4 py-2.5 bg-gradient-to-r from-pink-500 to-rose-600 text-white rounded-lg hover:from-pink-600 hover:to-rose-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                Reports
                                            </a>
                                        </div>
                                        
                                        <a href="{{ route('teacher.grades.index', ['class_id' => $class->id]) }}" 
                                           class="w-full text-center px-4 py-2.5 border-2 border-gray-200 text-gray-700 rounded-lg hover:border-purple-300 hover:bg-purple-50 hover:text-purple-600 transition-all duration-200 text-sm font-medium">
                                            <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            All Grades
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quick Actions Section -->
            <div class="glass-effect rounded-2xl p-8 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Quick Actions</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('teacher.grades.index') }}" 
                       class="group flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 transition-all duration-300">
                        <div class="h-12 w-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900 group-hover:text-indigo-600 transition-colors text-center">All Grades</span>
                    </a>
                    
                    <a href="{{ route('teacher-comments.index') }}" 
                       class="group flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-green-300 hover:bg-green-50 transition-all duration-300">
                        <div class="h-12 w-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900 group-hover:text-green-600 transition-colors text-center">Comments</span>
                    </a>
                    
                    <a href="{{ route('teacher.report-cards.index') }}" 
                       class="group flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-blue-300 hover:bg-blue-50 transition-all duration-300">
                        <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors text-center">Report Cards</span>
                    </a>
                    
                    <a href="{{ route('timetables.index') }}" 
                       class="group flex flex-col items-center p-6 border-2 border-gray-200 rounded-xl hover:border-purple-300 hover:bg-purple-50 transition-all duration-300">
                        <div class="h-12 w-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900 group-hover:text-purple-600 transition-colors text-center">Timetables</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Floating Action Button -->
        <div class="fixed bottom-6 right-6 z-50">
            <div class="flex flex-col space-y-3">
                <a href="{{ route('teacher.grades.create') }}" 
                   class="h-16 w-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:from-green-600 hover:to-emerald-700 transition-all duration-300 group"
                   title="Enter Grades">
                    <svg class="h-8 w-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = '0s';
                entry.target.classList.add('animate-fade-in-scale');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.class-card').forEach(card => {
        observer.observe(card);
    });

    // Enhanced hover effects
    document.querySelectorAll('.class-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.03)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Quick action buttons hover effect
    document.querySelectorAll('.group').forEach(button => {
        button.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.rounded-xl');
            if (icon) {
                icon.style.transform = 'scale(1.15) rotate(5deg)';
            }
        });
        
        button.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.rounded-xl');
            if (icon) {
                icon.style.transform = 'scale(1) rotate(0deg)';
            }
        });
    });

    // Auto-hide floating action button on scroll
    let lastScrollTop = 0;
    const fab = document.querySelector('.fixed.bottom-6');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scrolling down
            fab.style.transform = 'translateX(100px)';
            fab.style.opacity = '0.7';
        } else {
            // Scrolling up
            fab.style.transform = 'translateX(0)';
            fab.style.opacity = '1';
        }
        
        lastScrollTop = scrollTop;
    });

    // Parallax effect for header
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const header = document.querySelector('.header-pattern');
        if (header) {
            header.style.transform = `translateY(${scrolled * 0.5}px)`;
        }
    });

    // Add loading state for action buttons
    document.querySelectorAll('a[href*="grades"], a[href*="students"], a[href*="attendance"]').forEach(link => {
        link.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = `
                <svg class="animate-spin h-4 w-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Loading...
            `;
            this.style.pointerEvents = 'none';
            
            // Restore after 2 seconds if navigation fails
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.pointerEvents = 'auto';
            }, 2000);
        });
    });
});
</script>
@endsection 