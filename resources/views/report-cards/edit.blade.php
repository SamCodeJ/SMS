@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Edit Report Card</h1>
                <div class="btn-group">
                    <a href="{{ route('report-cards.show', $reportCard) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-eye"></i> View Report
                    </a>
                    <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Reports
                    </a>
                </div>
            </div>

            <!-- Report Card Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Report Card Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold">Student:</td>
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
                                    <td class="fw-semibold">Academic Term:</td>
                                    <td>{{ $reportCard->academicTerm->name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold">Overall Average:</td>
                                    <td>{{ number_format($reportCard->overall_average, 1) }}% ({{ $reportCard->overall_grade }})</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Class Position:</td>
                                    <td>{{ $reportCard->formatted_position }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Status:</td>
                                    <td>
                                        <span class="badge {{ $reportCard->status_badge_class }}">
                                            {{ ucfirst($reportCard->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Generated:</td>
                                    <td>{{ $reportCard->created_at->format('M d, Y') }} by {{ $reportCard->generatedBy->name }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Additional Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('report-cards.update', $reportCard) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="achievements" class="form-label">Achievements & Awards</label>
                                    <textarea name="achievements" id="achievements" class="form-control" rows="4" 
                                              placeholder="List any achievements, awards, or recognitions...">{{ old('achievements', $reportCard->achievements) }}</textarea>
                                    <div class="form-text">Highlight positive accomplishments and recognitions</div>
                                    @error('achievements')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="areas_for_improvement" class="form-label">Areas for Improvement</label>
                                    <textarea name="areas_for_improvement" id="areas_for_improvement" class="form-control" rows="4" 
                                              placeholder="Identify areas where the student can improve...">{{ old('areas_for_improvement', $reportCard->areas_for_improvement) }}</textarea>
                                    <div class="form-text">Constructive feedback for student development</div>
                                    @error('areas_for_improvement')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="next_term_begins" class="form-label">Next Term Begins</label>
                                    <input type="date" name="next_term_begins" id="next_term_begins" class="form-control" 
                                           value="{{ old('next_term_begins', $reportCard->next_term_begins?->format('Y-m-d')) }}">
                                    <div class="form-text">When does the next academic term start?</div>
                                    @error('next_term_begins')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="next_term_subjects" class="form-label">Next Term Subjects</label>
                                    <textarea name="next_term_subjects" id="next_term_subjects" class="form-control" rows="4" 
                                              placeholder="List subjects for the next term...">{{ old('next_term_subjects', $reportCard->next_term_subjects) }}</textarea>
                                    <div class="form-text">Subjects the student will take next term</div>
                                    @error('next_term_subjects')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Current Academic Data Summary -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2">Current Academic Data (Read Only)</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-primary">{{ number_format($reportCard->overall_average, 1) }}%</h5>
                                        <small class="text-muted">Overall Average</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-success">{{ $reportCard->overall_grade }}</h5>
                                        <small class="text-muted">Overall Grade</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-info">{{ number_format($reportCard->overall_gpa, 2) }}</h5>
                                        <small class="text-muted">GPA</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="text-warning">{{ $reportCard->class_position ?? 'N/A' }}</h5>
                                        <small class="text-muted">Position</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Report Card
                                        </button>
                                        <a href="{{ route('report-cards.show', $reportCard) }}" class="btn btn-secondary">
                                            Cancel
                                        </a>
                                    </div>
                                    <div>
                                        <form method="POST" action="{{ route('report-cards.recalculate', $reportCard) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning" 
                                                    onclick="return confirm('This will recalculate all academic data. Continue?')">
                                                <i class="fas fa-sync"></i> Recalculate Data
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Fee Status Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Fee Status & Additional Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Fee Status</h6>
                            <div class="d-flex align-items-center">
                                @if($reportCard->fees_cleared)
                                    <span class="badge bg-success me-2">Fees Cleared</span>
                                    <small class="text-muted">All fees have been paid</small>
                                @else
                                    <span class="badge bg-danger me-2">Outstanding Fees</span>
                                    <small class="text-muted">Balance: ₦{{ number_format($reportCard->outstanding_fees, 2) }}</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Attendance Summary</h6>
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="text-success">{{ $reportCard->days_present ?? 0 }}</div>
                                    <small class="text-muted">Present</small>
                                </div>
                                <div class="col-4">
                                    <div class="text-danger">{{ $reportCard->days_absent ?? 0 }}</div>
                                    <small class="text-muted">Absent</small>
                                </div>
                                <div class="col-4">
                                    <div class="text-primary">{{ number_format($reportCard->attendance_percentage ?? 0, 1) }}%</div>
                                    <small class="text-muted">Rate</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.card.bg-light {
    border: 1px solid #dee2e6;
}

.card.bg-light .card-body {
    padding: 1rem;
}

.card.bg-light h5 {
    margin-bottom: 0.25rem;
    font-size: 1.25rem;
    font-weight: 600;
}
</style>
@endpush 