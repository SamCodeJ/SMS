@extends('layouts.app')

@section('title', 'Student Performance Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Student Performance Analytics</h1>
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

    {{-- Student Info Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>{{ $analytics['student_info']['name'] }}</h5>
                            <p class="text-muted mb-1">Admission Number: {{ $analytics['student_info']['admission_number'] }}</p>
                            <p class="text-muted mb-1">Class: {{ $analytics['student_info']['class'] }}</p>
                            <p class="text-muted mb-0">Roll Number: {{ $analytics['student_info']['roll_number'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($analytics['academic_performance']['overall_percentage'], 1) }}%</h3>
                                        <small class="text-muted">Overall Average</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ number_format($analytics['academic_performance']['overall_gpa'], 2) }}</h3>
                                        <small class="text-muted">GPA</small>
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
                <div class="stats-number">{{ $analytics['class_ranking']['position'] ?? 'N/A' }}</div>
                <div class="stats-label">Class Rank</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-number">{{ $analytics['academic_performance']['subjects_passed'] }}</div>
                <div class="stats-label">Subjects Passed</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['attendance_analysis']['attendance_rate'], 1) }}%</div>
                <div class="stats-label">Attendance Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ $analytics['academic_performance']['total_assessments'] }}</div>
                <div class="stats-label">Total Assessments</div>
            </div>
        </div>
    </div>

    {{-- Performance Trends --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="performanceTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Subject Performance</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="subjectPerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance Analysis --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Attendance Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-muted">Present Days</small>
                                <div class="fw-bold">{{ $analytics['attendance_analysis']['present_days'] }}</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Absent Days</small>
                                <div class="fw-bold text-danger">{{ $analytics['attendance_analysis']['absent_days'] }}</div>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">Late Days</small>
                                <div class="fw-bold text-warning">{{ $analytics['attendance_analysis']['late_days'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Predictive Analytics</h5>
                </div>
                <div class="card-body">
                    <div class="prediction-card">
                        <div class="prediction-header">
                            <h6>Performance Prediction</h6>
                            <span class="badge bg-{{ $analytics['performance_prediction']['trend'] === 'improving' ? 'success' : ($analytics['performance_prediction']['trend'] === 'declining' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($analytics['performance_prediction']['trend']) }}
                            </span>
                        </div>
                        <div class="prediction-body">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Predicted GPA</small>
                                    <div class="fw-bold">{{ $analytics['performance_prediction']['predicted_gpa'] }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Confidence</small>
                                    <div class="fw-bold">{{ $analytics['performance_prediction']['confidence'] }}%</div>
                                </div>
                            </div>
                            <div class="progress mt-2">
                                <div class="progress-bar" role="progressbar" style="width: {{ $analytics['performance_prediction']['confidence'] }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Subject Performance --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detailed Subject Performance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Current Grade</th>
                                    <th>Assessments</th>
                                    <th>Trend</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['subject_performance']))
                                    @foreach($analytics['subject_performance'] as $subject)
                                    <tr>
                                        <td>{{ $subject['subject_name'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $subject['current_grade'] >= 80 ? 'success' : ($subject['current_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($subject['current_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>{{ $subject['total_assessments'] }}</td>
                                        <td>
                                            <i class="fas fa-{{ $subject['trend'] === 'improving' ? 'arrow-up text-success' : ($subject['trend'] === 'declining' ? 'arrow-down text-danger' : 'minus text-secondary') }}"></i>
                                            {{ ucfirst($subject['trend']) }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $subject['status'] === 'excellent' ? 'success' : ($subject['status'] === 'good' ? 'primary' : ($subject['status'] === 'average' ? 'warning' : 'danger')) }}">
                                                {{ ucfirst($subject['status']) }}
                                            </span>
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
// Performance Trends Chart
const performanceTrendsCtx = document.getElementById('performanceTrendsChart').getContext('2d');
new Chart(performanceTrendsCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['grade_trends']['labels'] ?? []),
        datasets: [{
            label: 'Performance (%)',
            data: @json($analytics['grade_trends']['data'] ?? []),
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
        plugins: {
            title: {
                display: true,
                text: 'Academic Performance Over Time'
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

// Subject Performance Chart
const subjectPerformanceCtx = document.getElementById('subjectPerformanceChart').getContext('2d');
new Chart(subjectPerformanceCtx, {
    type: 'radar',
    data: {
        labels: @json($analytics['subject_performance'] ? array_column($analytics['subject_performance'], 'subject_name') : []),
        datasets: [{
            label: 'Current Performance',
            data: @json($analytics['subject_performance'] ? array_column($analytics['subject_performance'], 'current_grade') : []),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.2)',
            borderWidth: 2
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
        }
    }
});

// Attendance Chart
const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
new Chart(attendanceCtx, {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Absent', 'Late', 'Excused'],
        datasets: [{
            data: [
                {{ $analytics['attendance_analysis']['present_days'] }},
                {{ $analytics['attendance_analysis']['absent_days'] }},
                {{ $analytics['attendance_analysis']['late_days'] }},
                {{ $analytics['attendance_analysis']['excused_days'] }}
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
    const studentId = {{ $student_id }};
    window.location.href = `{{ route('analytics.student-performance', $student_id) }}?term_id=${termId}`;
});

// Export functionality
function exportReport() {
    const termId = document.getElementById('termSelect')?.value || '';
    const studentId = document.getElementById('studentSelect')?.value || '';
    
    // Create form data
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('term_id', termId);
    formData.append('student_id', studentId);
    
    // Send POST request
    fetch('{{ route("analytics.export.student-performance") }}', {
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
        a.download = 'student_performance_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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

.prediction-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
}

.prediction-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.prediction-body {
    margin-top: 10px;
}
</style>
@endpush 