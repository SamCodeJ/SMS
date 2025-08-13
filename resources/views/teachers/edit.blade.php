@extends('layouts.admin')

@section('title', 'Edit Teacher - ' . $teacher->user->name)

@push('styles')
<style>
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
    }
    .form-header::before {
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
    .form-card {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
    }
    .stats-card {
        background: linear-gradient(135deg, #e0f2fe 0%, #b3e5fc 100%);
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #81d4fa;
    }
    .warning-card {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #ffd93d;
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
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .section-divider {
        border-top: 2px solid #e5e7eb;
        position: relative;
        margin: 2rem 0;
    }
    .section-divider::before {
        content: '';
        position: absolute;
        top: -1px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 2px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
</style>
@endpush

@section('content')
<div class="py-4">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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
                        @if(Auth::user()->hasRole('super_admin'))
                            <a href="{{ route('admin.teachers.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                                Teachers
                            </a>
                        @else
                            <a href="{{ route('teachers.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                                Teachers
                            </a>
                        @endif
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        @if(Auth::user()->hasRole('super_admin') && Route::has('admin.teachers.show'))
                            <a href="{{ route('admin.teachers.show', $teacher) }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                                {{ $teacher->user->name }}
                            </a>
                        @elseif(Route::has('teachers.show'))
                            <a href="{{ route('teachers.show', $teacher) }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                                {{ $teacher->user->name }}
                            </a>
                        @else
                            <span class="ml-1 text-gray-700 md:ml-2">{{ $teacher->user->name }}</span>
                        @endif
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-gray-500 md:ml-2">Edit</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Form Header -->
        <div class="form-header p-8 mb-8 relative">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-16 h-16 rounded-xl bg-white bg-opacity-20 flex items-center justify-center text-white text-xl font-bold mr-6">
                        {{ substr($teacher->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Edit Teacher</h1>
                        <p class="text-blue-100 text-lg">{{ $teacher->user->name }}</p>
                        <p class="text-blue-200 text-sm">ID: {{ $teacher->employee_id }}</p>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    @if(Auth::user()->hasRole('super_admin') && Route::has('admin.teachers.show'))
                        <a href="{{ route('admin.teachers.show', $teacher) }}" 
                           class="bg-white bg-opacity-20 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-opacity-30 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 6 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Profile
                        </a>
                    @elseif(Route::has('teachers.show'))
                        <a href="{{ route('teachers.show', $teacher) }}" 
                           class="bg-white bg-opacity-20 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-opacity-30 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 6 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Profile
                        </a>
                    @endif
                    
                    @if(Auth::user()->hasRole('super_admin'))
                        <a href="{{ route('admin.teachers.index') }}" 
                           class="bg-white text-blue-600 px-6 py-2.5 rounded-lg font-medium hover:bg-blue-50 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Back to Teachers
                        </a>
                    @else
                        <a href="{{ route('teachers.index') }}" 
                           class="bg-white text-blue-600 px-6 py-2.5 rounded-lg font-medium hover:bg-blue-50 transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Back to Teachers
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Current Status Information -->
        <div class="stats-card mb-8">
            <h3 class="text-lg font-semibold text-blue-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Current Status
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="text-lg font-semibold text-blue-800">
                        <span class="status-badge status-{{ $teacher->status }}">
                            {{ ucfirst(str_replace('_', ' ', $teacher->status)) }}
                        </span>
                    </div>
                    <div class="text-sm text-blue-600">Current Status</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-semibold text-blue-800">
                        <span class="employment-badge employment-{{ $teacher->employment_status }}">
                            {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                        </span>
                    </div>
                    <div class="text-sm text-blue-600">Employment</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-semibold text-blue-800">{{ $teacher->classes()->count() }}</div>
                    <div class="text-sm text-blue-600">Classes</div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-semibold text-blue-800">
                        @if($teacher->joining_date)
                            {{ \Carbon\Carbon::parse($teacher->joining_date)->diffForHumans() }}
                        @else
                            N/A
                        @endif
                    </div>
                    <div class="text-sm text-blue-600">Joined</div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <form action="{{ route('teachers.update', $teacher) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Personal Information -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Personal Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $teacher->user->name) }}" 
                               required 
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-300 ring-red-500 @enderror">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $teacher->user->email) }}" 
                               required
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('email') border-red-300 ring-red-500 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" 
                               id="phone_number" 
                               name="phone_number" 
                               value="{{ old('phone_number', $teacher->user->phone_number) }}" 
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('phone_number') border-red-300 ring-red-500 @enderror">
                        @error('phone_number')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Employee ID -->
                    <div>
                        <label for="employee_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Employee ID <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="employee_id" 
                               name="employee_id" 
                               value="{{ old('employee_id', $teacher->employee_id) }}" 
                               required
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('employee_id') border-red-300 ring-red-500 @enderror">
                        @error('employee_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="mt-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Address
                    </label>
                    <textarea id="address" 
                              name="address" 
                              rows="3" 
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('address') border-red-300 ring-red-500 @enderror">{{ old('address', $teacher->user->address) }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Professional Information -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Professional Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Qualification -->
                    <div>
                        <label for="qualification" class="block text-sm font-medium text-gray-700 mb-2">
                            Qualification <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="qualification" 
                               name="qualification" 
                               value="{{ old('qualification', $teacher->qualification) }}" 
                               required
                               placeholder="e.g., B.Ed, M.Ed, Ph.D"
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('qualification') border-red-300 ring-red-500 @enderror">
                        @error('qualification')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject Specialty -->
                    <div>
                        <label for="subject_specialty" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject Specialty <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="subject_specialty" 
                               name="subject_specialty" 
                               value="{{ old('subject_specialty', $teacher->subject_specialty) }}" 
                               required
                               placeholder="e.g., Mathematics, English, Science"
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('subject_specialty') border-red-300 ring-red-500 @enderror">
                        @error('subject_specialty')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department" class="block text-sm font-medium text-gray-700 mb-2">
                            Department
                        </label>
                        <input type="text" 
                               id="department" 
                               name="department" 
                               value="{{ old('department', $teacher->department) }}" 
                               placeholder="e.g., Science Department, Mathematics Department"
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('department') border-red-300 ring-red-500 @enderror">
                        @error('department')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Joining Date -->
                    <div>
                        <label for="joining_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Joining Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="joining_date" 
                               name="joining_date" 
                               value="{{ old('joining_date', $teacher->joining_date ? \Carbon\Carbon::parse($teacher->joining_date)->format('Y-m-d') : '') }}" 
                               required
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('joining_date') border-red-300 ring-red-500 @enderror">
                        @error('joining_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Certifications -->
                <div class="mt-6">
                    <label for="certifications" class="block text-sm font-medium text-gray-700 mb-2">
                        Certifications
                    </label>
                    <textarea id="certifications" 
                              name="certifications" 
                              rows="3" 
                              placeholder="List any professional certifications, training programs, or additional qualifications..."
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('certifications') border-red-300 ring-red-500 @enderror">{{ old('certifications', $teacher->certifications) }}</textarea>
                    @error('certifications')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Specializations -->
                <div class="mt-6">
                    <label for="specializations" class="block text-sm font-medium text-gray-700 mb-2">
                        Specializations
                    </label>
                    <textarea id="specializations" 
                              name="specializations" 
                              rows="3" 
                              placeholder="Any specialized skills, teaching methods, or areas of expertise..."
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('specializations') border-red-300 ring-red-500 @enderror">{{ old('specializations', $teacher->specializations) }}</textarea>
                    @error('specializations')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Employment Details -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 00-2 2H8a2 2 0 00-2-2V6m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2h8a2 2 0 012 2z"></path>
                    </svg>
                    Employment Details
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Employment Status -->
                    <div>
                        <label for="employment_status" class="block text-sm font-medium text-gray-700 mb-2">
                            Employment Status <span class="text-red-500">*</span>
                        </label>
                        <select id="employment_status" 
                                name="employment_status" 
                                required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('employment_status') border-red-300 ring-red-500 @enderror">
                            <option value="">Select Status</option>
                            <option value="full_time" {{ old('employment_status', $teacher->employment_status) == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ old('employment_status', $teacher->employment_status) == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ old('employment_status', $teacher->employment_status) == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="substitute" {{ old('employment_status', $teacher->employment_status) == 'substitute' ? 'selected' : '' }}>Substitute</option>
                        </select>
                        @error('employment_status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Current Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('status') border-red-300 ring-red-500 @enderror">
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status', $teacher->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $teacher->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="on_leave" {{ old('status', $teacher->status) == 'on_leave' ? 'selected' : '' }}>On Leave</option>
                            <option value="terminated" {{ old('status', $teacher->status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Salary -->
                    <div>
                        <label for="salary" class="block text-sm font-medium text-gray-700 mb-2">
                            Salary
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₦</span>
                            </div>
                            <input type="number" 
                                   id="salary" 
                                   name="salary" 
                                   value="{{ old('salary', $teacher->salary) }}" 
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   class="block w-full pl-7 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('salary') border-red-300 ring-red-500 @enderror">
                        </div>
                        @error('salary')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Monthly salary amount</p>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="form-card">
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="btn-gradient text-white px-8 py-3 rounded-lg font-medium flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Teacher
                    </button>
                    
                    @if(Route::has('teachers.show'))
                        <a href="{{ route('teachers.show', $teacher) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            View Profile
                        </a>
                    @endif
                    
                    <a href="{{ route('teachers.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status change warning
    const statusSelect = document.getElementById('status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const currentStatus = '{{ $teacher->status }}';
            const newStatus = this.value;
            
            if (currentStatus === 'active' && (newStatus === 'inactive' || newStatus === 'terminated')) {
                if (!confirm('Are you sure you want to change the teacher status to ' + newStatus.replace('_', ' ') + '? This may affect their access and class assignments.')) {
                    this.value = currentStatus;
                }
            }
        });
    }
    
    // Form validation enhancement
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let hasError = false;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-300', 'ring-red-500');
                    hasError = true;
                } else {
                    field.classList.remove('border-red-300', 'ring-red-500');
                }
            });
            
            if (hasError) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    }
    
    // Email validation
    const emailField = document.getElementById('email');
    if (emailField) {
        emailField.addEventListener('blur', function() {
            const email = this.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                this.classList.add('border-red-300', 'ring-red-500');
            } else {
                this.classList.remove('border-red-300', 'ring-red-500');
            }
        });
    }
    
    // Phone number formatting
    const phoneField = document.getElementById('phone_number');
    if (phoneField) {
        phoneField.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length >= 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
            } else if (value.length >= 3) {
                value = value.replace(/(\d{3})(\d{3})/, '($1) $2');
            }
            this.value = value;
        });
    }
});
</script>
@endpush

@endsection 