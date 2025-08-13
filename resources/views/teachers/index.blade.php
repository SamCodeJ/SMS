@extends('layouts.admin')

@section('title', 'Teachers Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Teachers Management</h3>
                    <div class="btn-group">
                        <a href="{{ route('teachers.create') }}" class="btn btn-primary" style="background-color: #2563eb; color: white; border: 1px solid #2563eb;">
                            <i class="fas fa-plus"></i> Add Teacher
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Search and Filter Form -->
                    <form method="GET" action="{{ route('teachers.index') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" 
                                       name="search" 
                                       class="form-control" 
                                       placeholder="Search by name, email, or employee ID"
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="employment_status" class="form-select">
                                    <option value="">All Employment Status</option>
                                    <option value="full_time" {{ request('employment_status') == 'full_time' ? 'selected' : '' }}>
                                        Full Time
                                    </option>
                                    <option value="part_time" {{ request('employment_status') == 'part_time' ? 'selected' : '' }}>
                                        Part Time
                                    </option>
                                    <option value="contract" {{ request('employment_status') == 'contract' ? 'selected' : '' }}>
                                        Contract
                                    </option>
                                    <option value="substitute" {{ request('employment_status') == 'substitute' ? 'selected' : '' }}>
                                        Substitute
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="sort_by" class="form-select">
                                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>
                                        Registration Date
                                    </option>
                                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>
                                        Name
                                    </option>
                                    <option value="employee_id" {{ request('sort_by') == 'employee_id' ? 'selected' : '' }}>
                                        Employee ID
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100" style="background-color: #2563eb; color: white; border: 1px solid #2563eb;">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Results Summary -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-0">
                                Showing {{ $teachers->firstItem() ?? 0 }} to {{ $teachers->lastItem() ?? 0 }} of {{ $teachers->total() }} teachers
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            @if(request()->hasAny(['search', 'employment_status', 'sort_by']))
                                <a href="{{ route('teachers.index') }}" class="btn btn-sm btn-secondary" style="background-color: #4b5563; color: white; border: 1px solid #4b5563;">
                                    <i class="fas fa-times"></i> Clear Filters
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Teachers Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Teacher Details</th>
                                    <th>Employee ID</th>
                                    <th>Subject Specialty</th>
                                    <th>Employment Status</th>
                                    <th>School</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teachers as $teacher)
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-0">{{ $teacher->user->name }}</h6>
                                            <small class="text-muted">{{ $teacher->user->email }}</small>
                                            @if($teacher->phone_number)
                                                <br><small class="text-muted">{{ $teacher->phone_number }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $teacher->employee_id }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $teacher->subject_specialty }}</span>
                                        @if($teacher->department)
                                            <br><small class="text-muted">{{ $teacher->department }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'full_time' => 'success',
                                                'part_time' => 'primary', 
                                                'contract' => 'warning',
                                                'substitute' => 'secondary'
                                            ];
                                            $statusLabels = [
                                                'full_time' => 'Full Time',
                                                'part_time' => 'Part Time',
                                                'contract' => 'Contract', 
                                                'substitute' => 'Substitute'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$teacher->employment_status] ?? 'secondary' }}">
                                            {{ $statusLabels[$teacher->employment_status] ?? ucfirst($teacher->employment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($teacher->school)
                                            <div>
                                                <strong>{{ $teacher->school->name }}</strong>
                                                @if($teacher->school->address)
                                                    <br><small class="text-muted">{{ $teacher->school->address }}</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">No school assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('teachers.show', $teacher) }}" 
                                               class="btn btn-primary" 
                                               style="background-color: #2563eb; color: white; border: 1px solid #2563eb;"
                                               data-tooltip="View teacher details, subjects, classes, and performance metrics">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('teachers.edit', $teacher) }}" 
                                               class="btn btn-secondary"
                                               style="background-color: #4b5563; color: white; border: 1px solid #4b5563;"
                                               data-tooltip="Edit teacher information, contact details, and subject assignments">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <h5>No teachers found</h5>
                                            <p>No teachers match your current filters.</p>
                                            <a href="{{ route('teachers.create') }}" class="btn btn-primary" style="background-color: #2563eb; color: white; border: 1px solid #2563eb;">
                                                Add First Teacher
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $teachers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 