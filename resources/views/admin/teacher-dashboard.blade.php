@extends('layouts.admin')

@section('title', 'Teacher Management Dashboard')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Teacher Management Dashboard</h1>
                    <p class="mt-2 text-sm text-gray-600">Comprehensive overview of teacher performance, assignments, and analytics</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.teachers.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Manage All Teachers
                    </a>
                    <a href="{{ route('teachers.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Add New Teacher
                    </a>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Teachers</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['total_teachers'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Active Teachers</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['active_teachers'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 6V8a2 2 0 00-2-2H10a2 2 0 00-2 2v8a2 2 0 002 2h4a2 2 0 002-2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Full-Time</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['full_time_teachers'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Part-Time</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['part_time_teachers'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">New This Term</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['new_teachers_this_term'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Department Distribution -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Teachers by Department</h3>
                </div>
                <div class="p-6">
                    @if($teacherAnalytics['department_distribution']->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($teacherAnalytics['department_distribution'] as $dept)
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">{{ $dept->department ?: 'Unassigned' }}</span>
                                <div class="flex items-center">
                                    <div class="w-24 h-2 bg-gray-200 rounded-full mr-3">
                                        <div class="h-2 bg-indigo-500 rounded-full" style="width: {{ ($dept->count / $stats['total_teachers']) * 100 }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $dept->count }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No department data available</p>
                    @endif
                </div>
            </div>

            <!-- Employment Status Distribution -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Employment Status</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($teacherAnalytics['employment_status_distribution'] as $status)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $status->employment_status) }}</span>
                            <div class="flex items-center">
                                <div class="w-24 h-2 bg-gray-200 rounded-full mr-3">
                                    <div class="h-2 bg-purple-500 rounded-full" style="width: {{ ($status->count / $stats['total_teachers']) * 100 }}%"></div>
                                </div>
                                <span class="text-sm text-gray-600">{{ $status->count }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Actions and Recent Teachers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Management Actions -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Teacher Management Actions</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('admin.teachers.index') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors group">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900 group-hover:text-indigo-700">View All Teachers</p>
                                        <p class="text-sm text-gray-500">Manage teacher profiles and details</p>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.teachers.assignments') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors group">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition-colors">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900 group-hover:text-purple-700">Manage Assignments</p>
                                        <p class="text-sm text-gray-500">Assign classes and subjects</p>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.teachers.workload') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors group">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center group-hover:bg-orange-600 transition-colors">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900 group-hover:text-orange-700">Workload Analysis</p>
                                        <p class="text-sm text-gray-500">Analyze teacher workload</p>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.teachers.performance.report') }}" class="block p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors group">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center group-hover:bg-green-600 transition-colors">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-medium text-gray-900 group-hover:text-green-700">Performance Reports</p>
                                        <p class="text-sm text-gray-500">Generate performance analytics</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Teachers -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Teachers</h3>
                </div>
                <div class="p-6">
                    @if($recentTeachers->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($recentTeachers->take(5) as $teacher)
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-gray-700">{{ substr($teacher->user->name, 0, 2) }}</span>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $teacher->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $teacher->subject_specialty }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">{{ $teacher->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No recent teachers</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Performance Overview -->
        @if(isset($teacherPerformance['top_performing_teachers']) && $teacherPerformance['top_performing_teachers']->isNotEmpty())
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Top Performing Teachers</h3>
                <p class="mt-1 text-sm text-gray-600">Based on average student grades this term</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($teacherPerformance['top_performing_teachers'] as $performance)
                    @if($performance['teacher'])
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-lg border border-blue-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold">{{ substr($performance['teacher']->user->name, 0, 2) }}</span>
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-medium text-gray-900">{{ $performance['teacher']->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $performance['teacher']->subject_specialty }}</p>
                                <div class="mt-2 flex items-center space-x-4 text-sm">
                                    <span class="text-blue-600 font-medium">Avg: {{ number_format($performance['average_grade'], 1) }}%</span>
                                    <span class="text-gray-500">Students: {{ $performance['total_students'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Assignment Statistics -->
        <div class="mt-8 bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Assignment Statistics</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <dt class="text-sm font-medium text-gray-500">Total Assignments</dt>
                        <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $classAssignments['total_assignments'] }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="text-sm font-medium text-gray-500">Active Assignments</dt>
                        <dd class="mt-1 text-2xl font-semibold text-green-600">{{ $classAssignments['active_assignments'] }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="text-sm font-medium text-gray-500">Unassigned Subjects</dt>
                        <dd class="mt-1 text-2xl font-semibold text-red-600">{{ $classAssignments['unassigned_subjects'] }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="text-sm font-medium text-gray-500">Teachers Without Assignments</dt>
                        <dd class="mt-1 text-2xl font-semibold text-yellow-600">{{ $classAssignments['teachers_without_assignments'] }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 