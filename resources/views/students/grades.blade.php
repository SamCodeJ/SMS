@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    <i class="fas fa-graduation-cap text-indigo-600 mr-2"></i>
                    My Academic Performance
                </h1>
                <p class="text-gray-600">Track your academic progress and performance analytics</p>
            </div>
            <div class="flex gap-3">
                <button class="inline-flex items-center px-4 py-2 border border-blue-300 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" onclick="window.print()">
                    <i class="fas fa-print mr-2"></i> Print Report
                </button>
                <a href="{{ route('student.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                </a>
            </div>
        </div>

            <!-- Achievement Badges -->
            @if(isset($academicInsights) && !empty($academicInsights['strengths']))
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning bg-opacity-10 text-warning">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2"></i>
                        Achievement Badges
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @if(isset($overallAverage) && $overallAverage >= 90)
                            <div class="col-auto">
                                <div class="badge bg-success bg-opacity-20 text-success border border-success p-3">
                                    <i class="fas fa-star fa-2x d-block mb-1"></i>
                                    <small class="fw-bold">Honor Roll</small>
                                </div>
                            </div>
                        @endif
                        @if(isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'improving')
                            <div class="col-auto">
                                <div class="badge bg-info bg-opacity-20 text-info border border-info p-3">
                                    <i class="fas fa-chart-line fa-2x d-block mb-1"></i>
                                    <small class="fw-bold">Most Improved</small>
                                </div>
                            </div>
                        @endif
                        @if(isset($performanceAnalytics) && $performanceAnalytics['consistency_score'] >= 85)
                            <div class="col-auto">
                                <div class="badge bg-primary bg-opacity-20 text-primary border border-primary p-3">
                                    <i class="fas fa-balance-scale fa-2x d-block mb-1"></i>
                                    <small class="fw-bold">Consistent Performer</small>
                                </div>
                            </div>
                        @endif
                        @if(isset($classRanking) && $classRanking['percentile'] >= 90)
                            <div class="col-auto">
                                <div class="badge bg-warning bg-opacity-20 text-warning border border-warning p-3">
                                    <i class="fas fa-medal fa-2x d-block mb-1"></i>
                                    <small class="fw-bold">Top 10%</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Term Filter -->
            @if(isset($academicTerms) && $academicTerms->isNotEmpty())
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="mb-0">Academic Term Filter</h6>
                        </div>
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('student.grades') }}">
                                <div class="input-group">
                                    <select name="academic_term_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">All Terms</option>
                                        @foreach($academicTerms as $term)
                                            <option value="{{ $term->id }}" {{ $selectedTerm == $term->id ? 'selected' : '' }}>
                                                {{ $term->name }} ({{ $term->academic_year }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- No Results Warning -->
            @if($gradeSummaries->isEmpty() && $individualGrades->isEmpty())
            <div class="alert alert-info border-0 shadow-sm">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-info-circle fa-2x text-info"></i>
                    </div>
                    <div class="col">
                        <h5 class="alert-heading mb-1">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No Academic Results Available
                        </h5>
                        <p class="mb-0">
                            Your academic results will appear here once they are published by your teachers and your fees are up to date.
                            Please ensure your school fees are paid to access your complete academic records.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Performance Overview Cards -->
            @if($gradeSummaries->isNotEmpty())
            <div class="row mb-4">
                <!-- Overall Performance Card -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-2">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="mb-1 text-{{ $overallAverage >= 70 ? 'success' : ($overallAverage >= 50 ? 'warning' : 'danger') }}">
                                {{ number_format($overallAverage, 1) }}%
                            </h3>
                            <p class="text-muted mb-0">Overall Average</p>
                            @if(isset($classRanking) && $classRanking['class_average'])
                                <small class="text-muted">
                                    Class Avg: {{ number_format($classRanking['class_average'], 1) }}%
                                </small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- GPA Card -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="display-6 text-info mb-2">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3 class="mb-1 text-info">
                                {{ isset($performanceAnalytics) ? number_format($performanceAnalytics['gpa'], 2) : '0.00' }}
                            </h3>
                            <p class="text-muted mb-0">Current GPA</p>
                            <small class="text-muted">out of 4.0</small>
                        </div>
                    </div>
                </div>

                <!-- Class Ranking Card -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="display-6 text-warning mb-2">
                                <i class="fas fa-medal"></i>
                            </div>
                            <h3 class="mb-1 text-warning">
                                @if(isset($classRanking) && $classRanking['position'])
                                    {{ $classRanking['position'] }}
                                @else
                                    -
                                @endif
                            </h3>
                            <p class="text-muted mb-0">Class Rank</p>
                            @if(isset($classRanking) && $classRanking['total_students'])
                                <small class="text-muted">
                                    out of {{ $classRanking['total_students'] }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Performance Trend Card -->
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="display-6 mb-2 text-{{ isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'improving' ? 'success' : (isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'declining' ? 'danger' : 'secondary') }}">
                                <i class="fas fa-{{ isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'improving' ? 'arrow-up' : (isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'declining' ? 'arrow-down' : 'minus') }}"></i>
                            </div>
                            <h3 class="mb-1 text-{{ isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'improving' ? 'success' : (isset($performanceAnalytics) && $performanceAnalytics['performance_trend'] == 'declining' ? 'danger' : 'secondary') }}">
                                {{ isset($performanceAnalytics) ? ucfirst($performanceAnalytics['performance_trend']) : 'Stable' }}
                            </h3>
                            <p class="text-muted mb-0">Performance Trend</p>
                            @if(isset($performanceAnalytics) && $performanceAnalytics['improvement_rate'])
                                <small class="text-muted">
                                    {{ number_format($performanceAnalytics['improvement_rate'], 1) }}% change
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Analytics Charts -->
            <div class="row mb-4">
                <!-- Performance Trends Chart -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Performance Trends Over Time
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="performanceChart" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Subject Performance Radar Chart -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-radar-chart me-2"></i>
                                Subject Overview
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="subjectRadarChart" height="160"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Study Recommendations -->
            @if(isset($academicInsights) && (!empty($academicInsights['areas_for_improvement']) || !empty($academicInsights['recommendations'])))
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        Study Recommendations & Action Plan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if(!empty($academicInsights['areas_for_improvement']))
                        <div class="col-md-6">
                            <h6 class="text-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>Priority Areas
                            </h6>
                            @foreach($academicInsights['areas_for_improvement'] as $area)
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>{{ $area['subject'] }}</strong> - {{ number_format($area['percentage'], 1) }}%
                                    <br><small>Focus on practice problems and seek teacher guidance</small>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endforeach
                        </div>
                        @endif
                        
                        @if(!empty($academicInsights['recommendations']))
                        <div class="col-md-6">
                            <h6 class="text-info mb-3">
                                <i class="fas fa-compass me-2"></i>Study Tips
                            </h6>
                            @foreach($academicInsights['recommendations'] as $recommendation)
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    {{ $recommendation }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @endif

            <!-- Term-wise Academic Results -->
            @foreach($gradeSummaries as $termId => $termSummaries)
                @php
                    $term = $termSummaries->first()->academicTerm;
                    $feePayment = $feeStatus->get($termId);
                    $termAverage = $termSummaries->avg('final_percentage');
                    $termGPA = $termSummaries->avg('grade_points');
                    $passingSubjects = $termSummaries->where('status', 'pass')->count();
                    $totalSubjects = $termSummaries->count();
                @endphp
                
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-gradient-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    {{ $term->name }} - {{ $term->academic_year }}
                                </h5>
                                <small class="opacity-75">
                                    {{ $term->start_date->format('M d') }} - {{ $term->end_date->format('M d, Y') }}
                                </small>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <!-- Term Statistics -->
                                <div class="text-center">
                                    <div class="h5 mb-0">{{ number_format($termAverage, 1) }}%</div>
                                    <small class="opacity-75">Average</small>
                                </div>
                                <div class="text-center">
                                    <div class="h5 mb-0">{{ number_format($termGPA, 1) }}</div>
                                    <small class="opacity-75">GPA</small>
                                </div>
                                <div class="text-center">
                                    <div class="h5 mb-0">{{ $passingSubjects }}/{{ $totalSubjects }}</div>
                                    <small class="opacity-75">Passed</small>
                                </div>
                                
                                <!-- Fee Status -->
                                @if($feePayment && $feePayment->isFullyPaid())
                                    <span class="badge bg-success bg-opacity-20 text-success border border-success">
                                        <i class="fas fa-check me-1"></i> Fees Paid
                                    </span>
                                @elseif($feePayment)
                                    <span class="badge bg-warning bg-opacity-20 text-warning border border-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Partial Payment
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-20 text-danger border border-danger">
                                        <i class="fas fa-times me-1"></i> Fees Due
                                    </span>
                                @endif
                                
                                <button class="btn btn-light btn-sm" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#term{{ $termId }}" 
                                        aria-expanded="false">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="collapse show" id="term{{ $termId }}">
                        <div class="card-body p-0">
                            <!-- Grade Summary Visualization -->
                            <div class="p-4 bg-light border-bottom">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted mb-3">Grade Distribution</h6>
                                        <canvas id="gradeDistChart{{ $termId }}" height="200"></canvas>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted mb-3">Performance Analysis</h6>
                                        <div class="row">
                                            @php
                                                $aGrades = $termSummaries->where('final_grade', 'A')->count();
                                                $bGrades = $termSummaries->where('final_grade', 'B')->count();
                                                $cGrades = $termSummaries->where('final_grade', 'C')->count();
                                                $dGrades = $termSummaries->where('final_grade', 'D')->count();
                                                $fGrades = $termSummaries->where('final_grade', 'F')->count();
                                            @endphp
                                            <div class="col-6 mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-success">A Grades:</span>
                                                    <strong class="text-success">{{ $aGrades }}</strong>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-success" style="width: {{ $totalSubjects > 0 ? ($aGrades / $totalSubjects) * 100 : 0 }}%"></div>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-info">B Grades:</span>
                                                    <strong class="text-info">{{ $bGrades }}</strong>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-info" style="width: {{ $totalSubjects > 0 ? ($bGrades / $totalSubjects) * 100 : 0 }}%"></div>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-warning">C Grades:</span>
                                                    <strong class="text-warning">{{ $cGrades }}</strong>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-warning" style="width: {{ $totalSubjects > 0 ? ($cGrades / $totalSubjects) * 100 : 0 }}%"></div>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-danger">D/F Grades:</span>
                                                    <strong class="text-danger">{{ $dGrades + $fGrades }}</strong>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-danger" style="width: {{ $totalSubjects > 0 ? (($dGrades + $fGrades) / $totalSubjects) * 100 : 0 }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Detailed Grade Table -->
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="border-0">
                                                <i class="fas fa-book me-2"></i>Subject
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-clipboard-check me-2"></i>CA Score
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-file-alt me-2"></i>Exam Score
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-calculator me-2"></i>Final Score
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-graduation-cap me-2"></i>Grade
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-star me-2"></i>Points
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-check-circle me-2"></i>Status
                                            </th>
                                            <th class="border-0 text-center">
                                                <i class="fas fa-chart-line me-2"></i>Progress
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($termSummaries->sortBy('subject.name') as $summary)
                                        <tr>
                                            <td class="fw-bold">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                                        <i class="fas fa-book fa-sm"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $summary->subject->name }}</div>
                                                        <small class="text-muted">{{ $summary->subject->code ?? 'N/A' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($summary->continuous_assessment_percentage)
                                                    <span class="badge bg-info bg-opacity-20 text-info">
                                                        {{ number_format($summary->continuous_assessment_percentage, 1) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($summary->exam_percentage)
                                                    <span class="badge bg-primary bg-opacity-20 text-primary">
                                                        {{ number_format($summary->exam_percentage, 1) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($summary->final_percentage)
                                                    <span class="fw-bold fs-5 text-{{ $summary->final_percentage >= 70 ? 'success' : ($summary->final_percentage >= 50 ? 'warning' : 'danger') }}">
                                                        {{ number_format($summary->final_percentage, 1) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($summary->final_grade)
                                                    <span class="badge fs-6 bg-{{ $summary->status === 'pass' ? 'success' : 'danger' }} bg-opacity-20 text-{{ $summary->status === 'pass' ? 'success' : 'danger' }} border border-{{ $summary->status === 'pass' ? 'success' : 'danger' }}">
                                                        {{ $summary->final_grade }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($summary->grade_points)
                                                    <span class="badge bg-warning bg-opacity-20 text-warning">
                                                        {{ number_format($summary->grade_points, 1) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ $summary->status === 'pass' ? 'success' : 'danger' }}">
                                                    <i class="fas fa-{{ $summary->status === 'pass' ? 'check' : 'times' }} me-1"></i>
                                                    {{ ucfirst($summary->status) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 8px; width: 60px;">
                                                    <div class="progress-bar bg-{{ $summary->final_percentage >= 70 ? 'success' : ($summary->final_percentage >= 50 ? 'warning' : 'danger') }}" 
                                                         style="width: {{ $summary->final_percentage ?? 0 }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ number_format($summary->final_percentage ?? 0, 0) }}%</small>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Assessment Breakdown -->
                            @if(isset($individualGrades[$termId]) && $individualGrades[$termId]->isNotEmpty())
                            <div class="border-top bg-light">
                                <div class="p-4">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-list-alt me-2"></i>
                                        Individual Assessment Breakdown
                                    </h6>
                                    <div class="accordion" id="assessmentAccordion{{ $termId }}">
                                        @foreach($individualGrades[$termId]->groupBy('subject_id') as $subjectId => $subjectGrades)
                                            @php $subject = $subjectGrades->first()->subject; @endphp
                                            <div class="accordion-item border-0 mb-2">
                                                <h2 class="accordion-header">
                                                    <button class="accordion-button collapsed bg-white border rounded" type="button" 
                                                            data-bs-toggle="collapse" 
                                                            data-bs-target="#subject{{ $subjectId }}term{{ $termId }}"
                                                            aria-expanded="false">
                                                        <i class="fas fa-book text-primary me-2"></i>
                                                        <strong>{{ $subject->name }}</strong>
                                                        <span class="badge bg-primary bg-opacity-20 text-primary ms-2">
                                                            {{ $subjectGrades->count() }} assessments
                                                        </span>
                                                    </button>
                                                </h2>
                                                <div id="subject{{ $subjectId }}term{{ $termId }}" 
                                                     class="accordion-collapse collapse" 
                                                     data-bs-parent="#assessmentAccordion{{ $termId }}">
                                                    <div class="accordion-body bg-white border rounded-bottom">
                                                        <div class="table-responsive">
                                                            <table class="table table-sm">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Assessment Type</th>
                                                                        <th>Date</th>
                                                                        <th>Score</th>
                                                                        <th>Grade</th>
                                                                        <th>Weight</th>
                                                                        <th>Remarks</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($subjectGrades->sortBy('assessment_date') as $grade)
                                                                    <tr>
                                                                        <td>
                                                                            <span class="badge bg-{{ $grade->assessmentType?->is_summative ? 'danger' : 'info' }} bg-opacity-20 text-{{ $grade->assessmentType?->is_summative ? 'danger' : 'info' }}">
                                                                                {{ $grade->assessmentType?->name ?? $grade->assessment_type }}
                                                                            </span>
                                                                        </td>
                                                                        <td>{{ $grade->assessment_date->format('M d, Y') }}</td>
                                                                        <td>
                                                                            <strong>{{ $grade->score }}/{{ $grade->max_score }}</strong>
                                                                            <small class="text-muted">({{ number_format($grade->percentage, 1) }}%)</small>
                                                                        </td>
                                                                        <td>
                                                                            <span class="badge bg-{{ $grade->percentage >= 70 ? 'success' : ($grade->percentage >= 50 ? 'warning' : 'danger') }} bg-opacity-20 text-{{ $grade->percentage >= 70 ? 'success' : ($grade->percentage >= 50 ? 'warning' : 'danger') }}">
                                                                                {{ $grade->percentage >= 90 ? 'A' : ($grade->percentage >= 80 ? 'B' : ($grade->percentage >= 70 ? 'C' : ($grade->percentage >= 60 ? 'D' : 'F'))) }}
                                                                            </span>
                                                                        </td>
                                                                        <td>
                                                                            @if($grade->weight != 1.0)
                                                                                <span class="badge bg-secondary bg-opacity-20 text-secondary">{{ $grade->weight }}x</span>
                                                                            @else
                                                                                <span class="text-muted">1x</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @if($grade->remarks)
                                                                                <small class="text-muted">{{ $grade->remarks }}</small>
                                                                            @else
                                                                                <span class="text-muted">-</span>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($gradeSummaries->isNotEmpty())
    
    // Performance Trends Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    new Chart(performanceCtx, {
        type: 'line',
        data: {
            labels: [
                @foreach($gradeSummaries as $termId => $termSummaries)
                    '{{ $termSummaries->first()->academicTerm->name }}',
                @endforeach
            ],
            datasets: [{
                label: 'Average Score',
                data: [
                    @foreach($gradeSummaries as $termId => $termSummaries)
                        {{ $termSummaries->avg('final_percentage') ?? 0 }},
                    @endforeach
                ],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.1,
                fill: true
            }, {
                label: 'Class Average',
                data: [
                    @foreach($gradeSummaries as $termId => $termSummaries)
                        {{ isset($classRanking) && $classRanking['class_average'] ? $classRanking['class_average'] : 75 }},
                    @endforeach
                ],
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.1)',
                tension: 0.1,
                fill: false,
                borderDash: [5, 5]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Subject Performance Radar Chart
    const subjectRadarCtx = document.getElementById('subjectRadarChart').getContext('2d');
    @php
        $allSubjects = $gradeSummaries->flatten()->groupBy('subject_id');
        $subjectAverages = $allSubjects->map(function($grades) {
            return $grades->avg('final_percentage');
        });
    @endphp
    new Chart(subjectRadarCtx, {
        type: 'radar',
        data: {
            labels: [
                @foreach($allSubjects as $subjectId => $grades)
                    '{{ $grades->first()->subject->name }}',
                @endforeach
            ],
            datasets: [{
                label: 'Subject Performance',
                data: [
                    @foreach($subjectAverages as $average)
                        {{ $average }},
                    @endforeach
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                borderColor: 'rgba(54, 162, 235, 1)',
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(54, 162, 235, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Grade Distribution Charts for each term
    @foreach($gradeSummaries as $termId => $termSummaries)
        @php
            $aGrades = $termSummaries->where('final_grade', 'A')->count();
            $bGrades = $termSummaries->where('final_grade', 'B')->count();
            $cGrades = $termSummaries->where('final_grade', 'C')->count();
            $dGrades = $termSummaries->where('final_grade', 'D')->count();
            $fGrades = $termSummaries->where('final_grade', 'F')->count();
        @endphp
        const gradeDistCtx{{ $termId }} = document.getElementById('gradeDistChart{{ $termId }}').getContext('2d');
        new Chart(gradeDistCtx{{ $termId }}, {
            type: 'doughnut',
            data: {
                labels: ['A', 'B', 'C', 'D', 'F'],
                datasets: [{
                    data: [{{ $aGrades }}, {{ $bGrades }}, {{ $cGrades }}, {{ $dGrades }}, {{ $fGrades }}],
                    backgroundColor: [
                        '#28a745',
                        '#17a2b8',
                        '#ffc107',
                        '#fd7e14',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    @endforeach

    @endif
});

// Removed export functions - not available for students

// Print-specific styles
window.addEventListener('beforeprint', function() {
    document.body.classList.add('print-mode');
});

window.addEventListener('afterprint', function() {
    document.body.classList.remove('print-mode');
});
</script>

<style>
@media print {
    .btn, .dropdown, .collapse, .accordion-button {
        display: none !important;
    }
    .card {
        border: 1px solid #000 !important;
        box-shadow: none !important;
    }
    .text-primary, .text-success, .text-warning, .text-danger {
        color: #000 !important;
    }
    .bg-primary, .bg-success, .bg-warning, .bg-danger {
        background-color: #f8f9fa !important;
    }
}
</style>
@endpush
@endsection 