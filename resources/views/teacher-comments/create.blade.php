@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Add Teacher Comment</h1>
                <a href="{{ route('teacher-comments.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Comments
                </a>
            </div>

            <!-- Selection Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Select Student & Options</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher-comments.create') }}" class="row g-3">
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
                <!-- Comment Form -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add Comment for Student</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('teacher-comments.store') }}">
                            @csrf
                            <input type="hidden" name="academic_term_id" value="{{ $selectedTerm }}">
                            <input type="hidden" name="comment_type" value="{{ $commentType }}">
                            @if($selectedSubject)
                                <input type="hidden" name="subject_id" value="{{ $selectedSubject }}">
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="student_id" class="form-label">Student *</label>
                                        <select name="student_id" id="student_id" class="form-select" required>
                                            <option value="">Select Student</option>
                                            @foreach($students as $student)
                                                <option value="{{ $student->id }}">
                                                    {{ $student->user->name }} ({{ $student->admission_number }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="comment" class="form-label">Comment *</label>
                                        <textarea name="comment" id="comment" class="form-control" rows="4" 
                                                  placeholder="Enter your comment about the student..." required>{{ old('comment') }}</textarea>
                                        <div class="form-text">Maximum 1000 characters</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="recommendation" class="form-label">Recommendation</label>
                                        <textarea name="recommendation" id="recommendation" class="form-control" rows="3" 
                                                  placeholder="Any recommendations for improvement...">{{ old('recommendation') }}</textarea>
                                        <div class="form-text">Maximum 500 characters</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="conduct_grade" class="form-label">Conduct Grade</label>
                                        <select name="conduct_grade" id="conduct_grade" class="form-select">
                                            <option value="">Select Grade</option>
                                            <option value="5" {{ old('conduct_grade') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                            <option value="4" {{ old('conduct_grade') == '4' ? 'selected' : '' }}>4 - Good</option>
                                            <option value="3" {{ old('conduct_grade') == '3' ? 'selected' : '' }}>3 - Satisfactory</option>
                                            <option value="2" {{ old('conduct_grade') == '2' ? 'selected' : '' }}>2 - Needs Improvement</option>
                                            <option value="1" {{ old('conduct_grade') == '1' ? 'selected' : '' }}>1 - Unsatisfactory</option>
                                        </select>
                                        <div class="form-text">Rate student's conduct out of 5</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="effort_grade" class="form-label">Effort Grade</label>
                                        <select name="effort_grade" id="effort_grade" class="form-select">
                                            <option value="">Select Grade</option>
                                            <option value="5" {{ old('effort_grade') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                            <option value="4" {{ old('effort_grade') == '4' ? 'selected' : '' }}>4 - Good</option>
                                            <option value="3" {{ old('effort_grade') == '3' ? 'selected' : '' }}>3 - Satisfactory</option>
                                            <option value="2" {{ old('effort_grade') == '2' ? 'selected' : '' }}>2 - Needs Improvement</option>
                                            <option value="1" {{ old('effort_grade') == '1' ? 'selected' : '' }}>1 - Unsatisfactory</option>
                                        </select>
                                        <div class="form-text">Rate student's effort out of 5</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="attendance_rating" class="form-label">Attendance Rating</label>
                                        <select name="attendance_rating" id="attendance_rating" class="form-select">
                                            <option value="">Select Rating</option>
                                            <option value="excellent" {{ old('attendance_rating') == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                            <option value="good" {{ old('attendance_rating') == 'good' ? 'selected' : '' }}>Good</option>
                                            <option value="satisfactory" {{ old('attendance_rating') == 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                            <option value="needs_improvement" {{ old('attendance_rating') == 'needs_improvement' ? 'selected' : '' }}>Needs Improvement</option>
                                        </select>
                                        <div class="form-text">Rate student's attendance</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Comment
                                    </button>
                                    <a href="{{ route('teacher-comments.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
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
                        <i class="fas fa-comment-dots fa-3x text-primary mb-3"></i>
                        <h5>Add Teacher Comments</h5>
                        <p class="text-muted">
                            Select an academic term, comment type, and class to add comments for students.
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
</script>
@endpush 