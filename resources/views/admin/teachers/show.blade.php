@extends('layouts.admin')

@section('title', 'Teacher Profile - ' . $teacher->user->name)

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
    }
    .profile-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(50px, -50px);
    }
    .stats-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    .metric-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .performance-chart {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    .assignment-badge {
        background: #f0f9ff;
        color: #0369a1;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .status-indicator {
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 50%;
        display: inline-block;
        margin-right: 0.5rem;
    }
    .status-active { background-color: #10b981; }
    .status-inactive { background-color: #ef4444; }
    .status-on_leave { background-color: #f59e0b; }
    .tab-button {
        padding: 0.75rem 1.5rem;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
    }
    .tab-button.active {
        border-bottom-color: #3b82f6;
        color: #3b82f6;
        background-color: #eff6ff;
    }
    .tab-button:hover:not(.active) {
        background-color: #f8fafc;
    }
</style>
@endpush

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600">
                        Admin Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('admin.teachers.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                            Teachers
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">{{ $teacher->user->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Profile Header -->
        <div class="profile-header text-white p-8 mb-8">
            <div class="relative z-10">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center mb-6 lg:mb-0">
                        <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-3xl font-bold mr-6">
                            {{ substr($teacher->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-2">{{ $teacher->user->name }}</h1>
                            <p class="text-blue-100 text-lg mb-1">{{ $teacher->qualification }}</p>
                            <p class="text-blue-200 text-sm">Employee ID: {{ $teacher->employee_id }}</p>
                            <div class="flex items-center mt-2">
                                <span class="status-indicator status-{{ $teacher->status }}"></span>
                                <span class="text-sm">{{ ucfirst(str_replace('_', ' ', $teacher->status)) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('teachers.edit', $teacher) }}" 
                           class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-6 py-2.5 rounded-lg font-medium transition-all flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit Profile
                        </a>
                        <button onclick="sendMessage()" 
                                class="bg-green-500 bg-opacity-90 hover:bg-opacity-100 text-white px-6 py-2.5 rounded-lg font-medium transition-all flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Send Message
                        </button>
                        <button onclick="generateReport()" 
                                class="bg-blue-500 bg-opacity-90 hover:bg-opacity-100 text-white px-6 py-2.5 rounded-lg font-medium transition-all flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stats-card">
                <div class="metric-icon bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $teacherStats['total_classes'] }}</h3>
                <p class="text-gray-600 text-sm">Classes Teaching</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $teacherStats['total_students'] }}</h3>
                <p class="text-gray-600 text-sm">Total Students</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $teacherStats['total_subjects'] }}</h3>
                <p class="text-gray-600 text-sm">Subjects Teaching</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ number_format($teacherStats['average_grade_given'], 1) }}%</h3>
                <p class="text-gray-600 text-sm">Average Grade Given</p>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="bg-white rounded-lg shadow-sm mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button onclick="switchTab('overview')" class="tab-button active" id="overview-tab">
                        Overview
                    </button>
                    <button onclick="switchTab('assignments')" class="tab-button" id="assignments-tab">
                        Assignments
                    </button>
                    <button onclick="switchTab('performance')" class="tab-button" id="performance-tab">
                        Performance
                    </button>
                    <button onclick="switchTab('schedule')" class="tab-button" id="schedule-tab">
                        Schedule
                    </button>
                    <button onclick="switchTab('history')" class="tab-button" id="history-tab">
                        History
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div id="overview-content" class="tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Personal Information -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Full Name:</span>
                                        <span class="font-medium">{{ $teacher->user->name }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Email:</span>
                                        <span class="font-medium">{{ $teacher->user->email }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Phone:</span>
                                        <span class="font-medium">{{ $teacher->user->phone ?? 'Not provided' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Employee ID:</span>
                                        <span class="font-medium">{{ $teacher->employee_id }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Department:</span>
                                        <span class="font-medium">{{ $teacher->department ?? 'Not assigned' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Joining Date:</span>
                                        <span class="font-medium">
                                            {{ $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y') : 'Not recorded' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Years of Service:</span>
                                        <span class="font-medium">{{ $teacherStats['years_of_service'] }} years</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Employment Details -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Employment Details</h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Employment Status:</span>
                                        <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="font-medium flex items-center">
                                            <span class="status-indicator status-{{ $teacher->status }}"></span>
                                            {{ ucfirst(str_replace('_', ' ', $teacher->status)) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Qualification:</span>
                                        <span class="font-medium">{{ $teacher->qualification }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subject Specialty:</span>
                                        <span class="font-medium">{{ $teacher->subject_specialty }}</span>
                                    </div>
                                    @if($teacher->certifications)
                                    <div class="pt-2">
                                        <span class="text-gray-600 block mb-2">Certifications:</span>
                                        <p class="text-sm text-gray-700 bg-white p-3 rounded border">{{ $teacher->certifications }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Performance Metrics -->
                        <div class="space-y-6">
                            @if(isset($performanceData['grade_distribution']))
                            <div class="performance-chart">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Grade Distribution</h3>
                                <canvas id="gradeDistributionChart" width="400" height="200"></canvas>
                            </div>
                            @endif

                            <div class="bg-gray-50 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">This Term Statistics</h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Grades Given:</span>
                                        <span class="font-medium">{{ $teacherStats['grades_given_this_term'] }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Average Grade:</span>
                                        <span class="font-medium">{{ number_format($teacherStats['average_grade_given'], 1) }}%</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Classes:</span>
                                        <span class="font-medium">{{ $teacherStats['total_classes'] }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Students:</span>
                                        <span class="font-medium">{{ $teacherStats['total_students'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div id="assignments-content" class="tab-content hidden">
                    <div class="space-y-6">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Class & Subject Assignments</h3>
                            <a href="{{ route('admin.teachers.assignments') }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                Manage All Assignments
                            </a>
                        </div>

                        @if(count($classStats) > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($classStats as $classData)
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900">{{ $classData['class_name'] }}</h4>
                                    <span class="assignment-badge">{{ $classData['total_subjects'] }} subjects</span>
                                </div>
                                <div class="text-sm text-gray-600 mb-2">
                                    <span class="font-medium">{{ $classData['student_count'] }}</span> students
                                </div>
                                <div class="space-y-1">
                                    @foreach($classData['subjects_taught'] as $subject)
                                    <span class="inline-block bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">{{ $subject }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No assignments</h3>
                            <p class="mt-1 text-sm text-gray-500">This teacher has no class or subject assignments yet.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Performance Tab -->
                <div id="performance-content" class="tab-content hidden">
                    <div class="space-y-6">
                        @if(isset($performanceData['monthly_performance']))
                        <div class="performance-chart">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Monthly Performance Trends</h3>
                            <canvas id="monthlyPerformanceChart" width="400" height="200"></canvas>
                        </div>
                        @endif

                        @if(isset($performanceData['subject_performance']))
                        <div class="performance-chart">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Subject-wise Performance</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Average Score</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Grades</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($performanceData['subject_performance'] as $subject)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $subject['subject'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($subject['average_score'], 1) }}%</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $subject['total_grades'] }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Schedule Tab -->
                <div id="schedule-content" class="tab-content hidden">
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900">Current Schedule</h3>
                        
                        @if($teacher->timetables->count() > 0)
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($teacher->timetables as $schedule)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$schedule->day_of_week] }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $schedule->class->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $schedule->subject->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $schedule->room ?? 'Not assigned' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No schedule found</h3>
                            <p class="mt-1 text-sm text-gray-500">This teacher doesn't have any scheduled classes yet.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- History Tab -->
                <div id="history-content" class="tab-content hidden">
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Grades Entered</h3>
                        
                        @if($teacher->grades->count() > 0)
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assessment</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($teacher->grades as $grade)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $grade->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $grade->student->user->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $grade->subject->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <span class="font-medium">{{ $grade->score }}%</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $grade->assessmentType->name ?? 'General' }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No grades found</h3>
                            <p class="mt-1 text-sm text-gray-500">This teacher hasn't entered any grades yet.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function switchTab(tab) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Remove active class from all tab buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        // Show selected tab content
        document.getElementById(tab + '-content').classList.remove('hidden');
        
        // Add active class to selected tab button
        document.getElementById(tab + '-tab').classList.add('active');
    }

    function sendMessage() {
        // Implement message sending functionality
        alert('Message functionality would be implemented here');
    }

    function generateReport() {
        // Implement report generation
        window.open('{{ route("admin.teachers.performance.report", ["teacher_id" => $teacher->id]) }}', '_blank');
    }

    // Initialize charts when page loads
    document.addEventListener('DOMContentLoaded', function() {
        @if(isset($performanceData['grade_distribution']))
        // Grade Distribution Chart
        const gradeCtx = document.getElementById('gradeDistributionChart');
        if (gradeCtx) {
            new Chart(gradeCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($performanceData['grade_distribution'])) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($performanceData['grade_distribution'])) !!},
                        backgroundColor: [
                            '#10b981', // A - Green
                            '#3b82f6', // B - Blue
                            '#f59e0b', // C - Yellow
                            '#ef4444', // D - Red
                            '#6b7280'  // F - Gray
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }
        @endif

        @if(isset($performanceData['monthly_performance']))
        // Monthly Performance Chart
        const monthlyCtx = document.getElementById('monthlyPerformanceChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_keys($performanceData['monthly_performance'])) !!},
                    datasets: [{
                        label: 'Average Grade',
                        data: {!! json_encode(array_values($performanceData['monthly_performance'])) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        }
        @endif
    });
</script>
@endpush
@endsection 