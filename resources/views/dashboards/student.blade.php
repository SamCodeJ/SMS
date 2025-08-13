@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-lg rounded-xl mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>
                <p class="text-gray-600">Student Dashboard</p>
            </div>
        </div>

        <!-- Student Information Section -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">My Information</h3>
            </div>
            <div class="p-6">
                @if(auth()->user()->student)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">Academic Details</h4>
                            <div class="space-y-2">
                                <p><strong>Class:</strong> {{ auth()->user()->student->schoolClass->name ?? 'Not assigned' }}</p>
                                <p><strong>Section:</strong> {{ auth()->user()->student->section ?? 'Not assigned' }}</p>
                                <p><strong>Roll Number:</strong> {{ auth()->user()->student->roll_number ?? 'Not assigned' }}</p>
                                <p><strong>Admission Number:</strong> {{ auth()->user()->student->admission_number ?? 'Not assigned' }}</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">Personal Details</h4>
                            <div class="space-y-2">
                                <p><strong>Date of Birth:</strong> {{ auth()->user()->student->date_of_birth ? auth()->user()->student->date_of_birth->format('F j, Y') : 'Not set' }}</p>
                                <p><strong>Blood Group:</strong> {{ auth()->user()->student->blood_group ?? 'Not set' }}</p>
                                <p><strong>Emergency Contact:</strong> {{ auth()->user()->student->emergency_contact ?? 'Not set' }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Student Profile Not Found</h3>
                                <p class="text-sm text-yellow-700 mt-1">
                                    Your student profile is not set up yet. Please contact the school administrator to complete your profile setup.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Messages & Communications -->
        @isset($messageData)
            <x-dashboard-messages :messageData="$messageData" :userRole="$messageData['user_role'] ?? 'student'" />
        @endisset

        <!-- Quick Actions -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('student.grades') }}" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg border border-blue-200 transition-colors">
                        <div class="text-blue-600 font-medium">View Grades</div>
                        <div class="text-sm text-blue-500">Check your academic results</div>
                    </a>
                    <a href="{{ route('student.profile') }}" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg border border-green-200 transition-colors">
                        <div class="text-green-600 font-medium">My Profile</div>
                        <div class="text-sm text-green-500">View and edit your profile</div>
                    </a>
                    <a href="{{ route('student.messages.index') }}" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg border border-purple-200 transition-colors">
                        <div class="text-purple-600 font-medium">Messages</div>
                        <div class="text-sm text-purple-500">Check school communications</div>
                        @if(isset($messageData) && $messageData['unread_count'] > 0)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 ml-2">
                                {{ $messageData['unread_count'] }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Grades Section -->
        @if(auth()->user()->student)
            <div class="bg-white overflow-hidden shadow-lg rounded-xl mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Grades</h3>
                </div>
                <div class="p-6">
                    @php
                        $recentGrades = auth()->user()->student->grades()
                            ->with(['subject', 'academicTerm'])
                            ->latest()
                            ->limit(5)
                            ->get();
                    @endphp
                    
                    @if($recentGrades->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($recentGrades as $grade)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $grade->subject->name ?? 'Unknown Subject' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    {{ $grade->score >= 80 ? 'bg-green-100 text-green-800' : 
                                                       ($grade->score >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ $grade->score }}{{ $grade->grade_letter ? ' ('.$grade->grade_letter.')' : '' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $grade->assessment_date ? $grade->assessment_date->format('M j, Y') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 text-right">
                            <a href="{{ route('student.grades') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View All Grades →
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No grades available</h3>
                            <p class="mt-1 text-sm text-gray-500">Your grades will appear here once teachers publish them.</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Account Information -->
        <div class="bg-white overflow-hidden shadow-lg rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Account Information</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Name</dt>
                                <dd class="text-sm text-gray-900">{{ auth()->user()->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="text-sm text-gray-900">{{ auth()->user()->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Role</dt>
                                <dd class="text-sm text-gray-900">Student</dd>
                            </div>
                        </dl>
                    </div>
                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </dd>
                            </div>
                            @if(auth()->user()->phone_number)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                    <dd class="text-sm text-gray-900">{{ auth()->user()->phone_number }}</dd>
                                </div>
                            @endif
                            @if(auth()->user()->school)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">School</dt>
                                    <dd class="text-sm text-gray-900">{{ auth()->user()->school->name }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 