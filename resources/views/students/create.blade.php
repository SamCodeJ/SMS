@extends('layouts.admin')

@section('title', 'Add New Student')

@section('content')
<!-- Tailwind CSS CDN as fallback -->
<script src="https://cdn.tailwindcss.com"></script>
<style>
    /* Additional custom styles for better button visibility */
    .create-btn {
        background-color: #2563eb !important;
        color: white !important;
        padding: 12px 24px !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        border: none !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
    }
    .create-btn:hover {
        background-color: #1d4ed8 !important;
    }
    .cancel-btn {
        background-color: white !important;
        color: #374151 !important;
        padding: 12px 24px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        text-decoration: none !important;
    }
    .cancel-btn:hover {
        background-color: #f9fafb !important;
    }
    .btn-container {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
    }
    
    /* Spin animation for loading */
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
    
    /* Ensure buttons are visible */
    .create-btn, .cancel-btn {
        min-width: 120px !important;
        text-align: center !important;
    }
    
    /* Debug styles to make sure buttons are visible */
    .create-btn {
        visibility: visible !important;
        opacity: 1 !important;
        z-index: 1000 !important;
    }
</style>
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Add New Student</h1>
                    <p class="mt-2 text-gray-600">Create a comprehensive student profile with all necessary information</p>
                </div>
                <a href="{{ route('students.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Students
                        </a>
                    </div>
                </div>

        <!-- Progress Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center">
                    <div class="flex items-center text-blue-600">
                        <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                        <span class="ml-2 font-medium">Basic Information</span>
                    </div>
                </div>
                <div class="flex-1 mx-4">
                    <div class="h-1 bg-blue-200 rounded-full">
                        <div class="h-1 bg-blue-600 rounded-full" style="width: 50%"></div>
                    </div>
                </div>
                <div class="flex items-center text-gray-400">
                    <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                    <span class="ml-2">Parent/Guardian Info</span>
                </div>
            </div>
        </div>

        <form action="{{ route('students.store') }}" method="POST" id="studentForm" class="space-y-8">
                    @csrf
            
            <!-- Main Content Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Student Basic Information -->
                <div class="px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900">Student Information</h2>
                            <p class="text-sm text-gray-600">Basic details and identification</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name <span class="text-red-500">*</span>
                                </label>
                                    <input type="text" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('name') border-red-300 ring-red-500 @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                       placeholder="Enter student's full name"
                                           required>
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
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('email') border-red-300 ring-red-500 @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                       placeholder="student@example.com"
                                           required>
                                    @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            <!-- Password Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                        Password <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                            <input type="password" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('password') border-red-300 ring-red-500 @enderror" 
                                                   id="password" 
                                                   name="password" 
                                               placeholder="••••••••"
                                                   required>
                                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('password')">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                        Confirm Password <span class="text-red-500">*</span>
                                    </label>
                                            <input type="password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                                   id="password_confirmation" 
                                                   name="password_confirmation" 
                                           placeholder="••••••••"
                                                   required>
                                    </div>
                                </div>

                            <!-- Admission & Roll Numbers -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="admission_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        Admission Number <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                            <input type="text" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('admission_number') border-red-300 ring-red-500 @enderror" 
                                                   id="admission_number" 
                                                   name="admission_number" 
                                                   value="{{ old('admission_number') }}" 
                                               placeholder="Auto-generated"
                                                   required>
                                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-blue-600 hover:text-blue-800" onclick="generateAdmissionNumber()" title="Generate Number">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('admission_number')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Class Selection -->
                            <div>
                                <label for="class_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Class <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('class_id') border-red-300 ring-red-500 @enderror" 
                                            id="class_id" 
                                            name="class_id" 
                                            required>
                                    <option value="">Select a class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            <!-- Date Fields -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">
                                        Date of Birth <span class="text-red-500">*</span>
                                    </label>
                                            <input type="date" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('date_of_birth') border-red-300 ring-red-500 @enderror" 
                                                   id="date_of_birth" 
                                                   name="date_of_birth" 
                                                   value="{{ old('date_of_birth') }}" 
                                                   required>
                                            @error('date_of_birth')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                <div>
                                    <label for="admission_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        Admission Date <span class="text-red-500">*</span>
                                    </label>
                                            <input type="date" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('admission_date') border-red-300 ring-red-500 @enderror" 
                                                   id="admission_date" 
                                                   name="admission_date" 
                                                   value="{{ old('admission_date', date('Y-m-d')) }}" 
                                                   required>
                                            @error('admission_date')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                </div>
                            </div>

                            <!-- Blood Group -->
                            <div>
                                <label for="blood_group" class="block text-sm font-medium text-gray-700 mb-2">
                                    Blood Group
                                </label>
                                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('blood_group') border-red-300 ring-red-500 @enderror" 
                                            id="blood_group" 
                                            name="blood_group">
                                    <option value="">Select blood group</option>
                                        <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                        <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                        <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                        <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                        <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                        <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                        <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                        <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                    </select>
                                    @error('blood_group')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            <!-- Emergency Contact -->
                            <div>
                                <label for="emergency_contact" class="block text-sm font-medium text-gray-700 mb-2">
                                    Emergency Contact <span class="text-red-500">*</span>
                                </label>
                                    <input type="tel" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('emergency_contact') border-red-300 ring-red-500 @enderror" 
                                           id="emergency_contact" 
                                           name="emergency_contact" 
                                           value="{{ old('emergency_contact') }}" 
                                       placeholder="+1 (555) 123-4567"
                                           required>
                                    @error('emergency_contact')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            <!-- Medical Conditions -->
                            <div>
                                <label for="medical_conditions" class="block text-sm font-medium text-gray-700 mb-2">
                                    Medical Conditions & Allergies
                                </label>
                                <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('medical_conditions') border-red-300 ring-red-500 @enderror" 
                                              id="medical_conditions" 
                                              name="medical_conditions[]" 
                                          rows="4"
                                          placeholder="List any medical conditions, allergies, or special needs that school staff should be aware of...">{{ old('medical_conditions.0') }}</textarea>
                                    @error('medical_conditions')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                            </div>
                        </div>
                    </div>
                                </div>

                <!-- Parent/Guardian Information -->
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900">Parent/Guardian Information</h2>
                                <p class="text-sm text-gray-600">Add parent or guardian contacts</p>
                            </div>
                        </div>
                        <button type="button" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200" 
                                id="addParentBtn">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add Parent/Guardian
                        </button>
                    </div>

                    <div id="parentContainer" class="space-y-6">
                        <!-- Parent entries will be added here -->
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-200" style="background-color: #f9fafb; border-top: 1px solid #e5e7eb; padding: 24px 32px;">
                    <div class="btn-container">
                        <a href="{{ route('students.index') }}" 
                           class="cancel-btn">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; margin-right: 8px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="create-btn"
                                id="submitBtn">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; margin-right: 8px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Create Student
                            </button>
                        </div>
                    </div>
            </div>
        </form>
    </div>
