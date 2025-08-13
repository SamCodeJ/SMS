@extends('layouts.teacher')

@section('title', 'Grade Details')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-eye text-white text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Grade Details</h1>
                        <p class="text-gray-600">View detailed grade information</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('teacher.grades.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Grades
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-star text-blue-500 mr-3"></i>
                    Grade Information
                </h2>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Student Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-user text-blue-500 mr-2"></i>
                            Student Information
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Student Name</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $grade->student->user->name }}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Admission Number</p>
                                <p class="text-lg text-gray-900">{{ $grade->student->admission_number }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Roll Number</p>
                                <p class="text-lg text-gray-900">{{ $grade->student->roll_number ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Class</p>
                                <p class="text-lg text-gray-900">{{ $grade->student->schoolClass->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Grade Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-green-500 mr-2"></i>
                            Grade Information
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Subject</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $grade->subject->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Assessment Type</p>
                                <p class="text-lg text-gray-900">{{ $grade->assessment_type }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Score</p>
                                <p class="text-2xl font-bold text-green-600">{{ $grade->score }}/{{ $grade->max_score }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Percentage</p>
                                <p class="text-lg text-gray-900">{{ number_format($grade->percentage, 1) }}%</p>
                            </div>
                            @if($grade->grade)
                            <div>
                                <p class="text-sm font-medium text-gray-500">Letter Grade</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $grade->percentage >= 80 ? 'bg-green-100 text-green-800' : 
                                       ($grade->percentage >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $grade->grade }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-calendar text-purple-500 mr-2"></i>
                            Assessment Details
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Assessment Date</p>
                                <p class="text-lg text-gray-900">{{ $grade->assessment_date->format('F d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Academic Term</p>
                                <p class="text-lg text-gray-900">{{ $grade->academicTerm->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Weight</p>
                                <p class="text-lg text-gray-900">{{ $grade->weight }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Status</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $grade->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $grade->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-user-tie text-indigo-500 mr-2"></i>
                            Teacher Information
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Graded By</p>
                                <p class="text-lg text-gray-900">{{ $grade->teacher->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Created On</p>
                                <p class="text-lg text-gray-900">{{ $grade->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            @if($grade->is_published)
                            <div>
                                <p class="text-sm font-medium text-gray-500">Published On</p>
                                <p class="text-lg text-gray-900">{{ $grade->published_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-500">Last Updated</p>
                                <p class="text-lg text-gray-900">{{ $grade->updated_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                @if($grade->remarks)
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-comment text-orange-500 mr-2"></i>
                        Remarks
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-900">{{ $grade->remarks }}</p>
                    </div>
                </div>
                @endif

                <!-- Assessment Criteria -->
                @if($grade->assessment_criteria)
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-list-check text-teal-500 mr-2"></i>
                        Assessment Criteria
                    </h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        @if(is_array($grade->assessment_criteria))
                            <ul class="space-y-2">
                                @foreach($grade->assessment_criteria as $criterion => $score)
                                <li class="flex justify-between items-center">
                                    <span class="text-gray-700">{{ $criterion }}</span>
                                    <span class="font-medium text-gray-900">{{ $score }}</span>
                                </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-900">{{ $grade->assessment_criteria }}</p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="mt-8 flex items-center justify-end space-x-4">
                    <a href="{{ route('teacher.grades.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Back to List
                    </a>
                    <a href="{{ route('teacher.grades.edit', $grade) }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Grade
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 