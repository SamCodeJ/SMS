@extends('layouts.teacher')

@section('title', 'Attendance Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Attendance Management</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('attendance.bulk-mark') }}" class="btn btn-warning">
                        <i class="fas fa-calendar-plus"></i> Bulk Mark
                    </a>
                    <a href="{{ route('attendance.view') }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View Records
                    </a>
                    <a href="{{ route('analytics.attendance') }}" class="btn btn-primary">
                        <i class="fas fa-chart-bar"></i> Analytics
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('attendance.index') }}" id="filterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="class_id" class="form-label">Class</label>
                                <select id="class_id" name="class_id" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Select Class</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }} {{ $class->section ? '- ' . $class->section : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="subject_id" class="form-label">Subject (Optional)</label>
                                <select id="subject_id" name="subject_id" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">All Day / No Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ $selectedSubjectId == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" id="date" name="date" class="form-control" value="{{ $selectedDate }}" onchange="document.getElementById('filterForm').submit()">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary" onclick="setToday()">Today</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($selectedClassId && count($students) > 0)
    {{-- Attendance Form --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Mark Attendance - {{ $selectedDate }}</h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-success" onclick="markAllPresent()">
                            <i class="fas fa-check-circle"></i> Mark All Present
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="markAllAbsent()">
                            <i class="fas fa-times-circle"></i> Mark All Absent
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form id="attendanceForm" method="POST" action="{{ route('attendance.mark') }}">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $selectedClassId }}">
                        <input type="hidden" name="subject_id" value="{{ $selectedSubjectId }}">
                        <input type="hidden" name="attendance_date" value="{{ $selectedDate }}">
                        
                        {{-- Attendance Settings --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="period_type" class="form-label">Period Type</label>
                                <select id="period_type" name="period_type" class="form-select" onchange="togglePeriodNumber()">
                                    <option value="full_day">Full Day</option>
                                    <option value="period">Specific Period</option>
                                    <option value="morning">Morning Session</option>
                                    <option value="afternoon">Afternoon Session</option>
                                </select>
                            </div>
                            <div class="col-md-3" id="periodNumberDiv" style="display: none;">
                                <label for="period_number" class="form-label">Period Number</label>
                                <select id="period_number" name="period_number" class="form-select">
                                    @for($i = 1; $i <= 8; $i++)
                                        <option value="{{ $i }}">Period {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{-- Students List --}}
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Roll No.</th>
                                        <th>Student Name</th>
                                        <th>Current Status</th>
                                        <th>Status</th>
                                        <th>Arrival Time</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                    @php
                                        $currentAttendance = $attendanceRecords->get($student->id);
                                        $currentStatus = $currentAttendance->status ?? 'present';
                                    @endphp
                                    <tr>
                                        <td>{{ $student->roll_number }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2">
                                                    {{ strtoupper(substr($student->user->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $student->user->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $student->admission_number }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($currentAttendance)
                                                <span class="badge bg-{{ $currentAttendance->status_color }}">
                                                    {{ $currentAttendance->status_label }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">Not Marked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="hidden" name="attendance[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                            <select name="attendance[{{ $loop->index }}][status]" class="form-select form-select-sm attendance-status" data-student="{{ $student->id }}">
                                                <option value="present" {{ $currentStatus === 'present' ? 'selected' : '' }}>Present</option>
                                                <option value="absent" {{ $currentStatus === 'absent' ? 'selected' : '' }}>Absent</option>
                                                <option value="late" {{ $currentStatus === 'late' ? 'selected' : '' }}>Late</option>
                                                <option value="excused" {{ $currentStatus === 'excused' ? 'selected' : '' }}>Excused</option>
                                                <option value="sick" {{ $currentStatus === 'sick' ? 'selected' : '' }}>Sick</option>
                                                <option value="suspended" {{ $currentStatus === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="time" name="attendance[{{ $loop->index }}][arrival_time]" class="form-control form-control-sm" 
                                                   value="{{ $currentAttendance->arrival_time ?? '' }}" id="arrival_{{ $student->id }}">
                                        </td>
                                        <td>
                                            <input type="text" name="attendance[{{ $loop->index }}][notes]" class="form-control form-control-sm" 
                                                   placeholder="Optional notes..." value="{{ $currentAttendance->notes ?? '' }}">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                <small class="text-muted">
                                    Total Students: {{ count($students) }} | 
                                    <span id="presentCount">0</span> Present | 
                                    <span id="absentCount">0</span> Absent
                                </small>
                            </div>
                            <div>
                                <button type="button" class="btn btn-secondary me-2" onclick="resetForm()">Reset</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Attendance
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @elseif($selectedClassId)
    <div class="row">
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                No students found in the selected class.
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                Please select a class to mark attendance.
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    updateCounts();
    
    // Add event listeners to all attendance status selects
    document.querySelectorAll('.attendance-status').forEach(function(select) {
        select.addEventListener('change', function() {
            updateCounts();
            handleStatusChange(this);
        });
    });
});

function setToday() {
    document.getElementById('date').value = new Date().toISOString().split('T')[0];
    document.getElementById('filterForm').submit();
}

function togglePeriodNumber() {
    const periodType = document.getElementById('period_type').value;
    const periodNumberDiv = document.getElementById('periodNumberDiv');
    
    if (periodType === 'period') {
        periodNumberDiv.style.display = 'block';
    } else {
        periodNumberDiv.style.display = 'none';
    }
}

function markAllPresent() {
    document.querySelectorAll('.attendance-status').forEach(function(select) {
        select.value = 'present';
    });
    updateCounts();
}

function markAllAbsent() {
    document.querySelectorAll('.attendance-status').forEach(function(select) {
        select.value = 'absent';
    });
    updateCounts();
}

function resetForm() {
    document.querySelectorAll('.attendance-status').forEach(function(select) {
        select.value = 'present';
    });
    document.querySelectorAll('input[type="time"]').forEach(function(input) {
        input.value = '';
    });
    document.querySelectorAll('input[name*="[notes]"]').forEach(function(input) {
        input.value = '';
    });
    updateCounts();
}

function updateCounts() {
    let presentCount = 0;
    let absentCount = 0;
    
    document.querySelectorAll('.attendance-status').forEach(function(select) {
        if (select.value === 'present') {
            presentCount++;
        } else if (['absent', 'suspended'].includes(select.value)) {
            absentCount++;
        }
    });
    
    document.getElementById('presentCount').textContent = presentCount;
    document.getElementById('absentCount').textContent = absentCount;
}

function handleStatusChange(selectElement) {
    const studentId = selectElement.dataset.student;
    const status = selectElement.value;
    const arrivalTimeInput = document.getElementById('arrival_' + studentId);
    
    // Auto-fill arrival time for late students
    if (status === 'late' && !arrivalTimeInput.value) {
        const now = new Date();
        const timeString = now.toTimeString().slice(0, 5);
        arrivalTimeInput.value = timeString;
    }
    
    // Clear arrival time for absent students
    if (['absent', 'suspended'].includes(status)) {
        arrivalTimeInput.value = '';
    }
}

// Form submission with confirmation
document.getElementById('attendanceForm').addEventListener('submit', function(e) {
    const absentStudents = [];
    document.querySelectorAll('.attendance-status').forEach(function(select, index) {
        if (['absent', 'suspended'].includes(select.value)) {
            const row = select.closest('tr');
            const studentName = row.querySelector('strong').textContent;
            absentStudents.push(studentName);
        }
    });
    
    if (absentStudents.length > 0) {
        const message = `The following students will be marked as absent/suspended:\n\n${absentStudents.join('\n')}\n\nAre you sure you want to continue?`;
        if (!confirm(message)) {
            e.preventDefault();
        }
    }
});
</script>
@endpush

@push('styles')
<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.8rem;
}

.attendance-status {
    min-width: 120px;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.9rem;
}

.form-control-sm, .form-select-sm {
    font-size: 0.85rem;
}

.badge {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .btn-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
}
</style>
@endpush
@endsection 