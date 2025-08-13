@extends('layouts.teacher')

@section('title', 'Mark Attendance')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 opacity-90"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">Mark Attendance</h1>
                <p class="text-xl text-white text-opacity-90">
                    Record student attendance for your class
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 pb-12">
        <!-- Selection Form -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Select Class and Subject</h2>
            
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class</label>
                    <select name="class_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <select name="subject_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">Select Subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" name="date" value="{{ $date }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>
                
                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        Load Students
                    </button>
                </div>
            </form>
        </div>

        @if($students->count() > 0)
            <!-- Attendance Form -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $selectedClass->name }} - {{ $selectedSubject->name }}
                        </h3>
                        <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</span>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('teacher.attendance.store') }}">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                    <input type="hidden" name="subject_id" value="{{ $selectedSubject->id }}">
                    <input type="hidden" name="date" value="{{ $date }}">
                    
                    <div class="divide-y divide-gray-200">
                        @foreach($students as $student)
                            <div class="px-6 py-4 flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center text-white font-bold mr-4">
                                        {{ substr($student->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $student->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->user->email }}</div>
                                    </div>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="present" 
                                               class="form-radio text-green-600" checked>
                                        <span class="ml-2 text-sm text-green-600">Present</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="absent" 
                                               class="form-radio text-red-600">
                                        <span class="ml-2 text-sm text-red-600">Absent</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="late" 
                                               class="form-radio text-yellow-600">
                                        <span class="ml-2 text-sm text-yellow-600">Late</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" name="attendance[{{ $student->id }}]" value="excused" 
                                               class="form-radio text-blue-600">
                                        <span class="ml-2 text-sm text-blue-600">Excused</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="px-6 py-4 border-t border-gray-200 flex justify-between">
                        <a href="{{ route('teacher.attendance.index') }}" 
                           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            Save Attendance
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection 