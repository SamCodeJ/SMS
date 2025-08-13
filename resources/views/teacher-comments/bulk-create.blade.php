@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Bulk Add Teacher Comments</h1>
                <a href="{{ route('teacher-comments.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Comments
                </a>
            </div>

            <!-- Selection Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Select Class & Options</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher-comments.bulk-create') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="academic_term_id" class="form-label">Academic Term *</label>
                            <select name="academic_term_id" id="academic_term_id" class="form-select" required>
                                @foreach($academicTerms as $term)
                                    <option value="{{ $term->id }}" {{ $selectedTerm == $term->id ? 'selected' : '' }}>
                                        {{ $term->name }} ({{ $term->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="comment_type" class="form-label">Comment Type *</label>
                            <select name="comment_type" id="comment_type" class="form-select" required>
                                <option value="subject" {{ $commentType == 'subject' ? 'selected' : '' }}>Subject Comment</option>
                                <option value="class_teacher" {{ $commentType == 'class_teacher' ? 'selected' : '' }}>Class Teacher Comment</option>
                                <option value="head_teacher" {{ $commentType == 'head_teacher' ? 'selected' : '' }}>Head Teacher Comment</option>
                                <option value="general" {{ $commentType == 'general' ? 'selected' : '' }}>General Comment</option>
                            </select>
                        </div>

                        <div class="col-md-3" id="subject-field" style="{{ $commentType !== 'subject' ? 'display: none;' : '' }}">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select name="subject_id" id="subject_id" class="form-select">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ $selectedSubject == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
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

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Load Students
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($students->count() > 0)
                <!-- Bulk Comment Form -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Add Comments for {{ $students->count() }} Students</h5>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="fillAllComments()">
                                <i class="fas fa-copy"></i> Fill All with Template
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="clearAllComments()">
                                <i class="fas fa-eraser"></i> Clear All
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Template Comment -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="template_comment" class="form-label">Template Comment</label>
                                <textarea id="template_comment" class="form-control" rows="2" 
                                          placeholder="Type a template comment to apply to all students..."></textarea>
                                <div class="form-text">Use this template to quickly fill all comment fields below</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('teacher-comments.bulk-store') }}">
                            @csrf
                            <input type="hidden" name="academic_term_id" value="{{ $selectedTerm }}">
                            <input type="hidden" name="comment_type" value="{{ $commentType }}">
                            @if($selectedSubject)
                                <input type="hidden" name="subject_id" value="{{ $selectedSubject }}">
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="20%">Student</th>
                                            <th width="35%">Comment</th>
                                            <th width="20%">Recommendation</th>
                                            <th width="10%">Conduct</th>
                                            <th width="10%">Effort</th>
                                            <th width="5%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $index => $student)
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="comments[{{ $index }}][student_id]" value="{{ $student->id }}">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-2">
                                                            <img src="{{ $student->user->profile_photo_url ?? 'https://via.placeholder.com/40' }}" 
                                                                 alt="{{ $student->user->name }}" 
                                                                 class="rounded-circle" width="40" height="40">
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold">{{ $student->user->name }}</div>
                                                            <small class="text-muted">{{ $student->admission_number }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <textarea name="comments[{{ $index }}][comment]" 
                                                              class="form-control comment-field" 
                                                              rows="3" 
                                                              placeholder="Enter comment for {{ $student->user->name }}..."
                                                              {{ $student->teacherComments->count() > 0 ? 'readonly' : '' }}>{{ old("comments.{$index}.comment") }}</textarea>
                                                    @if($student->teacherComments->count() > 0)
                                                        <small class="text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> Comment already exists
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <textarea name="comments[{{ $index }}][recommendation]" 
                                                              class="form-control" 
                                                              rows="3" 
                                                              placeholder="Recommendations..."
                                                              {{ $student->teacherComments->count() > 0 ? 'readonly' : '' }}>{{ old("comments.{$index}.recommendation") }}</textarea>
                                                </td>
                                                <td>
                                                    <select name="comments[{{ $index }}][conduct_grade]" 
                                                            class="form-select"
                                                            {{ $student->teacherComments->count() > 0 ? 'disabled' : '' }}>
                                                        <option value="">-</option>
                                                        <option value="5" {{ old("comments.{$index}.conduct_grade") == '5' ? 'selected' : '' }}>5</option>
                                                        <option value="4" {{ old("comments.{$index}.conduct_grade") == '4' ? 'selected' : '' }}>4</option>
                                                        <option value="3" {{ old("comments.{$index}.conduct_grade") == '3' ? 'selected' : '' }}>3</option>
                                                        <option value="2" {{ old("comments.{$index}.conduct_grade") == '2' ? 'selected' : '' }}>2</option>
                                                        <option value="1" {{ old("comments.{$index}.conduct_grade") == '1' ? 'selected' : '' }}>1</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="comments[{{ $index }}][effort_grade]" 
                                                            class="form-select"
                                                            {{ $student->teacherComments->count() > 0 ? 'disabled' : '' }}>
                                                        <option value="">-</option>
                                                        <option value="5" {{ old("comments.{$index}.effort_grade") == '5' ? 'selected' : '' }}>5</option>
                                                        <option value="4" {{ old("comments.{$index}.effort_grade") == '4' ? 'selected' : '' }}>4</option>
                                                        <option value="3" {{ old("comments.{$index}.effort_grade") == '3' ? 'selected' : '' }}>3</option>
                                                        <option value="2" {{ old("comments.{$index}.effort_grade") == '2' ? 'selected' : '' }}>2</option>
                                                        <option value="1" {{ old("comments.{$index}.effort_grade") == '1' ? 'selected' : '' }}>1</option>
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    @if($student->teacherComments->count() > 0)
                                                        <i class="fas fa-check text-success" title="Already has comment"></i>
                                                    @else
                                                        <i class="fas fa-plus text-muted" title="Will be added"></i>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save All Comments
                                    </button>
                                    <a href="{{ route('teacher-comments.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                    
                                    <div class="ms-3 d-inline-block">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            Only students without existing comments will be processed
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @elseif($selectedTerm && $selectedClass)
                <!-- No Students Message -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Students Available</h5>
                        <p class="text-muted">
                            No students found in this class for the selected options.
                        </p>
                    </div>
                </div>
            @else
                <!-- Instructions -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-layer-group fa-3x text-primary mb-3"></i>
                        <h5>Bulk Add Teacher Comments</h5>
                        <p class="text-muted">
                            Select an academic term, comment type, and class to add comments for all students in the class.
                        </p>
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
    const commentTypeSelect = document.getElementById('comment_type');
    const subjectField = document.getElementById('subject-field');
    const subjectSelect = document.getElementById('subject_id');
    
    commentTypeSelect.addEventListener('change', function() {
        if (this.value === 'subject') {
            subjectField.style.display = 'block';
            subjectSelect.required = true;
        } else {
            subjectField.style.display = 'none';
            subjectSelect.required = false;
            subjectSelect.value = '';
        }
    });
});

function fillAllComments() {
    const template = document.getElementById('template_comment').value;
    if (!template.trim()) {
        alert('Please enter a template comment first.');
        return;
    }
    
    const commentFields = document.querySelectorAll('.comment-field:not([readonly])');
    commentFields.forEach(field => {
        field.value = template;
    });
}

function clearAllComments() {
    if (confirm('Are you sure you want to clear all comments?')) {
        const commentFields = document.querySelectorAll('.comment-field:not([readonly])');
        commentFields.forEach(field => {
            field.value = '';
        });
        
        // Clear recommendation fields
        const recommendationFields = document.querySelectorAll('textarea[name*="[recommendation]"]:not([readonly])');
        recommendationFields.forEach(field => {
            field.value = '';
        });
        
        // Reset grade selects
        const gradeSelects = document.querySelectorAll('select[name*="[conduct_grade]"]:not([disabled]), select[name*="[effort_grade]"]:not([disabled])');
        gradeSelects.forEach(select => {
            select.value = '';
        });
        
        document.getElementById('template_comment').value = '';
    }
}
</script>
@endpush 