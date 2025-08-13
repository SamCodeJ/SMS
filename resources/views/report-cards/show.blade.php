@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Report Card</h1>
                    <p class="text-muted mb-0">{{ $reportCard->student->user->name }} - {{ $reportCard->academicTerm->name }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    @can('update', $reportCard)
                        <a href="{{ route('report-cards.edit', $reportCard) }}" class="btn btn-outline-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @endcan
                    <a href="{{ route('report-cards.generate-pdf', $reportCard) }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-file-pdf"></i> View PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Card Content -->
    <div class="report-card-container">
        <!-- School Header -->
        <div class="card mb-4">
            <div class="card-body text-center">
                <div class="row align-items-center">
                    <div class="col-2">
                        @if($school && $school->logo_path)
                            <img src="{{ Storage::url($school->logo_path) }}" alt="{{ $school->name }}" class="img-fluid" style="max-height: 80px;">
                        @else
                            <div class="school-logo-placeholder">
                                <i class="fas fa-school fa-3x text-primary"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-8">
                        <h2 class="fw-bold text-primary mb-1">{{ $school->name ?? 'School Name' }}</h2>
                        <p class="text-muted mb-1">{{ $school->address ?? 'School Address' }}</p>
                        <p class="text-muted mb-0">{{ $school->phone ?? 'Phone' }} | {{ $school->email ?? 'Email' }}</p>
                    </div>
                    <div class="col-2">
                        @if($reportCard->student->user->profile_photo_path)
                            <img src="{{ Storage::url($reportCard->student->user->profile_photo_path) }}" 
                                 alt="{{ $reportCard->student->user->name }}" 
                                 class="img-fluid rounded" style="max-height: 80px; max-width: 80px;">
                        @else
                            <div class="student-photo-placeholder border rounded d-flex align-items-center justify-content-center" style="height: 80px; width: 80px; margin: 0 auto;">
                                <i class="fas fa-user fa-2x text-muted"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <hr class="my-3">
                <h3 class="text-center fw-bold">STUDENT REPORT CARD</h3>
            </div>
        </div>

        <!-- Student Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Student Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold">Name:</td>
                                <td>{{ $reportCard->student->user->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Admission Number:</td>
                                <td>{{ $reportCard->student->admission_number }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Class:</td>
                                <td>{{ $reportCard->student->class_name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Roll Number:</td>
                                <td>{{ $reportCard->student->roll_number ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold">Academic Term:</td>
                                <td>{{ $reportCard->academicTerm->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Academic Year:</td>
                                <td>{{ $reportCard->academicTerm->academic_year }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Class Position:</td>
                                <td>{{ $reportCard->formatted_position }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Overall Average:</td>
                                <td>{{ number_format($reportCard->overall_average, 1) }}% ({{ $reportCard->overall_grade }})</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Academic Performance -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Academic Performance</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Subject</th>
                                <th class="text-center">CA Score</th>
                                <th class="text-center">CA Grade</th>
                                <th class="text-center">Exam Score</th>
                                <th class="text-center">Exam Grade</th>
                                <th class="text-center">Total (%)</th>
                                <th class="text-center">Final Grade</th>
                                <th class="text-center">Grade Points</th>
                                <th class="text-center">Status</th>
                                <th>Teacher's Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gradeSummaries as $summary)
                                <tr>
                                    <td class="fw-semibold">{{ $summary->subject->name }}</td>
                                    <td class="text-center">
                                        {{ $summary->continuous_assessment_percentage ? number_format($summary->continuous_assessment_percentage, 1) : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $summary->continuous_assessment_grade ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        {{ $summary->exam_percentage ? number_format($summary->exam_percentage, 1) : '-' }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $summary->exam_grade ?? '-' }}</span>
                                    </td>
                                    <td class="text-center fw-semibold">
                                        {{ number_format($summary->final_percentage, 1) }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $summary->final_grade }}</span>
                                    </td>
                                    <td class="text-center">{{ number_format($summary->grade_points, 1) }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $summary->status === 'pass' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($summary->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(isset($teacherComments['subject']) && $teacherComments['subject']->where('subject_id', $summary->subject_id)->first())
                                            {{ $teacherComments['subject']->where('subject_id', $summary->subject_id)->first()->comment }}
                                        @else
                                            <span class="text-muted">No comment</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">
                                        No academic data available for this term.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($gradeSummaries->count() > 0)
                            <tfoot class="table-secondary">
                                <tr>
                                    <th>Overall Performance</th>
                                    <th colspan="4" class="text-center">Class Average: {{ number_format($reportCard->class_average, 1) }}%</th>
                                    <th class="text-center">{{ number_format($reportCard->overall_average, 1) }}%</th>
                                    <th class="text-center">
                                        <span class="badge bg-success">{{ $reportCard->overall_grade }}</span>
                                    </th>
                                    <th class="text-center">{{ number_format($reportCard->overall_gpa, 2) }}</th>
                                    <th class="text-center">{{ $reportCard->formatted_position }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Attendance & Conduct -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Attendance Record</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-calendar-check fa-2x text-success"></i>
                                </div>
                                <h4 class="text-success">{{ $reportCard->days_present ?? 0 }}</h4>
                                <small class="text-muted">Days Present</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-calendar-times fa-2x text-danger"></i>
                                </div>
                                <h4 class="text-danger">{{ $reportCard->days_absent ?? 0 }}</h4>
                                <small class="text-muted">Days Absent</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-percentage fa-2x text-primary"></i>
                                </div>
                                <h4 class="text-primary">{{ number_format($reportCard->attendance_percentage ?? 0, 1) }}%</h4>
                                <small class="text-muted">Attendance</small>
                            </div>
                        </div>
                        <hr>
                        <p class="text-center mb-0">
                            <small class="text-muted">Out of {{ $reportCard->total_school_days ?? 0 }} school days</small>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Conduct & Effort</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="fas fa-star fa-2x text-warning"></i>
                                </div>
                                <h4>{{ $reportCard->overall_conduct ? number_format($reportCard->overall_conduct, 1) : 'N/A' }}</h4>
                                <small class="text-muted">Conduct (out of 5.0)</small>
                            </div>
                            <div class="col-6">
                                <div class="mb-2">
                                    <i class="fas fa-medal fa-2x text-info"></i>
                                </div>
                                <h4>{{ $reportCard->overall_effort ? number_format($reportCard->overall_effort, 1) : 'N/A' }}</h4>
                                <small class="text-muted">Effort (out of 5.0)</small>
                            </div>
                        </div>
                        <hr>
                        @if($reportCard->achievements)
                            <div class="mb-2">
                                <strong>Achievements:</strong>
                                <p class="text-muted mb-0">{{ $reportCard->achievements }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Teacher Comments -->
        @if(isset($teacherComments) && $teacherComments->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Teacher Comments</h5>
                </div>
                <div class="card-body">
                    @if(isset($teacherComments['class_teacher']) && $teacherComments['class_teacher']->count() > 0)
                        <div class="mb-3">
                            <h6 class="text-primary">Class Teacher's Comment</h6>
                            @foreach($teacherComments['class_teacher'] as $comment)
                                <blockquote class="blockquote">
                                    <p class="mb-1">{{ $comment->comment }}</p>
                                    <footer class="blockquote-footer">
                                        {{ $comment->teacher->user->name }}
                                        @if($comment->recommendation)
                                            <br><strong>Recommendation:</strong> {{ $comment->recommendation }}
                                        @endif
                                    </footer>
                                </blockquote>
                            @endforeach
                        </div>
                    @endif

                    @if(isset($teacherComments['head_teacher']) && $teacherComments['head_teacher']->count() > 0)
                        <div class="mb-3">
                            <h6 class="text-success">Head Teacher's Comment</h6>
                            @foreach($teacherComments['head_teacher'] as $comment)
                                <blockquote class="blockquote">
                                    <p class="mb-1">{{ $comment->comment }}</p>
                                    <footer class="blockquote-footer">
                                        {{ $comment->teacher->user->name }}
                                        @if($comment->recommendation)
                                            <br><strong>Recommendation:</strong> {{ $comment->recommendation }}
                                        @endif
                                    </footer>
                                </blockquote>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Fee Status & Next Term -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header {{ $reportCard->fees_cleared ? 'bg-success' : 'bg-danger' }} text-white">
                        <h5 class="mb-0">Fee Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            @if($reportCard->fees_cleared)
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h5 class="text-success">Fees Cleared</h5>
                                <p class="text-muted">All fees have been paid for this term.</p>
                            @else
                                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                                <h5 class="text-danger">Outstanding Fees</h5>
                                <p class="text-muted">Amount: ₦{{ number_format($reportCard->outstanding_fees, 2) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Next Term Information</h5>
                    </div>
                    <div class="card-body">
                        @if($reportCard->next_term_begins)
                            <p><strong>Next Term Begins:</strong> {{ $reportCard->next_term_begins->format('F j, Y') }}</p>
                        @endif
                        @if($reportCard->next_term_subjects)
                            <p><strong>Subjects for Next Term:</strong></p>
                            <p class="text-muted">{{ $reportCard->next_term_subjects }}</p>
                        @endif
                        @if($reportCard->areas_for_improvement)
                            <p><strong>Areas for Improvement:</strong></p>
                            <p class="text-muted">{{ $reportCard->areas_for_improvement }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Card Footer -->
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="border-top pt-3">
                            <strong>Class Teacher</strong><br>
                            <small class="text-muted">Signature & Date</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="border-top pt-3">
                            <strong>Head Teacher</strong><br>
                            <small class="text-muted">Signature & Date</small>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="border-top pt-3">
                            <strong>Parent/Guardian</strong><br>
                            <small class="text-muted">Signature & Date</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <small class="text-muted">
                        Generated on {{ $reportCard->created_at->format('F j, Y \a\t g:i A') }} by {{ $reportCard->generatedBy->name }}
                        @if($reportCard->template_version)
                            | Template Version: {{ $reportCard->template_version }}
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@if($reportCard->status !== 'distributed')
    <!-- Action Buttons for Workflow -->
    <div class="fixed-bottom bg-white border-top p-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    @can('update', $reportCard)
                        @if($reportCard->status === 'draft')
                            <form method="POST" action="{{ route('report-cards.recalculate', $reportCard) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-warning me-2">
                                    <i class="fas fa-sync"></i> Recalculate Data
                                </button>
                            </form>
                        @endif
                    @endcan

                    @can('review', $reportCard)
                        @if($reportCard->status === 'draft')
                            <button type="button" class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                <i class="fas fa-eye"></i> Mark as Reviewed
                            </button>
                        @endif
                    @endcan

                    @can('approve', $reportCard)
                        @if($reportCard->status === 'reviewed')
                            <form method="POST" action="{{ route('report-cards.approve', $reportCard) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success me-2">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                        @endif
                    @endcan

                    @can('publish', $reportCard)
                        @if($reportCard->status === 'approved')
                            <form method="POST" action="{{ route('report-cards.publish', $reportCard) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-share"></i> Publish & Distribute
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark as Reviewed</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('report-cards.mark-as-reviewed', $reportCard) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="review_notes" class="form-label">Review Notes (Optional)</label>
                            <textarea name="review_notes" id="review_notes" class="form-control" rows="3" 
                                      placeholder="Add any notes about your review..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Mark as Reviewed</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection

@push('styles')
<style>
.report-card-container {
    background: #f8f9fa;
    padding: 20px;
    margin: -15px;
}

.report-card-container .card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

@media print {
    .btn, .fixed-bottom, .card-header {
        display: none !important;
    }
    
    .report-card-container {
        background: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }
}

.school-logo-placeholder,
.student-photo-placeholder {
    background: #f8f9fa;
    border: 2px dashed #dee2e6;
}
</style>
@endpush 