</div>

<!-- Parent Template -->
<template id="parentTemplate">
    <div class="parent-entry bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 transition-all duration-300 hover:shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium mr-3">
                    <span class="parent-number">1</span>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Parent/Guardian #<span class="parent-number">1</span></h3>
            </div>
            <button type="button" 
                    class="remove-parent inline-flex items-center p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Existing Parent</label>
                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 parent-select" 
                        name="parents[INDEX][parent_id]">
                    <option value="">Choose from existing parents</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }} ({{ $parent->email }})</option>
                        @endforeach
                    </select>
                </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                        name="parents[INDEX][relationship]">
                    <option value="">Select relationship</option>
                        <option value="father">Father</option>
                        <option value="mother">Mother</option>
                        <option value="guardian">Guardian</option>
                        <option value="sibling">Sibling</option>
                        <option value="other">Other</option>
                    </select>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
            <div class="flex items-center">
                <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                       type="checkbox" 
                       name="parents[INDEX][is_primary_contact]" 
                       value="1">
                <label class="ml-2 text-sm font-medium text-gray-700">Primary Contact</label>
            </div>
            <div class="flex items-center">
                <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                       type="checkbox" 
                       name="parents[INDEX][can_pick_up]" 
                       value="1" 
                       checked>
                <label class="ml-2 text-sm font-medium text-gray-700">Can Pick Up</label>
            </div>
            <div class="flex items-center">
                <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                       type="checkbox" 
                       name="parents[INDEX][receives_notifications]" 
                       value="1" 
                       checked>
                <label class="ml-2 text-sm font-medium text-gray-700">Receives Notifications</label>
            </div>
            <div class="flex items-center">
                <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                       type="checkbox" 
                       name="parents[INDEX][financial_responsibility]" 
                       value="1">
                <label class="ml-2 text-sm font-medium text-gray-700">Financial Responsibility</label>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
            <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                      name="parents[INDEX][notes]" 
                      rows="2" 
                      placeholder="Any additional information about this parent/guardian..."></textarea>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 DOM Content Loaded - Starting parent functionality');
        console.log('📍 To debug: Open browser console (F12) and click the Add Parent button');
        
        let parentIndex = 0;
        const parentContainer = document.getElementById('parentContainer');
        const addParentBtn = document.getElementById('addParentBtn');
        const parentTemplate = document.getElementById('parentTemplate');

        // Debug: Check if elements exist
        console.log('📦 Parent container:', parentContainer);
        console.log('🔲 Add parent button:', addParentBtn);
        console.log('📄 Parent template:', parentTemplate);
        
        // Also check for all buttons on the page
        const allButtons = document.querySelectorAll('button');
        console.log('🔲 All buttons found:', allButtons.length);
        allButtons.forEach((btn, index) => {
            console.log(`  Button ${index}: ID="${btn.id}", Class="${btn.className}", Text="${btn.textContent.trim()}"`);
        });

        if (!parentContainer || !addParentBtn || !parentTemplate) {
            console.error('Required elements not found!');
            return;
        }

        // Add parent function
        function addParent() {
            console.log('Adding parent #' + (parentIndex + 1));
            
            try {
                let parentEntry;
                
                // Try template method first
                if (parentTemplate && parentTemplate.content) {
                    const template = parentTemplate.content.cloneNode(true);
                    parentEntry = template.querySelector('.parent-entry');
                }
                
                // Fallback: Create parent entry manually
                if (!parentEntry) {
                    console.log('Using fallback parent creation method');
                    parentEntry = createParentEntryManually();
                }
                
                if (!parentEntry) {
                    console.error('Failed to create parent entry');
                    return;
                }
            
            // Replace INDEX with actual index
            parentEntry.innerHTML = parentEntry.innerHTML.replace(/INDEX/g, parentIndex);
                parentEntry.querySelectorAll('.parent-number').forEach(el => {
                    el.textContent = parentIndex + 1;
                });
            
                // Add remove functionality
                const removeBtn = parentEntry.querySelector('.remove-parent');
                if (removeBtn) {
                    removeBtn.addEventListener('click', function() {
                        console.log('Removing parent entry');
                        parentEntry.style.animation = 'fadeOut 0.3s ease-out';
                        setTimeout(() => {
                parentEntry.remove();
                updateParentNumbers();
                        }, 300);
            });
                }
            
                // Add entrance animation
                parentEntry.style.animation = 'fadeInUp 0.5s ease-out';
            parentContainer.appendChild(parentEntry);
            parentIndex++;
                
                console.log('Parent added successfully');
            } catch (error) {
                console.error('Error adding parent:', error);
            }
        }

        // Function to get parent options from template
        function getParentOptions() {
            const templateSelect = parentTemplate ? parentTemplate.content.querySelector('.parent-select') : null;
            if (templateSelect) {
                return templateSelect.innerHTML;
            }
            return '<option value="">Choose from existing parents</option>';
        }

        // Fallback function to create parent entry manually
        function createParentEntryManually() {
            const parentHtml = `
                <div class="parent-entry bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 transition-all duration-300 hover:shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-medium mr-3">
                                <span class="parent-number">INDEX</span>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Parent/Guardian #<span class="parent-number">INDEX</span></h3>
                        </div>
                        <button type="button" 
                                class="remove-parent inline-flex items-center p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Existing Parent</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 parent-select" 
                                    name="parents[INDEX][parent_id]">
                                <option value="">Choose from existing parents</option>
                                ${getParentOptions()}
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Relationship</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                    name="parents[INDEX][relationship]">
                                <option value="">Select relationship</option>
                                <option value="father">Father</option>
                                <option value="mother">Mother</option>
                                <option value="guardian">Guardian</option>
                                <option value="sibling">Sibling</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div class="flex items-center">
                            <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                   type="checkbox" 
                                   name="parents[INDEX][is_primary_contact]" 
                                   value="1">
                            <label class="ml-2 text-sm font-medium text-gray-700">Primary Contact</label>
                        </div>
                        <div class="flex items-center">
                            <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                   type="checkbox" 
                                   name="parents[INDEX][can_pick_up]" 
                                   value="1" 
                                   checked>
                            <label class="ml-2 text-sm font-medium text-gray-700">Can Pick Up</label>
                        </div>
                        <div class="flex items-center">
                            <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                   type="checkbox" 
                                   name="parents[INDEX][receives_notifications]" 
                                   value="1" 
                                   checked>
                            <label class="ml-2 text-sm font-medium text-gray-700">Receives Notifications</label>
                        </div>
                        <div class="flex items-center">
                            <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" 
                                   type="checkbox" 
                                   name="parents[INDEX][financial_responsibility]" 
                                   value="1">
                            <label class="ml-2 text-sm font-medium text-gray-700">Financial Responsibility</label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                        <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                  name="parents[INDEX][notes]" 
                                  rows="2" 
                                  placeholder="Any additional information about this parent/guardian..."></textarea>
                    </div>
                </div>
            `;
            
            const div = document.createElement('div');
            div.innerHTML = parentHtml;
            return div.firstElementChild;
        }

        // Update parent numbers
        function updateParentNumbers() {
            const parentEntries = parentContainer.querySelectorAll('.parent-entry');
            parentEntries.forEach((entry, index) => {
                entry.querySelectorAll('.parent-number').forEach(el => {
                    el.textContent = index + 1;
                });
            });
        }

        // Add parent button event with error handling
        if (addParentBtn) {
            addParentBtn.addEventListener('click', function(e) {
                console.log('Add parent button clicked');
                e.preventDefault();
                e.stopPropagation();
                
                // Simple test alert
                alert('Add Parent button clicked! Check console for details.');
                
                addParent();
            });
            
            // Also try onclick as backup
            addParentBtn.onclick = function(e) {
                e.preventDefault();
                console.log('Backup onclick triggered');
                addParent();
                return false;
            };
        } else {
            console.error('Add parent button not found! Looking for element with ID: addParentBtn');
            
            // Try to find button by class or other attributes
            const altBtn = document.querySelector('[id*="addParent"], [class*="addParent"], button[onclick*="addParent"]');
            if (altBtn) {
                console.log('Found alternative button:', altBtn);
                altBtn.addEventListener('click', addParent);
            }
        }

        // Add one parent by default
        setTimeout(() => {
        addParent();
        }, 100);

        // Generate admission number
        window.generateAdmissionNumber = function() {
            const year = new Date().getFullYear();
            const randomNum = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
            document.getElementById('admission_number').value = `${year}${randomNum}`;
        };

        // Auto-generate admission number when name is entered
        document.getElementById('name').addEventListener('blur', function() {
            const nameInput = this.value.trim();
            const admissionInput = document.getElementById('admission_number');
            
            if (nameInput && !admissionInput.value) {
                generateAdmissionNumber();
            }
        });

        // Password toggle function
        window.togglePassword = function(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);
        };

        // Form validation and enhancement
        const form = document.getElementById('studentForm');
        form.addEventListener('submit', function(e) {
            // Add loading state
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.innerHTML = `
                    <svg style="animation: spin 1s linear infinite; width: 20px; height: 20px; margin-right: 8px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle style="opacity: 0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path style="opacity: 0.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating Student...
                `;
                submitBtn.disabled = true;
            }
        });

        // Enhanced form interactions
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-blue-500');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-blue-500');
            });
        });
    });

    // CSS animations
    const style = document.createElement('style');
    style.textContent = `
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
        
        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }
        
        .parent-entry {
            animation: fadeInUp 0.5s ease-out;
        }
    `;
    document.head.appendChild(style);
</script>
@endpush 