@extends('layouts.app')

@section('title', 'Class Performance Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Class Performance Analytics</h1>
                <div class="d-flex gap-2">
                    <select id="termSelect" class="form-select">
                        @foreach($academic_terms as $term)
                            <option value="{{ $term->id }}" {{ $term_id == $term->id ? 'selected' : '' }}>
                                {{ $term->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" onclick="exportReport()">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Class Info Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>{{ $analytics['class_info']['name'] }} - {{ $analytics['class_info']['section'] }}</h5>
                            <p class="text-muted mb-1">Class Teacher: {{ $analytics['class_info']['teacher'] }}</p>
                            <p class="text-muted mb-0">Total Students: {{ $analytics['class_info']['total_students'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($analytics['overall_performance']['class_average'], 1) }}%</h3>
                                        <small class="text-muted">Class Average</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ number_format($analytics['overall_performance']['passing_rate'], 1) }}%</h3>
                                        <small class="text-muted">Pass Rate</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Performance Overview --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ number_format($analytics['overall_performance']['class_gpa'], 2) }}</div>
                <div class="stats-label">Class GPA</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-number">{{ number_format($analytics['overall_performance']['highest_performer'], 1) }}%</div>
                <div class="stats-label">Highest Score</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['overall_performance']['lowest_performer'], 1) }}%</div>
                <div class="stats-label">Lowest Score</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ count($analytics['at_risk_students'] ?? []) }}</div>
                <div class="stats-label">At-Risk Students</div>
            </div>
        </div>
    </div>

    {{-- Grade Distribution & Performance Trends --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Grade Distribution</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="gradeDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="performanceTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subject Analysis --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Subject Performance Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="subjectAnalysisChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Attendance Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="attendanceStatsChart"></canvas>
                    </div>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-muted">Present</small>
                                <div class="fw-bold">{{ number_format($analytics['attendance_stats']['present_rate'] ?? 0, 1) }}%</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Absent</small>
                                <div class="fw-bold text-danger">{{ number_format($analytics['attendance_stats']['absent_rate'] ?? 0, 1) }}%</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Late</small>
                                <div class="fw-bold text-warning">{{ number_format($analytics['attendance_stats']['late_rate'] ?? 0, 1) }}%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Performers & At-Risk Students --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title text-success">Top Performers</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Student Name</th>
                                    <th>Average</th>
                                    <th>GPA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['top_performers']))
                                    @foreach($analytics['top_performers'] as $index => $student)
                                    <tr>
                                        <td>
                                            @if($index === 0)
                                                <i class="fas fa-trophy text-warning"></i>
                                            @elseif($index === 1)
                                                <i class="fas fa-medal text-secondary"></i>
                                            @elseif($index === 2)
                                                <i class="fas fa-award text-warning"></i>
                                            @else
                                                {{ $index + 1 }}
                                            @endif
                                        </td>
                                        <td>{{ $student['name'] }}</td>
                                        <td>
                                            <span class="badge bg-success">{{ number_format($student['average'], 1) }}%</span>
                                        </td>
                                        <td>{{ number_format($student['gpa'], 2) }}</td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title text-danger">At-Risk Students</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Average</th>
                                    <th>Risk Level</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['at_risk_students']))
                                    @foreach($analytics['at_risk_students'] as $student)
                                    <tr>
                                        <td>{{ $student['name'] }}</td>
                                        <td>
                                            <span class="badge bg-danger">{{ number_format($student['average'], 1) }}%</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $student['risk_level'] === 'high' ? 'danger' : 'warning' }}">
                                                {{ ucfirst($student['risk_level']) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('analytics.student-performance', $student['student_id']) }}" class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Grade Distribution Chart
const gradeDistributionCtx = document.getElementById('gradeDistributionChart').getContext('2d');
new Chart(gradeDistributionCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['grade_distribution']['labels'] ?? ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'F']),
        datasets: [{
            label: 'Number of Students',
            data: @json($analytics['grade_distribution']['data'] ?? []),
            backgroundColor: [
                '#28a745', '#20c997', '#17a2b8', '#6f42c1', 
                '#fd7e14', '#ffc107', '#dc3545', '#6c757d'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Performance Trends Chart
const performanceTrendsCtx = document.getElementById('performanceTrendsChart').getContext('2d');
new Chart(performanceTrendsCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['performance_trends']['labels'] ?? []),
        datasets: [{
            label: 'Class Average (%)',
            data: @json($analytics['performance_trends']['data'] ?? []),
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Subject Analysis Chart
const subjectAnalysisCtx = document.getElementById('subjectAnalysisChart').getContext('2d');
new Chart(subjectAnalysisCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['subject_analysis']['labels'] ?? []),
        datasets: [{
            label: 'Average Score (%)',
            data: @json($analytics['subject_analysis']['averages'] ?? []),
            backgroundColor: '#007bff',
            borderColor: '#0056b3',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Attendance Statistics Chart
const attendanceStatsCtx = document.getElementById('attendanceStatsChart').getContext('2d');
new Chart(attendanceStatsCtx, {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Absent', 'Late', 'Excused'],
        datasets: [{
            data: [
                {{ $analytics['attendance_stats']['present_rate'] ?? 0 }},
                {{ $analytics['attendance_stats']['absent_rate'] ?? 0 }},
                {{ $analytics['attendance_stats']['late_rate'] ?? 0 }},
                {{ $analytics['attendance_stats']['excused_rate'] ?? 0 }}
            ],
            backgroundColor: ['#28a745', '#dc3545', '#ffc107', '#17a2b8']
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

// Term selection handler
document.getElementById('termSelect').addEventListener('change', function() {
    const termId = this.value;
    const classId = {{ $class_id }};
    window.location.href = `{{ route('analytics.class-performance', $class_id) }}?term_id=${termId}`;
});

// Export functionality
function exportReport() {
    const termId = document.getElementById('termSelect')?.value || '';
    const classId = document.getElementById('classSelect')?.value || '';
    
    // Create form data
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('term_id', termId);
    formData.append('class_id', classId);
    
    // Send POST request
    fetch('{{ route("analytics.export.class-performance") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            return response.blob();
        }
        throw new Error('Export failed');
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'class_performance_export_' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    })
    .catch(error => {
        console.error('Export error:', error);
        alert('Export failed. Please try again.');
    });
}
</script>
@endpush

@push('styles')
<style>
.chart-container {
    position: relative;
    height: 300px;
}

.chart-container.large {
    height: 400px;
}

.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    text-align: center;
}

.stats-card.success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.stats-card.warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stats-card.info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stats-number {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stats-label {
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
@endpush 