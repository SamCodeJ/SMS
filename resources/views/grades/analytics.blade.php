@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Grade Analytics</h1>
                <a href="{{ route('teacher.grades.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Grades
                </a>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filter Analytics</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('teacher.grades.analytics') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="academic_term_id" class="form-label">Academic Term</label>
                            <select name="academic_term_id" id="academic_term_id" class="form-select">
                                <option value="">All Terms</option>
                                @foreach($academicTerms as $term)
                                    <option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>
                                        {{ $term->name }} ({{ $term->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select name="subject_id" id="subject_id" class="form-select">
                                <option value="">All Subjects</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ $subjectId == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">Apply Filters</button>
                                <a href="{{ route('teacher.grades.analytics') }}" class="btn btn-outline-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Overview Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total Grades</h5>
                                    <h2 class="mb-0">{{ number_format($totalGrades) }}</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clipboard-list fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Published</h5>
                                    <h2 class="mb-0">{{ number_format($publishedGrades) }}</h2>
                                    <small>{{ $totalGrades > 0 ? number_format(($publishedGrades / $totalGrades) * 100, 1) : 0 }}% of total</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-eye fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Average Score</h5>
                                    <h2 class="mb-0">{{ $averageScore ? number_format($averageScore, 1) : '--' }}%</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-{{ $passingRate >= 70 ? 'success' : ($passingRate >= 50 ? 'warning' : 'danger') }} text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Passing Rate</h5>
                                    <h2 class="mb-0">{{ number_format($passingRate, 1) }}%</h2>
                                    <small>≥40% threshold</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-graduation-cap fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Grade Distribution -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Grade Distribution</h5>
                        </div>
                        <div class="card-body">
                            @if($gradeDistribution->count() > 0)
                                <canvas id="gradeDistributionChart" width="400" height="300"></canvas>
                                <div class="table-responsive mt-3">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Grade</th>
                                                <th>Count</th>
                                                <th>Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($gradeDistribution as $grade)
                                            <tr>
                                                <td><strong>{{ $grade->grade_letter }}</strong></td>
                                                <td>{{ $grade->count }}</td>
                                                <td>{{ $totalGrades > 0 ? number_format(($grade->count / $totalGrades) * 100, 1) : 0 }}%</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No grade data available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Assessment Performance -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Assessment Type Performance</h5>
                        </div>
                        <div class="card-body">
                            @if(isset($assessmentPerformance) && $assessmentPerformance->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Assessment</th>
                                                <th>Count</th>
                                                <th>Average</th>
                                                <th>Range</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assessmentPerformance as $assessment)
                                            <tr>
                                                <td><strong>{{ $assessment->name }}</strong></td>
                                                <td>{{ $assessment->total_assessments }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $assessment->average_percentage >= 70 ? 'success' : ($assessment->average_percentage >= 50 ? 'warning' : 'danger') }}">
                                                        {{ number_format($assessment->average_percentage, 1) }}%
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ number_format($assessment->min_percentage, 1) }}% - {{ number_format($assessment->max_percentage, 1) }}%
                                                    </small>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No assessment data available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Top Performers -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Top Performers</h5>
                        </div>
                        <div class="card-body">
                            @if(isset($topPerformers) && $topPerformers->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($topPerformers->take(5) as $index => $performer)
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-warning text-dark me-2">{{ $index + 1 }}</span>
                                                <div>
                                                    <strong>{{ $performer->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $performer->admission_number }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-success">{{ number_format($performer->average_percentage, 1) }}%</span>
                                            <br>
                                            <small class="text-muted">{{ $performer->total_grades }} grades</small>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No performer data available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Students Needing Support -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Students Needing Support</h5>
                        </div>
                        <div class="card-body">
                            @if(isset($bottomPerformers) && $bottomPerformers->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($bottomPerformers->take(5) as $index => $performer)
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-danger me-2">!</span>
                                                <div>
                                                    <strong>{{ $performer->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $performer->admission_number }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger">{{ number_format($performer->average_percentage, 1) }}%</span>
                                            <br>
                                            <small class="text-muted">{{ $performer->total_grades }} grades</small>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-hands-helping fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No data available</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Grade Trends -->
                @if(isset($gradeTrends) && $gradeTrends->count() > 0)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Grade Trends (Last 6 Weeks)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="gradeTrendsChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grade Distribution Chart
    @if($gradeDistribution->count() > 0)
    const gradeCtx = document.getElementById('gradeDistributionChart').getContext('2d');
    new Chart(gradeCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($gradeDistribution->pluck('grade_letter')) !!},
            datasets: [{
                data: {!! json_encode($gradeDistribution->pluck('count')) !!},
                backgroundColor: [
                    '#28a745', // A+
                    '#17a2b8', // A
                    '#20c997', // B+
                    '#6f42c1', // B
                    '#fd7e14', // C+
                    '#ffc107', // C
                    '#dc3545', // D
                    '#6c757d'  // F
                ]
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
    @endif

    // Grade Trends Chart
    @if(isset($gradeTrends) && $gradeTrends->count() > 0)
    const trendsCtx = document.getElementById('gradeTrendsChart').getContext('2d');
    new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($gradeTrends->pluck('date')) !!},
            datasets: [{
                label: 'Average Percentage',
                data: {!! json_encode($gradeTrends->pluck('average_percentage')) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Grade Count',
                data: {!! json_encode($gradeTrends->pluck('grade_count')) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: false,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Percentage'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Count'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
    @endif
});
</script>
@endpush 