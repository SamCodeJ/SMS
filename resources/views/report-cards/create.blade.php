@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Generate Report Card</h1>
                <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Report Cards
                </a>
            </div>

            <!-- Selection Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Select Students</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('report-cards.create') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="academic_term_id" class="form-label">Academic Term *</label>
                            <select name="academic_term_id" id="academic_term_id" class="form-select" required>
                                @foreach($academicTerms as $term)
                                    <option value="{{ $term->id }}" {{ $selectedTerm == $term->id ? 'selected' : '' }}>
                                        {{ $term->name }} ({{ $term->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="class_id" class="form-label">Class *</label>
                            <select name="class_id" id="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="submit" class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Load Students
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($students->count() > 0)
                <!-- Students List -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Students Available for Report Card Generation</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">
                                Select All
                            </label>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="50">Select</th>
                                        <th>Student</th>
                                        <th>Admission No.</th>
                                        <th>Roll No.</th>
                                        <th>Grades Available</th>
                                        <th>Fee Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $student)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input student-checkbox" 
                                                       value="{{ $student->id }}" data-student-name="{{ $student->user->name }}">
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $student->user->profile_photo_url ?? 'https://via.placeholder.com/40' }}" 
                                                             alt="{{ $student->user->name }}" 
                                                             class="rounded-circle" width="40" height="40">
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $student->user->name }}</div>
                                                        <small class="text-muted">{{ $student->user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $student->admission_number }}</td>
                                            <td>{{ $student->roll_number ?? 'N/A' }}</td>
                                            <td>
                                                @php
                                                    $gradeCount = \App\Models\GradeSummary::where('student_id', $student->id)
                                                        ->where('academic_term_id', $selectedTerm)
                                                        ->where('is_published', true)
                                                        ->count();
                                                @endphp
                                                <span class="badge {{ $gradeCount > 0 ? 'bg-success' : 'bg-warning' }}">
                                                    {{ $gradeCount }} Subject{{ $gradeCount !== 1 ? 's' : '' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($student->feePayments->where('academic_term_id', $selectedTerm)->where('status', 'paid')->count() > 0)
                                                    <span class="badge bg-success">Paid</span>
                                                @else
                                                    <span class="badge bg-danger">Outstanding</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('report-cards.store') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="academic_term_id" value="{{ $selectedTerm }}">
                                                    <input type="hidden" name="template_version" value="v1.0">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-plus"></i> Generate
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p class="mb-0 text-muted">{{ $students->count() }} students available</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="button" class="btn btn-success" onclick="generateSelectedReports()">
                                    <i class="fas fa-cog"></i> Generate Selected Report Cards
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Template Options -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Report Card Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="template_version" class="form-label">Template Version</label>
                                <select id="template_version" class="form-select">
                                    <option value="v1.0">Version 1.0 - Standard Layout</option>
                                    <option value="v2.0">Version 2.0 - Detailed Analysis</option>
                                </select>
                                <small class="text-muted">Choose the report card layout style</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Additional Options</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="include_photos" checked>
                                    <label class="form-check-label" for="include_photos">
                                        Include student photos
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="include_branding" checked>
                                    <label class="form-check-label" for="include_branding">
                                        Include school branding
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($selectedTerm && $selectedClass)
                <!-- No Students Message -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Students Available</h5>
                        <p class="text-muted">
                            All students in this class already have report cards for the selected term,<br>
                            or there are no students enrolled in this class.
                        </p>
                        <a href="{{ route('report-cards.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Back to Report Cards
                        </a>
                    </div>
                </div>
            @else
                <!-- Instructions -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h5>Generate Student Report Cards</h5>
                        <p class="text-muted">
                            Select an academic term and class to view available students for report card generation.
                        </p>
                        <div class="mt-4">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item border-0">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Ensure grades are published for the term
                                        </div>
                                        <div class="list-group-item border-0">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Verify teacher comments are approved
                                        </div>
                                        <div class="list-group-item border-0">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Check fee payment status if required
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle select all checkbox
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.student-checkbox');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    
    // Update select all when individual checkboxes change
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            const noneChecked = Array.from(checkboxes).every(cb => !cb.checked);
            
            if (selectAll) {
                selectAll.checked = allChecked;
                selectAll.indeterminate = !allChecked && !noneChecked;
            }
        });
    });
});

function generateSelectedReports() {
    const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one student.');
        return;
    }
    
    const templateVersion = document.getElementById('template_version').value;
    const academicTermId = {{ $selectedTerm ?? 'null' }};
    
    if (!academicTermId) {
        alert('Please select an academic term first.');
        return;
    }
    
    const studentIds = Array.from(checkedBoxes).map(cb => cb.value);
    const studentNames = Array.from(checkedBoxes).map(cb => cb.dataset.studentName);
    
    if (confirm(`Generate report cards for ${studentIds.length} selected students?\n\nStudents: ${studentNames.join(', ')}`)) {
        // Show loading message
        const button = event.target;
        const originalText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
        
        // Generate report cards sequentially
        generateReportCardsSequentially(studentIds, academicTermId, templateVersion, 0, button, originalText);
    }
}

function generateReportCardsSequentially(studentIds, academicTermId, templateVersion, index, button, originalText) {
    if (index >= studentIds.length) {
        // All done
        button.disabled = false;
        button.innerHTML = originalText;
        alert(`Successfully generated ${studentIds.length} report cards!`);
        location.reload();
        return;
    }
    
    const formData = new FormData();
    formData.append('student_id', studentIds[index]);
    formData.append('academic_term_id', academicTermId);
    formData.append('template_version', templateVersion);
    formData.append('_token', '{{ csrf_token() }}');
    
    fetch('{{ route("report-cards.store") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // Continue with next student
        generateReportCardsSequentially(studentIds, academicTermId, templateVersion, index + 1, button, originalText);
    })
    .catch(error => {
        console.error('Error generating report card for student', studentIds[index], ':', error);
        // Continue with next student even if this one fails
        generateReportCardsSequentially(studentIds, academicTermId, templateVersion, index + 1, button, originalText);
    });
}
</script>
@endpush 