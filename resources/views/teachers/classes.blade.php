@extends('layouts.teacher')

@section('title', 'My Classes')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-pink-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">My Classes</h1>
                        <p class="text-gray-600">Manage your assigned classes and students</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total Classes</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $classes->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-chalkboard text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Filters and Actions -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8">
            <div class="p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                    <div class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
                        <div class="relative">
                            <input type="text" 
                                   placeholder="Search classes..." 
                                   class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                   id="classSearch">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                        <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                            <option value="">All Subjects</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors">
                            <option value="">All Academic Years</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>
                            Add Class
                        </button>
                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-download mr-2"></i>
                            Export
                        </button>
                        <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-chart-bar mr-2"></i>
                            Analytics
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Class Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Students</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_students'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-graduate text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-blue-500 mr-1"></i>
                            <span>Enrolled students</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Average Attendance</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['average_attendance'] ?? 'N/A' }}%</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-green-500 mr-1"></i>
                            <span>This month</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Average Grade</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['average_grade'] ?? 'N/A' }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-star text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-yellow-500 mr-1"></i>
                            <span>Class performance</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Active Classes</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['active_classes'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chalkboard text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-arrow-up text-purple-500 mr-1"></i>
                            <span>Currently teaching</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classes Grid -->
        @if($classes->isEmpty())
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-gray-400 text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No classes assigned yet</h3>
                    <p class="text-gray-500 mb-6 max-w-md mx-auto">You haven't been assigned to any classes yet. Contact your administrator to get started.</p>
                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('teacher.dashboard') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($classes as $class)
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200 hover:border-purple-300">
                        <div class="p-6">
                            <!-- Class Header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $class->name }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ $class->academic_year ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 text-sm">{{ $class->description ?? 'No description available' }}</p>
                                </div>
                                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-chalkboard text-white text-lg"></i>
                                </div>
                            </div>

                            <!-- Class Stats -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-blue-50 rounded-lg p-3">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-users text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Students</p>
                                            <p class="text-lg font-semibold text-gray-900">{{ $class->students->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-green-50 rounded-lg p-3">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-book text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Subjects</p>
                                            <p class="text-lg font-semibold text-gray-900">{{ $class->subjects->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subjects List -->
                            @if($class->subjects->isNotEmpty())
                                <div class="mb-6">
                                    <h4 class="text-sm font-medium text-gray-700 mb-3">Teaching Subjects:</h4>
                                    <div class="space-y-2">
                                        @foreach($class->subjects->take(3) as $subject)
                                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                                <div class="flex items-center">
                                                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mr-3">
                                                        <i class="fas fa-book text-white text-xs"></i>
                                                    </div>
                                                    <span class="text-sm font-medium text-gray-900">{{ $subject->name }}</span>
                                                </div>
                                                <span class="text-xs text-gray-500">{{ $subject->code }}</span>
                                            </div>
                                        @endforeach
                                        @if($class->subjects->count() > 3)
                                            <div class="text-center">
                                                <span class="text-xs text-gray-500">+{{ $class->subjects->count() - 3 }} more subjects</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('teacher.classes.students', $class) }}" 
                                   class="bg-blue-500 hover:bg-blue-600 text-white text-center py-3 px-4 rounded-lg transition-colors duration-200 text-sm font-medium flex items-center justify-center">
                                    <i class="fas fa-users mr-2"></i>
                                    View Students
                                </a>
                                <a href="{{ route('teacher.classes.attendance', $class) }}" 
                                   class="bg-green-500 hover:bg-green-600 text-white text-center py-3 px-4 rounded-lg transition-colors duration-200 text-sm font-medium flex items-center justify-center">
                                    <i class="fas fa-calendar-check mr-2"></i>
                                    Attendance
                                </a>
                            </div>

                            <!-- Additional Actions -->
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('teacher.classes.grades', $class) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium flex items-center">
                                        <i class="fas fa-star mr-1"></i>
                                        Grades
                                    </a>
                                    <a href="{{ route('teacher.classes.timetable', $class) }}" class="text-gray-600 hover:text-gray-800 text-sm font-medium flex items-center">
                                        <i class="fas fa-clock mr-1"></i>
                                        Timetable
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Pagination -->
        @if($classes->hasPages())
            <div class="mt-8">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                    <div class="px-6 py-4">
                        {{ $classes->links() }}
                    </div>
                </div>
            </div>
        @endif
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

    .class-card {
        transition: all 0.3s ease;
    }

    .class-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>

<script>
    // Add fade-in animation to class cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-fade-in-up');
        });

        // Search functionality
        const searchInput = document.getElementById('classSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const classCards = document.querySelectorAll('.bg-white');
                
                classCards.forEach(card => {
                    const className = card.querySelector('h3').textContent.toLowerCase();
                    const classYear = card.querySelector('.rounded-full').textContent.toLowerCase();
                    
                    if (className.includes(searchTerm) || classYear.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endsection 