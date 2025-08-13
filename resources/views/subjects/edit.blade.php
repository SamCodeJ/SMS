@extends('layouts.admin')

@section('title', 'Edit Subject - ' . $subject->name)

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
    .form-section {
        background: #f8fafc;
        border-radius: 0.75rem;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    .usage-card {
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
    .status-draft { background-color: #fef3c7; color: #d97706; }
    
    .type-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .type-core { background-color: #dbeafe; color: #1e40af; }
    .type-elective { background-color: #e0e7ff; color: #5b21b6; }
    .type-practical { background-color: #dcfce7; color: #166534; }
    .type-theory { background-color: #fef3c7; color: #d97706; }
    
    .char-counter {
        font-size: 0.75rem;
        color: #6b7280;
    }
    .char-counter.warning {
        color: #d97706;
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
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
                        <a href="{{ route('subjects.index') }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                            Subjects
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="{{ route('subjects.show', $subject) }}" class="ml-1 text-gray-700 hover:text-blue-600 md:ml-2">
                            {{ $subject->name }}
                        </a>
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
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Edit Subject</h1>
                        <p class="text-blue-100 text-lg">{{ $subject->name }}</p>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <a href="{{ route('subjects.show', $subject) }}" 
                       class="bg-white bg-opacity-20 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-opacity-30 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        View Details
                    </a>
                    <a href="{{ route('subjects.index') }}" 
                       class="bg-white text-blue-600 px-6 py-2.5 rounded-lg font-medium hover:bg-blue-50 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Subjects
                    </a>
                </div>
            </div>
        </div>

        <!-- Usage Warning (if applicable) -->
        @if($subject->classes()->count() > 0 || $subject->grades()->count() > 0)
        <div class="warning-card mb-8">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-yellow-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-yellow-800 mb-2">Subject In Use</h3>
                    <p class="text-yellow-700 mb-3">This subject is currently being used. Changes may affect existing data.</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div class="text-yellow-800">
                            <span class="font-semibold">Classes:</span> {{ $subject->classes()->count() }}
                        </div>
                        <div class="text-yellow-800">
                            <span class="font-semibold">Grades:</span> {{ $subject->grades()->count() }}
                        </div>
                        <div class="text-yellow-800">
                            <span class="font-semibold">Timetables:</span> {{ $subject->timetables()->count() }}
                        </div>
                        <div class="text-yellow-800">
                            <span class="font-semibold">Created:</span> {{ $subject->created_at->format('M j, Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Main Form -->
        <form action="{{ route('subjects.update', $subject) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Basic Information
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Subject Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $subject->name) }}" 
                               required 
                               placeholder="e.g., Mathematics, English Literature"
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('name') border-red-300 ring-red-500 @enderror">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject Code -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject Code
                        </label>
                        <input type="text" 
                               id="code" 
                               name="code" 
                               value="{{ old('code', $subject->code) }}" 
                               placeholder="e.g., MATH101, ENG201"
                               maxlength="50"
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('code') border-red-300 ring-red-500 @enderror">
                        @error('code')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Optional unique identifier for the subject</p>
                    </div>
                </div>
            </div>

            <!-- Subject Details -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Subject Details
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Subject Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Subject Type <span class="text-red-500">*</span>
                        </label>
                        <select id="type" 
                                name="type" 
                                required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('type') border-red-300 ring-red-500 @enderror">
                            <option value="">Select Type</option>
                            @foreach($types ?? ['core', 'elective', 'practical', 'theory'] as $type)
                                <option value="{{ $type }}" {{ old('type', $subject->type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Credit Hours -->
                    <div>
                        <label for="credit_hours" class="block text-sm font-medium text-gray-700 mb-2">
                            Credit Hours <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="credit_hours" 
                               name="credit_hours" 
                               value="{{ old('credit_hours', $subject->credit_hours) }}" 
                               min="1" 
                               max="10" 
                               required
                               class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('credit_hours') border-red-300 ring-red-500 @enderror">
                        @error('credit_hours')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Number of credit hours (1-10)</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                required
                                class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('status') border-red-300 ring-red-500 @enderror">
                            @foreach($statuses ?? ['active', 'inactive', 'draft', 'archived'] as $status)
                                <option value="{{ $status }}" {{ old('status', $subject->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @if($subject->status === 'inactive')
                            <p class="mt-1 text-sm text-yellow-600 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                This subject is currently inactive
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- School Selection (Super Admin Only) -->
            @if(Auth::user()->hasRole('super_admin') && isset($schools) && $schools->count() > 0)
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    School Assignment
                </h3>
                
                <div class="max-w-md">
                    <label for="school_id" class="block text-sm font-medium text-gray-700 mb-2">
                        School <span class="text-red-500">*</span>
                    </label>
                    <select id="school_id" 
                            name="school_id" 
                            required
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors @error('school_id') border-red-300 ring-red-500 @enderror">
                        <option value="">Select School</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ old('school_id', $subject->school_id) == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('school_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            @endif

            <!-- Description -->
            <div class="form-card">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                    Description
                </h3>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Subject Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Brief description of the subject (optional)"
                              maxlength="1000"
                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none @error('description') border-red-300 ring-red-500 @enderror">{{ old('description', $subject->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div class="mt-2 flex justify-between items-center">
                        <p class="text-sm text-gray-500">Provide a brief description of what this subject covers</p>
                        <span class="char-counter">
                            <span id="descriptionCount">{{ strlen($subject->description ?? '') }}</span>/1000 characters
                        </span>
                    </div>
                </div>
            </div>

            <!-- Current Usage Information -->
            <div class="usage-card">
                <h3 class="text-lg font-semibold text-blue-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Current Usage
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-800">{{ $subject->classes()->count() }}</div>
                        <div class="text-sm text-blue-600">Classes</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-800">{{ $subject->grades()->count() }}</div>
                        <div class="text-sm text-blue-600">Grades</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-800">{{ $subject->timetables()->count() }}</div>
                        <div class="text-sm text-blue-600">Timetables</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-semibold text-blue-800">{{ $subject->created_at->format('M j, Y') }}</div>
                        <div class="text-sm text-blue-600">Created</div>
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
                        Update Subject
                    </button>
                    
                    <a href="{{ route('subjects.show', $subject) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        View Details
                    </a>
                    
                    <a href="{{ route('subjects.index') }}" 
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
    // Character count for description
    const descriptionTextarea = document.getElementById('description');
    const descriptionCount = document.getElementById('descriptionCount');
    
    if (descriptionTextarea && descriptionCount) {
        function updateCount() {
            const currentLength = descriptionTextarea.value.length;
            descriptionCount.textContent = currentLength;
            
            const counterElement = descriptionCount.parentElement;
            if (currentLength > 950) {
                counterElement.classList.add('warning');
                counterElement.classList.remove('char-counter');
            } else {
                counterElement.classList.remove('warning');
                counterElement.classList.add('char-counter');
            }
        }
        
        // Update count on input
        descriptionTextarea.addEventListener('input', updateCount);
        
        // Update count on page load
        updateCount();
    }
    
    // Status change warning
    const statusSelect = document.getElementById('status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const currentStatus = '{{ $subject->status }}';
            const newStatus = this.value;
            
            if (currentStatus === 'active' && newStatus === 'inactive') {
                // Show warning when deactivating
                if (!confirm('Are you sure you want to deactivate this subject? This may affect existing classes and timetables.')) {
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
});
</script>
@endpush

@endsection 