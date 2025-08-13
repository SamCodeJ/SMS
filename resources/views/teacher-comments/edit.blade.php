@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Edit Teacher Comment</h1>
                <a href="{{ route('teacher-comments.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Comments
                </a>
            </div>

            <!-- Comment Details -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Comment Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold">Student:</td>
                                    <td>{{ $teacherComment->student->user->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Admission Number:</td>
                                    <td>{{ $teacherComment->student->admission_number }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Academic Term:</td>
                                    <td>{{ $teacherComment->academicTerm->name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold">Comment Type:</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucwords(str_replace('_', ' ', $teacherComment->comment_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Subject:</td>
                                    <td>
                                        @if($teacherComment->subject)
                                            {{ $teacherComment->subject->name }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Status:</td>
                                    <td>
                                        @if($teacherComment->approved)
                                            <span class="badge bg-success">Approved</span>
                                            @if($teacherComment->approvedBy)
                                                <small class="text-muted d-block">by {{ $teacherComment->approvedBy->name }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Pending Approval</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Comment</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('teacher-comments.update', $teacherComment) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment *</label>
                                    <textarea name="comment" id="comment" class="form-control" rows="5" 
                                              placeholder="Enter your comment about the student..." required>{{ old('comment', $teacherComment->comment) }}</textarea>
                                    <div class="form-text">Maximum 1000 characters</div>
                                    @error('comment')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="recommendation" class="form-label">Recommendation</label>
                                    <textarea name="recommendation" id="recommendation" class="form-control" rows="3" 
                                              placeholder="Any recommendations for improvement...">{{ old('recommendation', $teacherComment->recommendation) }}</textarea>
                                    <div class="form-text">Maximum 500 characters</div>
                                    @error('recommendation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="conduct_grade" class="form-label">Conduct Grade</label>
                                    <select name="conduct_grade" id="conduct_grade" class="form-select">
                                        <option value="">Select Grade</option>
                                        <option value="5" {{ old('conduct_grade', $teacherComment->conduct_grade) == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                        <option value="4" {{ old('conduct_grade', $teacherComment->conduct_grade) == '4' ? 'selected' : '' }}>4 - Good</option>
                                        <option value="3" {{ old('conduct_grade', $teacherComment->conduct_grade) == '3' ? 'selected' : '' }}>3 - Satisfactory</option>
                                        <option value="2" {{ old('conduct_grade', $teacherComment->conduct_grade) == '2' ? 'selected' : '' }}>2 - Needs Improvement</option>
                                        <option value="1" {{ old('conduct_grade', $teacherComment->conduct_grade) == '1' ? 'selected' : '' }}>1 - Unsatisfactory</option>
                                    </select>
                                    <div class="form-text">Rate student's conduct out of 5</div>
                                    @error('conduct_grade')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="effort_grade" class="form-label">Effort Grade</label>
                                    <select name="effort_grade" id="effort_grade" class="form-select">
                                        <option value="">Select Grade</option>
                                        <option value="5" {{ old('effort_grade', $teacherComment->effort_grade) == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                        <option value="4" {{ old('effort_grade', $teacherComment->effort_grade) == '4' ? 'selected' : '' }}>4 - Good</option>
                                        <option value="3" {{ old('effort_grade', $teacherComment->effort_grade) == '3' ? 'selected' : '' }}>3 - Satisfactory</option>
                                        <option value="2" {{ old('effort_grade', $teacherComment->effort_grade) == '2' ? 'selected' : '' }}>2 - Needs Improvement</option>
                                        <option value="1" {{ old('effort_grade', $teacherComment->effort_grade) == '1' ? 'selected' : '' }}>1 - Unsatisfactory</option>
                                    </select>
                                    <div class="form-text">Rate student's effort out of 5</div>
                                    @error('effort_grade')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="attendance_rating" class="form-label">Attendance Rating</label>
                                    <select name="attendance_rating" id="attendance_rating" class="form-select">
                                        <option value="">Select Rating</option>
                                        <option value="excellent" {{ old('attendance_rating', $teacherComment->attendance_rating) == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                        <option value="good" {{ old('attendance_rating', $teacherComment->attendance_rating) == 'good' ? 'selected' : '' }}>Good</option>
                                        <option value="satisfactory" {{ old('attendance_rating', $teacherComment->attendance_rating) == 'satisfactory' ? 'selected' : '' }}>Satisfactory</option>
                                        <option value="needs_improvement" {{ old('attendance_rating', $teacherComment->attendance_rating) == 'needs_improvement' ? 'selected' : '' }}>Needs Improvement</option>
                                    </select>
                                    <div class="form-text">Rate student's attendance</div>
                                    @error('attendance_rating')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Comment
                                </button>
                                <a href="{{ route('teacher-comments.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                
                                @if(!$teacherComment->approved)
                                    <div class="btn-group ms-3">
                                        <form method="POST" action="{{ route('teacher-comments.approve', $teacherComment) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-check"></i> Approve Comment
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="btn-group ms-3">
                                        <form method="POST" action="{{ route('teacher-comments.unapprove', $teacherComment) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning">
                                                <i class="fas fa-times"></i> Remove Approval
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Comment History -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Comment History</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Comment Created</h6>
                                <p class="timeline-text">{{ $teacherComment->created_at->format('F j, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                        
                        @if($teacherComment->updated_at != $teacherComment->created_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Comment Updated</h6>
                                    <p class="timeline-text">{{ $teacherComment->updated_at->format('F j, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        @if($teacherComment->approved && $teacherComment->approved_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Comment Approved</h6>
                                    <p class="timeline-text">
                                        {{ $teacherComment->approved_at->format('F j, Y \a\t g:i A') }}
                                        @if($teacherComment->approvedBy)
                                            by {{ $teacherComment->approvedBy->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
    margin-bottom: 20px;
}

.timeline-item:before {
    content: '';
    position: absolute;
    left: 8px;
    top: 25px;
    height: calc(100% + 20px);
    width: 2px;
    background: #dee2e6;
}

.timeline-item:last-child:before {
    display: none;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    padding-left: 10px;
}

.timeline-title {
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 600;
}

.timeline-text {
    margin-bottom: 0;
    font-size: 13px;
    color: #6c757d;
}
</style>
@endpush 