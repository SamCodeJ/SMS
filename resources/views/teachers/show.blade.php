@extends('layouts.teacher')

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
    .info-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .status-active { background-color: #dcfce7; color: #166534; }
    .status-inactive { background-color: #fef2f2; color: #dc2626; }
    .status-on_leave { background-color: #fef3c7; color: #d97706; }
    .status-terminated { background-color: #f3f4f6; color: #6b7280; }
    
    .employment-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .employment-full_time { background-color: #dbeafe; color: #1e40af; }
    .employment-part_time { background-color: #fef3c7; color: #d97706; }
    .employment-contract { background-color: #e0e7ff; color: #5b21b6; }
    .employment-substitute { background-color: #f3e8ff; color: #7c3aed; }
    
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
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('teachers.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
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

        <!-- Teacher Profile Header -->
        <div class="profile-header p-8 mb-8 relative">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-24 h-24 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-white text-3xl font-bold mr-6">
                        {{ substr($teacher->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $teacher->user->name }}</h1>
                        <p class="text-blue-100 text-lg mb-1">{{ $teacher->qualification }}</p>
                        <p class="text-blue-200 text-sm">Employee ID: {{ $teacher->employee_id }}</p>
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="status-badge status-{{ $teacher->status }} !text-white !bg-white !bg-opacity-20">
                                {{ ucfirst(str_replace('_', ' ', $teacher->status)) }}
                            </span>
                            <span class="employment-badge employment-{{ $teacher->employment_status }} !text-white !bg-white !bg-opacity-20">
                                {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                            </span>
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
                    <a href="{{ route('teachers.index') }}" 
                       class="bg-white text-blue-600 px-6 py-2.5 rounded-lg font-medium hover:bg-blue-50 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Teachers
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stats-card">
                <div class="metric-icon bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $teacher->classSubjects()->distinct('class_id')->count() }}</h3>
                <p class="text-gray-600 text-sm">Classes Teaching</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">
                    {{ $teacher->classSubjects()->join('students', 'class_subject.class_id', '=', 'students.class_id')->distinct('students.id')->count() }}
                </h3>
                <p class="text-gray-600 text-sm">Total Students</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $teacher->classSubjects()->distinct('subject_id')->count() }}</h3>
                <p class="text-gray-600 text-sm">Subjects Teaching</p>
            </div>

            <div class="stats-card">
                <div class="metric-icon bg-orange-100 text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">
                    @if($teacher->joining_date)
                        {{ \Carbon\Carbon::parse($teacher->joining_date)->diffInYears(now()) }}
                    @else
                        N/A
                    @endif
                </h3>
                <p class="text-gray-600 text-sm">Years of Service</p>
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
                    <button onclick="switchTab('contact')" class="tab-button" id="contact-tab">
                        Contact Info
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- Overview Tab -->
                <div id="overview-content" class="tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Personal Information -->
                        <div class="info-card">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Personal Information
                            </h3>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Full Name:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->user->name }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Email:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->user->email }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Phone:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->user->phone_number ?? 'Not provided' }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Employee ID:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->employee_id }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Qualification:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->qualification }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Subject Specialty:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->subject_specialty }}</span>
                                </div>
                                
                                @if($teacher->department)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Department:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->department }}</span>
                                </div>
                                @endif
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Joining Date:</span>
                                    <span class="font-medium text-gray-900">
                                        @if($teacher->joining_date)
                                            {{ \Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y') }}
                                        @else
                                            Not recorded
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Employment Details -->
                        <div class="info-card">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 00-2 2H8a2 2 0 00-2-2V6m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2h8a2 2 0 012 2z"></path>
                                </svg>
                                Employment Details
                            </h3>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Employment Status:</span>
                                    <span class="employment-badge employment-{{ $teacher->employment_status }}">
                                        {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Current Status:</span>
                                    <span class="status-badge status-{{ $teacher->status }}">
                                        {{ ucfirst(str_replace('_', ' ', $teacher->status)) }}
                                    </span>
                                </div>
                                
                                @if($teacher->salary)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Monthly Salary:</span>
                                    <span class="font-medium text-gray-900">${{ number_format($teacher->salary, 2) }}</span>
                                </div>
                                @endif
                                
                                @if($teacher->school)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">School:</span>
                                    <span class="font-medium text-gray-900">{{ $teacher->school->name }}</span>
                                </div>
                                @endif
                            </div>
                            
                            @if($teacher->certifications)
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="font-medium text-gray-900 mb-2">Certifications</h4>
                                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $teacher->certifications }}</p>
                            </div>
                            @endif
                            
                            @if($teacher->specializations)
                            <div class="mt-4">
                                <h4 class="font-medium text-gray-900 mb-2">Specializations</h4>
                                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">{{ $teacher->specializations }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Assignments Tab -->
                <div id="assignments-content" class="tab-content hidden">
                    <div class="space-y-6">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Class & Subject Assignments</h3>
                        </div>

                        @if($teacher->classSubjects->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($teacher->classSubjects->groupBy('class_id') as $classId => $classAssignments)
                            <div class="info-card border-l-4 border-blue-500">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900">{{ $classAssignments->first()->class->name ?? 'Unknown Class' }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $classAssignments->count() }} {{ $classAssignments->count() == 1 ? 'subject' : 'subjects' }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 mb-3">
                                    <span class="font-medium">Students:</span> {{ $classAssignments->first()->class->students()->count() ?? 0 }}
                                </div>
                                <div class="space-y-1">
                                    @foreach($classAssignments as $assignment)
                                    <span class="inline-block bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                                        {{ $assignment->subject->name ?? 'Unknown Subject' }}
                                    </span>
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

                <!-- Contact Info Tab -->
                <div id="contact-content" class="tab-content hidden">
                    <div class="max-w-2xl">
                        <div class="info-card">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Contact Information
                            </h3>
                            
                            <div class="space-y-6">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Email Address</p>
                                        <p class="text-sm text-gray-600">{{ $teacher->user->email }}</p>
                                    </div>
                                </div>
                                
                                @if($teacher->user->phone_number)
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Phone Number</p>
                                        <p class="text-sm text-gray-600">{{ $teacher->user->phone_number }}</p>
                                    </div>
                                </div>
                                @endif
                                
                                @if($teacher->user->address)
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Address</p>
                                        <p class="text-sm text-gray-600">{{ $teacher->user->address }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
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
</script>
@endpush

@endsection 