@extends('layouts.admin')

@section('title', 'Student Management')

@push('styles')
<style>
    .student-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    .student-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #3b82f6;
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
    .status-graduated { background-color: #fef3c7; color: #d97706; }
    .status-suspended { background-color: #f3f4f6; color: #6b7280; }
    
    .fee-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.7rem;
        font-weight: 500;
    }
    .fee-paid { background-color: #dcfce7; color: #166534; }
    .fee-partial { background-color: #fef3c7; color: #d97706; }
    .fee-pending { background-color: #fef2f2; color: #dc2626; }
    .fee-overdue { background-color: #f3f4f6; color: #6b7280; }
    
    .metric-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }
    
    .search-container {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
    }
    
    .view-toggle-btn {
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    .view-toggle-btn.active {
        background-color: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }
    .view-toggle-btn:not(.active) {
        background-color: white;
        color: #6b7280;
        border-color: #d1d5db;
    }
    .view-toggle-btn:not(.active):hover {
        background-color: #f9fafb;
        border-color: #9ca3af;
    }
    
    .table-container {
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .bulk-actions-panel {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        border-radius: 0.75rem;
        transform: translateY(-100px);
        opacity: 0;
        transition: all 0.3s ease;
    }
    .bulk-actions-panel.show {
        transform: translateY(0);
        opacity: 1;
    }
</style>
@endpush

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Enhanced Header with Metrics -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Student Management</h1>
                    <p class="text-lg text-gray-600">Comprehensive student administration and analytics</p>
                </div>
                <div class="flex flex-wrap gap-3 mt-4 lg:mt-0">
                    <a href="{{ route('students.create') }}" 
                       class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Student
                    </a>
                    
                    <a href="{{ route('students.import.form') }}" 
                       class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Bulk Import
                    </a>
                    
                    <a href="{{ route('students.import.template') }}" 
                       class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Template
                    </a>
                </div>
            </div>

            <!-- Quick Metrics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="metric-card p-6 relative">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Students</p>
                            <p class="text-3xl font-bold">{{ $students->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="metric-card p-6 relative" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Active Students</p>
                            <p class="text-3xl font-bold">{{ $students->where('status', 'active')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="metric-card p-6 relative" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-yellow-100 text-sm font-medium">Total Classes</p>
                            <p class="text-3xl font-bold">{{ $classes->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="metric-card p-6 relative" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Fee Pending</p>
                            <p class="text-3xl font-bold">{{ $students->where('fee_status', 'pending')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Panel (Hidden by default) -->
        <div id="bulkActionsPanel" class="bulk-actions-panel p-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center mb-3 sm:mb-0">
                    <span id="selectedCount" class="font-semibold mr-3">0 students selected</span>
                    <button type="button" onclick="clearSelection()" class="text-white hover:text-blue-200 text-sm">
                        Clear selection
                    </button>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button onclick="bulkAction('activate')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Activate Selected
                    </button>
                    <button onclick="bulkAction('deactivate')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Deactivate Selected
                    </button>
                    <button onclick="bulkAction('bulk_email')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Send Email
                    </button>
                    <button onclick="exportSelected()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Export Selected
                    </button>
                </div>
            </div>
        </div>

        <!-- Enhanced Search and Filters -->
        <div class="search-container p-6 mb-8">
            <form method="GET" action="{{ route('students.index') }}" class="space-y-6">
                <!-- Search Bar -->
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search by name, email, admission number, or parent info..."
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg">
                        </div>
                    </div>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Search
                        </button>
                        <a href="{{ route('students.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="class_id" class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                        <select name="class_id" id="class_id" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="fee_status" class="block text-sm font-medium text-gray-700 mb-1">Fee Status</label>
                        <select name="fee_status" id="fee_status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Fee Statuses</option>
                            <option value="paid" {{ request('fee_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="partial" {{ request('fee_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                            <option value="pending" {{ request('fee_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="overdue" {{ request('fee_status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="academic_year" class="block text-sm font-medium text-gray-700 mb-1">Academic Year</label>
                        <select name="academic_year" id="academic_year" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Years</option>
                            <option value="2024" {{ request('academic_year') == '2024' ? 'selected' : '' }}>2024</option>
                            <option value="2023" {{ request('academic_year') == '2023' ? 'selected' : '' }}>2023</option>
                            <option value="2022" {{ request('academic_year') == '2022' ? 'selected' : '' }}>2022</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- View Toggle and Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
            <div class="flex items-center space-x-3 mb-4 sm:mb-0">
                <span class="text-sm font-medium text-gray-700">View:</span>
                <div class="flex rounded-lg border border-gray-300 p-1">
                    <button onclick="switchView('table')" id="tableViewBtn" class="view-toggle-btn active px-4 py-2 rounded-md text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        Table
                    </button>
                    <button onclick="switchView('cards')" id="cardsViewBtn" class="view-toggle-btn px-4 py-2 rounded-md text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Cards
                    </button>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <span>Sort by:</span>
                    <select onchange="updateSort(this.value)" class="border-gray-300 rounded-md text-sm">
                        <option value="created_at-desc" {{ request('sort') == 'created_at' && request('direction') == 'desc' ? 'selected' : '' }}>Newest First</option>
                        <option value="created_at-asc" {{ request('sort') == 'created_at' && request('direction') == 'asc' ? 'selected' : '' }}>Oldest First</option>
                        <option value="name-asc" {{ request('sort') == 'name' && request('direction') == 'asc' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="name-desc" {{ request('sort') == 'name' && request('direction') == 'desc' ? 'selected' : '' }}>Name Z-A</option>
                        <option value="admission_number-asc" {{ request('sort') == 'admission_number' && request('direction') == 'asc' ? 'selected' : '' }}>Admission Number</option>
                    </select>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button onclick="exportStudents()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Table View -->
        <div id="tableView" class="table-container">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <input type="checkbox" id="selectAll" onchange="toggleAllSelection()" 
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Class & Academic</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parents</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fee Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" 
                                       onchange="updateBulkActions()" 
                                       class="student-checkbox rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-green-500 to-blue-600 flex items-center justify-center text-white font-semibold text-lg">
                                            {{ substr($student->user->name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $student->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->admission_number }}</div>
                                        <div class="text-xs text-gray-400">{{ $student->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $student->schoolClass ? $student->schoolClass->name : 'No Class' }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-500 mt-1">
                                    Born: {{ $student->date_of_birth ? $student->date_of_birth->format('M d, Y') : 'N/A' }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    Joined: {{ $student->created_at->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($student->parents->count() > 0)
                                    @foreach($student->parents->take(2) as $parent)
                                    <div class="text-sm text-gray-900">{{ $parent->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $parent->phone_number ?? 'No phone' }}</div>
                                    @endforeach
                                    @if($student->parents->count() > 2)
                                    <div class="text-xs text-gray-400">+{{ $student->parents->count() - 2 }} more</div>
                                    @endif
                                @else
                                    <span class="text-sm text-gray-400">No parents</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="fee-badge fee-{{ $student->fee_status ?? 'pending' }}">
                                    {{ ucfirst($student->fee_status ?? 'pending') }}
                                </span>
                                @if(isset($student->fee_balance))
                                <div class="text-xs text-gray-500 mt-1">
                                    Balance: ₦{{ number_format($student->fee_balance, 2) }}
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="status-badge status-{{ $student->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $student->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('students.show', $student) }}" 
                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('students.edit', $student) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button onclick="deleteStudent({{ $student->id }})" 
                                            class="text-red-600 hover:text-red-900 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No students found</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating your first student.</p>
                                <div class="mt-6">
                                    <a href="{{ route('students.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Add Student
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Cards View (Hidden by default) -->
        <div id="cardsView" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($students as $student)
            <div class="student-card bg-white rounded-xl p-6 shadow-sm">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" 
                               onchange="updateBulkActions()" 
                               class="student-checkbox rounded border-gray-300 text-blue-600 shadow-sm mr-3">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-r from-green-500 to-blue-600 flex items-center justify-center text-white font-semibold text-lg">
                            {{ substr($student->user->name, 0, 1) }}
                        </div>
                    </div>
                    <span class="status-badge status-{{ $student->status }}">
                        {{ ucfirst(str_replace('_', ' ', $student->status)) }}
                    </span>
                </div>
                
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $student->user->name }}</h3>
                    <p class="text-sm text-gray-500 mb-2">{{ $student->admission_number }}</p>
                    <p class="text-sm text-gray-600">{{ $student->user->email }}</p>
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Class:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $student->schoolClass ? $student->schoolClass->name : 'No Class' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Fee Status:</span>
                        <span class="fee-badge fee-{{ $student->fee_status ?? 'pending' }}">
                            {{ ucfirst($student->fee_status ?? 'pending') }}
                        </span>
                    </div>
                    @if($student->parents->count() > 0)
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Parents:</span>
                        <span class="text-sm text-gray-900">{{ $student->parents->count() }} parent(s)</span>
                    </div>
                    @endif
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('students.show', $student) }}" 
                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium text-center transition-colors">
                        View Profile
                    </a>
                    <a href="{{ route('students.edit', $student) }}" 
                       class="text-indigo-600 hover:text-indigo-800 p-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </a>
                    <button onclick="deleteStudent({{ $student->id }})" 
                            class="text-red-600 hover:text-red-800 p-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $students->appends(request()->query())->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedStudents = new Set();

    function switchView(view) {
        const tableView = document.getElementById('tableView');
        const cardsView = document.getElementById('cardsView');
        const tableBtn = document.getElementById('tableViewBtn');
        const cardsBtn = document.getElementById('cardsViewBtn');

        if (view === 'table') {
            tableView.classList.remove('hidden');
            cardsView.classList.add('hidden');
            tableBtn.classList.add('active');
            cardsBtn.classList.remove('active');
        } else {
            tableView.classList.add('hidden');
            cardsView.classList.remove('hidden');
            tableBtn.classList.remove('active');
            cardsBtn.classList.add('active');
        }
        
        // Store preference
        localStorage.setItem('studentViewPreference', view);
    }

    function toggleAllSelection() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.student-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
            if (selectAllCheckbox.checked) {
                selectedStudents.add(checkbox.value);
            } else {
                selectedStudents.delete(checkbox.value);
            }
        });
        
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.student-checkbox:checked');
        const bulkPanel = document.getElementById('bulkActionsPanel');
        const selectedCount = document.getElementById('selectedCount');
        
        selectedStudents.clear();
        checkboxes.forEach(checkbox => selectedStudents.add(checkbox.value));
        
        if (selectedStudents.size > 0) {
            bulkPanel.classList.add('show');
            selectedCount.textContent = `${selectedStudents.size} student${selectedStudents.size > 1 ? 's' : ''} selected`;
        } else {
            bulkPanel.classList.remove('show');
        }
    }

    function clearSelection() {
        selectedStudents.clear();
        document.querySelectorAll('.student-checkbox').forEach(checkbox => checkbox.checked = false);
        document.getElementById('selectAll').checked = false;
        updateBulkActions();
    }

    function bulkAction(action) {
        if (selectedStudents.size === 0) {
            alert('Please select students first');
            return;
        }
        
        const studentIds = Array.from(selectedStudents);
        console.log(`Performing ${action} on students:`, studentIds);
        
        // Implement your bulk action logic here
        switch(action) {
            case 'activate':
                // Handle bulk activation
                break;
            case 'deactivate':
                // Handle bulk deactivation
                break;
            case 'bulk_email':
                // Handle bulk email
                break;
        }
    }

    function exportSelected() {
        if (selectedStudents.size === 0) {
            alert('Please select students to export');
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.students.export-selected") }}';
        form.target = '_blank';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        selectedStudents.forEach(id => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'student_ids[]';
            idInput.value = id;
            form.appendChild(idInput);
        });
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    function exportStudents() {
        // Get current filters
        const searchTerm = document.getElementById('studentSearch')?.value || '';
        const classFilter = document.getElementById('classFilter')?.value || '';
        const statusFilter = document.getElementById('statusFilter')?.value || '';
        const schoolFilter = document.getElementById('schoolFilter')?.value || '';
        
        // Build URL with filters
        const url = new URL('{{ route("admin.students.export") }}', window.location.origin);
        if (searchTerm) url.searchParams.set('search', searchTerm);
        if (classFilter) url.searchParams.set('class_id', classFilter);
        if (statusFilter) url.searchParams.set('status', statusFilter);
        if (schoolFilter) url.searchParams.set('school_id', schoolFilter);
        
        window.open(url.toString(), '_blank');
    }

    function updateSort(sortValue) {
        const [sort, direction] = sortValue.split('-');
        const url = new URL(window.location);
        url.searchParams.set('sort', sort);
        url.searchParams.set('direction', direction);
        window.location.href = url.toString();
    }

    function deleteStudent(studentId) {
        if (confirm('Are you sure you want to delete this student?')) {
            // Implement delete logic
            console.log('Deleting student:', studentId);
        }
    }

    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('studentViewPreference');
        if (savedView === 'cards') {
            switchView('cards');
        }
    });
</script>
@endpush

@endsection 