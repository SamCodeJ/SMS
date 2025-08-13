@extends('layouts.admin')

@section('title', 'Edit School - ' . $school->name)

@section('content')
<div class="py-4">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.schools') }}" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit School</h1>
                    <p class="mt-2 text-sm text-gray-600">Update school information</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.schools.update', $school) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
                </div>
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">School Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $school->name) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('name') border-red-300 @enderror">
                            @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700">School Code</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $school->code) }}" required maxlength="10"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('code') border-red-300 @enderror">
                            @error('code')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Unique identifier for the school (max 10 characters)</p>
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <textarea name="address" id="address" rows="3" required
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('address') border-red-300 @enderror">{{ old('address', $school->address) }}</textarea>
                        @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', $school->phone) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('phone') border-red-300 @enderror">
                            @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $school->email) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('email') border-red-300 @enderror">
                            @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="website" class="block text-sm font-medium text-gray-700">Website (Optional)</label>
                        <input type="url" name="website" id="website" value="{{ old('website', $school->website) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('website') border-red-300 @enderror">
                        @error('website')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Principal Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Principal Information</h3>
                </div>
                <div class="px-6 py-4 space-y-6">
                    <div>
                        <label for="principal_name" class="block text-sm font-medium text-gray-700">Principal Name</label>
                        <input type="text" name="principal_name" id="principal_name" value="{{ old('principal_name', $school->principal_name) }}" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('principal_name') border-red-300 @enderror">
                        @error('principal_name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="principal_email" class="block text-sm font-medium text-gray-700">Principal Email</label>
                            <input type="email" name="principal_email" id="principal_email" value="{{ old('principal_email', $school->principal_email) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('principal_email') border-red-300 @enderror">
                            @error('principal_email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="principal_phone" class="block text-sm font-medium text-gray-700">Principal Phone</label>
                            <input type="tel" name="principal_phone" id="principal_phone" value="{{ old('principal_phone', $school->principal_phone) }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('principal_phone') border-red-300 @enderror">
                            @error('principal_phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- School Details -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">School Details</h3>
                </div>
                <div class="px-6 py-4 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="school_type" class="block text-sm font-medium text-gray-700">School Type</label>
                            <select name="school_type" id="school_type" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('school_type') border-red-300 @enderror">
                                <option value="">Select Type</option>
                                <option value="public" {{ old('school_type', $school->school_type) == 'public' ? 'selected' : '' }}>Public</option>
                                <option value="private" {{ old('school_type', $school->school_type) == 'private' ? 'selected' : '' }}>Private</option>
                                <option value="charter" {{ old('school_type', $school->school_type) == 'charter' ? 'selected' : '' }}>Charter</option>
                                <option value="international" {{ old('school_type', $school->school_type) == 'international' ? 'selected' : '' }}>International</option>
                            </select>
                            @error('school_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="education_level" class="block text-sm font-medium text-gray-700">Education Level</label>
                            <select name="education_level" id="education_level" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('education_level') border-red-300 @enderror">
                                <option value="">Select Level</option>
                                <option value="primary" {{ old('education_level', $school->education_level) == 'primary' ? 'selected' : '' }}>Primary</option>
                                <option value="secondary" {{ old('education_level', $school->education_level) == 'secondary' ? 'selected' : '' }}>Secondary</option>
                                <option value="high_school" {{ old('education_level', $school->education_level) == 'high_school' ? 'selected' : '' }}>High School</option>
                                <option value="college" {{ old('education_level', $school->education_level) == 'college' ? 'selected' : '' }}>College</option>
                                <option value="university" {{ old('education_level', $school->education_level) == 'university' ? 'selected' : '' }}>University</option>
                            </select>
                            @error('education_level')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="established_year" class="block text-sm font-medium text-gray-700">Established Year</label>
                            <input type="number" name="established_year" id="established_year" value="{{ old('established_year', $school->established_year) }}" 
                                   min="1800" max="{{ date('Y') }}" required
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('established_year') border-red-300 @enderror">
                            @error('established_year')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="student_capacity" class="block text-sm font-medium text-gray-700">Student Capacity</label>
                        <input type="number" name="student_capacity" id="student_capacity" value="{{ old('student_capacity', $school->student_capacity) }}" 
                               min="1" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('student_capacity') border-red-300 @enderror">
                        @error('student_capacity')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Maximum number of students the school can accommodate</p>
                    </div>
                </div>
            </div>

            <!-- Current Statistics (Read-only) -->
            <div class="bg-gray-50 shadow rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Current Statistics</h3>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $school->users_count ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Total Users</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $school->students_count ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $school->teachers_count ?? 0 }}</div>
                            <div class="text-sm text-gray-600">Teachers</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.schools') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update School
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 