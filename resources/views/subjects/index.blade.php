@extends('layouts.admin')

@section('title', 'Subject Management')

@push('styles')
<style>
    .subject-card {
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    .subject-card:hover {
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
    .status-draft { background-color: #fef3c7; color: #d97706; }
    .status-archived { background-color: #f3f4f6; color: #6b7280; }
    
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
    
    .credit-badge {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        font-weight: 600;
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
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">Subject Management</h1>
                    <p class="text-lg text-gray-600">Comprehensive academic subject administration and analytics</p>
                </div>
                <div class="flex flex-wrap gap-3 mt-4 lg:mt-0">
                    <a href="{{ route('subjects.create') }}" 
                       class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Add New Subject
                    </a>
                    
                    <button onclick="showBulkAssignModal()" 
                       class="bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Bulk Assign
                    </button>
                    
                    <button onclick="exportSubjects()" 
                       class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Data
                    </button>
                </div>
            </div>

            <!-- Quick Metrics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="metric-card p-6 relative">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Subjects</p>
                            <p class="text-3xl font-bold">{{ $subjects->total() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="metric-card p-6 relative" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Active Subjects</p>
                            <p class="text-3xl font-bold">{{ $subjects->where('status', 'active')->count() }}</p>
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
                            <p class="text-yellow-100 text-sm font-medium">Core Subjects</p>
                            <p class="text-3xl font-bold">{{ $subjects->where('type', 'core')->count() }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <div class="metric-card p-6 relative" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Total Credits</p>
                            <p class="text-3xl font-bold">{{ $subjects->sum('credit_hours') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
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
                    <span id="selectedCount" class="font-semibold mr-3">0 subjects selected</span>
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
                    <button onclick="bulkAction('assign_to_classes')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Assign to Classes
                    </button>
                    <button onclick="exportSelected()" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Export Selected
                    </button>
                </div>
            </div>
        </div>

        <!-- Enhanced Search and Filters -->
        <div class="search-container p-6 mb-8">
            <form method="GET" action="{{ route('subjects.index') }}" class="space-y-6">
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
                                   placeholder="Search by name, code, description, or prerequisites..."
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
                        <a href="{{ route('subjects.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Subject Type</label>
                        <select name="type" id="type" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Types</option>
                            @foreach($types ?? ['core', 'elective', 'practical', 'theory'] as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Statuses</option>
                            @foreach($statuses ?? ['active', 'inactive', 'draft', 'archived'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="credit_hours" class="block text-sm font-medium text-gray-700 mb-1">Credit Hours</label>
                        <select name="credit_hours" id="credit_hours" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Credits</option>
                            <option value="1" {{ request('credit_hours') == '1' ? 'selected' : '' }}>1 Credit</option>
                            <option value="2" {{ request('credit_hours') == '2' ? 'selected' : '' }}>2 Credits</option>
                            <option value="3" {{ request('credit_hours') == '3' ? 'selected' : '' }}>3 Credits</option>
                            <option value="4" {{ request('credit_hours') == '4' ? 'selected' : '' }}>4+ Credits</option>
                        </select>
                    </div>
                    
                    @if(Auth::user()->hasRole('super_admin') && isset($schools) && $schools->count() > 0)
                    <div>
                        <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School</label>
                        <select name="school_id" id="school_id" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Schools</option>
                            @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    
                    <div>
                        <label for="has_classes" class="block text-sm font-medium text-gray-700 mb-1">Assignment</label>
                        <select name="has_classes" id="has_classes" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Subjects</option>
                            <option value="1" {{ request('has_classes') == '1' ? 'selected' : '' }}>Assigned to Classes</option>
                            <option value="0" {{ request('has_classes') == '0' ? 'selected' : '' }}>Unassigned</option>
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
                        <option value="credit_hours-desc" {{ request('sort') == 'credit_hours' && request('direction') == 'desc' ? 'selected' : '' }}>Most Credits</option>
                        <option value="code-asc" {{ request('sort') == 'code' && request('direction') == 'asc' ? 'selected' : '' }}>Subject Code</option>
                    </select>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button onclick="exportSubjects()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center transition-colors">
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
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject Details</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type & Credits</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assignment Status</th>
                            @if(Auth::user()->hasRole('super_admin'))
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">School</th>
                            @endif
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($subjects as $subject)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" 
                                       onchange="updateBulkActions()" 
                                       class="subject-checkbox rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <div class="h-12 w-12 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-lg">
                                            {{ substr($subject->name, 0, 2) }}
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $subject->name }}</div>
                                        @if($subject->code)
                                            <div class="text-sm text-gray-500">Code: {{ $subject->code }}</div>
                                        @endif
                                        @if($subject->description)
                                            <div class="text-xs text-gray-400">{{ Str::limit($subject->description, 50) }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="space-y-1">
                                    <span class="type-badge type-{{ $subject->type }}">
                                        {{ ucfirst(str_replace('_', ' ', $subject->type)) }}
                                    </span>
                                    <div class="credit-badge">
                                        {{ $subject->credit_hours }} {{ $subject->credit_hours == 1 ? 'Credit' : 'Credits' }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $classCount = $subject->classes()->count() ?? 0;
                                @endphp
                                <div class="text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classCount > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $classCount }} {{ $classCount == 1 ? 'Class' : 'Classes' }}
                                    </span>
                                </div>
                                @if($classCount > 0)
                                    <div class="text-xs text-gray-500 mt-1">Actively taught</div>
                                @else
                                    <div class="text-xs text-gray-400 mt-1">Not assigned</div>
                                @endif
                            </td>
                            @if(Auth::user()->hasRole('super_admin'))
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $subject->school->name ?? 'N/A' }}</div>
                                </td>
                            @endif
                            <td class="px-6 py-4">
                                <span class="status-badge status-{{ $subject->status }}">
                                    {{ ucfirst($subject->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('subjects.show', $subject) }}" 
                                       class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('subjects.edit', $subject) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button onclick="deleteSubject({{ $subject->id }}, '{{ $subject->name }}')" 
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
                            <td colspan="{{ Auth::user()->hasRole('super_admin') ? '7' : '6' }}" class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C20.832 18.477 19.246 18 17.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No subjects found</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating your first subject.</p>
                                <div class="mt-6">
                                    <a href="{{ route('subjects.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Add Subject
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
            @foreach($subjects as $subject)
            <div class="subject-card bg-white rounded-xl p-6 shadow-sm">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" 
                               onchange="updateBulkActions()" 
                               class="subject-checkbox rounded border-gray-300 text-blue-600 shadow-sm mr-3">
                        <div class="h-12 w-12 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-lg">
                            {{ substr($subject->name, 0, 2) }}
                        </div>
                    </div>
                    <span class="status-badge status-{{ $subject->status }}">
                        {{ ucfirst($subject->status) }}
                    </span>
                </div>
                
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $subject->name }}</h3>
                    @if($subject->code)
                        <p class="text-sm text-gray-500 mb-2">Code: {{ $subject->code }}</p>
                    @endif
                    @if($subject->description)
                        <p class="text-sm text-gray-600">{{ Str::limit($subject->description, 80) }}</p>
                    @endif
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Type:</span>
                        <span class="type-badge type-{{ $subject->type }}">
                            {{ ucfirst(str_replace('_', ' ', $subject->type)) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Credits:</span>
                        <span class="credit-badge">{{ $subject->credit_hours }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Classes:</span>
                        @php $classCount = $subject->classes()->count() ?? 0; @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classCount > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $classCount }}
                        </span>
                    </div>
                    @if(Auth::user()->hasRole('super_admin') && $subject->school)
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">School:</span>
                        <span class="text-sm text-gray-900">{{ Str::limit($subject->school->name, 20) }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('subjects.show', $subject) }}" 
                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium text-center transition-colors">
                        View Details
                    </a>
                    <a href="{{ route('subjects.edit', $subject) }}" 
                       class="text-indigo-600 hover:text-indigo-800 p-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </a>
                    <button onclick="deleteSubject({{ $subject->id }}, '{{ $subject->name }}')" 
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
        @if($subjects->hasPages())
        <div class="mt-8">
            {{ $subjects->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-2">Confirm Delete</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete the subject <strong id="subjectName"></strong>?
                </p>
                <p class="text-xs text-red-600 mt-2">
                    This action cannot be undone. The subject cannot be deleted if it's assigned to classes or has grades.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="hideDeleteModal()" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-gray-600">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md w-24 hover:bg-red-700">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedSubjects = new Set();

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
        localStorage.setItem('subjectViewPreference', view);
    }

    function toggleAllSelection() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.subject-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
            if (selectAllCheckbox.checked) {
                selectedSubjects.add(checkbox.value);
            } else {
                selectedSubjects.delete(checkbox.value);
            }
        });
        
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.subject-checkbox:checked');
        const bulkPanel = document.getElementById('bulkActionsPanel');
        const selectedCount = document.getElementById('selectedCount');
        
        selectedSubjects.clear();
        checkboxes.forEach(checkbox => selectedSubjects.add(checkbox.value));
        
        if (selectedSubjects.size > 0) {
            bulkPanel.classList.add('show');
            selectedCount.textContent = `${selectedSubjects.size} subject${selectedSubjects.size > 1 ? 's' : ''} selected`;
        } else {
            bulkPanel.classList.remove('show');
        }
    }

    function clearSelection() {
        selectedSubjects.clear();
        document.querySelectorAll('.subject-checkbox').forEach(checkbox => checkbox.checked = false);
        document.getElementById('selectAll').checked = false;
        updateBulkActions();
    }

    function bulkAction(action) {
        if (selectedSubjects.size === 0) {
            alert('Please select subjects first');
            return;
        }
        
        const subjectIds = Array.from(selectedSubjects);
        console.log(`Performing ${action} on subjects:`, subjectIds);
        
        // Implement your bulk action logic here
        switch(action) {
            case 'activate':
                // Handle bulk activation
                break;
            case 'deactivate':
                // Handle bulk deactivation
                break;
            case 'assign_to_classes':
                // Handle bulk class assignment
                break;
        }
    }

    function exportSelected() {
        if (selectedSubjects.size === 0) {
            alert('Please select subjects to export');
            return;
        }
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.subjects.export-selected") }}';
        form.target = '_blank';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        selectedSubjects.forEach(id => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'subject_ids[]';
            idInput.value = id;
            form.appendChild(idInput);
        });
        
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    function exportSubjects() {
        // Get current filters
        const searchTerm = document.getElementById('subjectSearch')?.value || '';
        const schoolFilter = document.getElementById('schoolFilter')?.value || '';
        const statusFilter = document.getElementById('statusFilter')?.value || '';
        const typeFilter = document.getElementById('typeFilter')?.value || '';
        
        // Build URL with filters
        const url = new URL('{{ route("admin.subjects.export") }}', window.location.origin);
        if (searchTerm) url.searchParams.set('search', searchTerm);
        if (schoolFilter) url.searchParams.set('school_id', schoolFilter);
        if (statusFilter) url.searchParams.set('status', statusFilter);
        if (typeFilter) url.searchParams.set('subject_type', typeFilter);
        
        window.open(url.toString(), '_blank');
    }

    function showBulkAssignModal() {
        console.log('Showing bulk assign modal');
        // Implement bulk assignment modal
    }

    function updateSort(sortValue) {
        const [sort, direction] = sortValue.split('-');
        const url = new URL(window.location);
        url.searchParams.set('sort', sort);
        url.searchParams.set('direction', direction);
        window.location.href = url.toString();
    }

    function deleteSubject(subjectId, subjectName) {
        document.getElementById('subjectName').textContent = subjectName;
        document.getElementById('deleteForm').action = `/subjects/${subjectId}`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function hideDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('subjectViewPreference');
        if (savedView === 'cards') {
            switchView('cards');
        }
    });
</script>
@endpush

@endsection 