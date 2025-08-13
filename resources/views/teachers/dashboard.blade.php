@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="space-y-6 h-full">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-sm text-gray-600 mt-1">Welcome back! Here's what's happening with your school today.</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Today</p>
                    <p class="text-lg font-semibold text-gray-900">{{ now()->format('l, F j, Y') }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-day text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages & Communications -->
    @isset($messageData)
        <x-dashboard-messages :messageData="$messageData" :userRole="$messageData['user_role'] ?? 'teacher'" />
    @endisset

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Subjects -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Subjects</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_subjects'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                            <span>Active assignments</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Classes -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Classes</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_classes'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                            <span>Active classes</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Students -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Students</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_students'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                            <span>Enrolled students</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Average Grade -->
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Avg. Grade</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['average_grade'] ?? 'N/A' }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-star text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-chart-line text-blue-500 mr-1"></i>
                            <span>Class performance</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-3"></i>
                    Quick Actions
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('teacher.subjects') }}" class="group">
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl p-6 text-white hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 transform hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <i class="fas fa-book text-2xl mb-3"></i>
                                    <h3 class="text-lg font-semibold">My Subjects</h3>
                                    <p class="text-blue-100 text-sm">View assigned subjects</p>
                                </div>
                                <i class="fas fa-arrow-right text-xl group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('teacher.grades.index') }}" class="group">
                        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl p-6 text-white hover:from-green-600 hover:to-emerald-700 transition-all duration-300 transform hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <i class="fas fa-star text-2xl mb-3"></i>
                                    <h3 class="text-lg font-semibold">Manage Grades</h3>
                                    <p class="text-green-100 text-sm">Update student grades</p>
                                </div>
                                <i class="fas fa-arrow-right text-xl group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('teacher.classes') }}" class="group">
                        <div class="bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl p-6 text-white hover:from-purple-600 hover:to-pink-700 transition-all duration-300 transform hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <i class="fas fa-users text-2xl mb-3"></i>
                                    <h3 class="text-lg font-semibold">My Classes</h3>
                                    <p class="text-purple-100 text-sm">View class details</p>
                                </div>
                                <i class="fas fa-arrow-right text-xl group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('teacher.timetable') }}" class="group">
                        <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-xl p-6 text-white hover:from-orange-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <i class="fas fa-calendar-alt text-2xl mb-3"></i>
                                    <h3 class="text-lg font-semibold">Timetable</h3>
                                    <p class="text-orange-100 text-sm">View schedule</p>
                                </div>
                                <i class="fas fa-arrow-right text-xl group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    <!-- My Assigned Subjects -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-book-open text-indigo-500 mr-3"></i>
                        My Assigned Subjects
                    </h2>
                    <a href="{{ route('teacher.subjects') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-eye mr-2"></i>
                        View All
                    </a>
                </div>
            </div>
            <div class="p-6">
                @php
                    $teacher = Auth::user()->teacher;
                    $subjects = $teacher->subjects()->with(['classSubjects.class'])->wherePivot('status', 'active')->get();
                @endphp

                @if($subjects->isEmpty())
                    <div class="text-center py-12">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No subjects assigned yet</h3>
                        <p class="text-gray-500">You'll see your assigned subjects here once they're assigned to you.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($subjects as $subject)
                            <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl border border-gray-200 hover:border-indigo-300 transition-all duration-300 hover:shadow-lg">
                                <div class="p-6">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $subject->name }}</h3>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                {{ $subject->code }}
                                            </span>
                                        </div>
                                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-book text-white"></i>
                                        </div>
                                    </div>

                                    @if($subject->classSubjects->isNotEmpty())
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-700 mb-2">Classes:</p>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($subject->classSubjects->take(3) as $classSubject)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $classSubject->class->name ?? 'N/A' }}
                                                    </span>
                                                @endforeach
                                                @if($subject->classSubjects->count() > 3)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-gray-100 text-gray-800">
                                                        +{{ $subject->classSubjects->count() - 3 }} more
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex gap-2">
                                        <a href="{{ route('teacher.subjects.students', $subject) }}" 
                                           class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 px-3 rounded-lg transition-colors duration-200 text-sm font-medium">
                                            <i class="fas fa-users mr-1"></i>
                                            Students
                                        </a>
                                        <a href="{{ route('teacher.grades.index', ['subject_id' => $subject->id]) }}" 
                                           class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center py-2 px-3 rounded-lg transition-colors duration-200 text-sm font-medium">
                                            <i class="fas fa-star mr-1"></i>
                                            Grades
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    <!-- Recent Activities -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-clock text-yellow-500 mr-3"></i>
                    Recent Activities
                </h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-star text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Grades updated for Mathematics</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-4 bg-green-50 rounded-lg">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Attendance marked for Class 10A</p>
                            <p class="text-xs text-gray-500">4 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-4 bg-purple-50 rounded-lg">
                        <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-comment text-white"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">Message sent to parent</p>
                            <p class="text-xs text-gray-500">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom CSS for enhanced animations -->
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<script>
    // Add fade-in animation to cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-fade-in-up');
        });
    });
</script>
@endsection 