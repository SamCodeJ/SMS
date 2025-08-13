@extends('layouts.teacher')

@section('title', 'Teacher Performance Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Teacher Performance Analytics</h1>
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

    {{-- Teacher Info Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>{{ $analytics['teacher_info']['name'] }}</h5>
                            <p class="text-muted mb-1">Employee ID: {{ $analytics['teacher_info']['employee_id'] }}</p>
                            <p class="text-muted mb-1">Subjects: {{ implode(', ', $analytics['teacher_info']['subjects']) }}</p>
                            <p class="text-muted mb-0">Classes: {{ implode(', ', $analytics['teacher_info']['classes']) }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($analytics['student_performance']['average_grade'], 1) }}%</h3>
                                        <small class="text-muted">Average Grade</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ number_format($analytics['student_performance']['passing_rate'], 1) }}%</h3>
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
                <div class="stats-number">{{ $analytics['student_performance']['total_students_taught'] }}</div>
                <div class="stats-label">Students Taught</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-number">{{ $analytics['student_performance']['total_assessments'] }}</div>
                <div class="stats-label">Assessments Given</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['student_performance']['improvement_rate'], 1) }}%</div>
                <div class="stats-label">Improvement Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ number_format($analytics['student_performance']['class_average_improvement'], 1) }}%</div>
                <div class="stats-label">Class Average Improvement</div>
            </div>
        </div>
    </div>

    {{-- Grade Distribution & Subject Effectiveness --}}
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
                    <h5 class="card-title">Subject Effectiveness</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="subjectEffectivenessChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Student Performance & Grading Patterns --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Student Performance Over Time</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="studentPerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Grading Patterns</h5>
                </div>
                <div class="card-body">
                    <div class="grading-metrics">
                        <div class="metric-item">
                            <div class="metric-label">Average Grade Given</div>
                            <div class="metric-value">{{ number_format($analytics['grading_patterns']['average_grade'], 1) }}%</div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Grade Consistency</div>
                            <div class="metric-value">
                                <span class="badge bg-{{ $analytics['grading_patterns']['consistency'] >= 80 ? 'success' : ($analytics['grading_patterns']['consistency'] >= 60 ? 'warning' : 'danger') }}">
                                    {{ $analytics['grading_patterns']['consistency'] }}%
                                </span>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Feedback Quality</div>
                            <div class="metric-value">
                                <span class="badge bg-{{ $analytics['grading_patterns']['feedback_quality'] === 'excellent' ? 'success' : ($analytics['grading_patterns']['feedback_quality'] === 'good' ? 'primary' : 'warning') }}">
                                    {{ ucfirst($analytics['grading_patterns']['feedback_quality']) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Class Management & Improvement Impact --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Class Management Effectiveness</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="classManagementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Improvement Impact</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="improvementImpactChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Class Performance --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Class-wise Performance Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Students</th>
                                    <th>Average Grade</th>
                                    <th>Pass Rate</th>
                                    <th>Improvement</th>
                                    <th>Effectiveness</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['class_management']))
                                    @foreach($analytics['class_management'] as $class)
                                    <tr>
                                        <td>{{ $class['class_name'] }}</td>
                                        <td>{{ $class['subject_name'] }}</td>
                                        <td>{{ $class['student_count'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $class['average_grade'] >= 80 ? 'success' : ($class['average_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($class['average_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>{{ number_format($class['pass_rate'], 1) }}%</td>
                                        <td>
                                            <i class="fas fa-{{ $class['improvement'] > 0 ? 'arrow-up text-success' : ($class['improvement'] < 0 ? 'arrow-down text-danger' : 'minus text-secondary') }}"></i>
                                            {{ number_format($class['improvement'], 1) }}%
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $class['effectiveness'] === 'excellent' ? 'success' : ($class['effectiveness'] === 'good' ? 'primary' : 'warning') }}">
                                                {{ ucfirst($class['effectiveness']) }}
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

// Subject Effectiveness Chart
const subjectEffectivenessCtx = document.getElementById('subjectEffectivenessChart').getContext('2d');
new Chart(subjectEffectivenessCtx, {
    type: 'radar',
    data: {
        labels: @json($analytics['subject_effectiveness']['labels'] ?? []),
        datasets: [{
            label: 'Effectiveness Score',
            data: @json($analytics['subject_effectiveness']['data'] ?? []),
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.2)',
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

// Student Performance Chart
const studentPerformanceCtx = document.getElementById('studentPerformanceChart').getContext('2d');
new Chart(studentPerformanceCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['student_performance']['timeline']['labels'] ?? []),
        datasets: [{
            label: 'Average Grade (%)',
            data: @json($analytics['student_performance']['timeline']['data'] ?? []),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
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

// Class Management Chart
const classManagementCtx = document.getElementById('classManagementChart').getContext('2d');
new Chart(classManagementCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['class_management'] ? array_column($analytics['class_management'], 'class_name') : []),
        datasets: [{
            label: 'Management Score',
            data: @json($analytics['class_management'] ? array_column($analytics['class_management'], 'management_score') : []),
            backgroundColor: '#17a2b8',
            borderColor: '#138496',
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
                max: 100
            }
        }
    }
});

// Improvement Impact Chart
const improvementImpactCtx = document.getElementById('improvementImpactChart').getContext('2d');
new Chart(improvementImpactCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['improvement_impact']['labels'] ?? []),
        datasets: [{
            label: 'Improvement Rate (%)',
            data: @json($analytics['improvement_impact']['data'] ?? []),
            borderColor: '#ffc107',
            backgroundColor: 'rgba(255, 193, 7, 0.1)',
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
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Term selection handler
document.getElementById('termSelect').addEventListener('change', function() {
    const termId = this.value;
    const teacherId = {{ $teacher_id }};
    window.location.href = `{{ route('analytics.teacher-performance', $teacher_id) }}?term_id=${termId}`;
});

// Export functionality
function exportReport() {
    const termId = document.getElementById('termSelect')?.value || '';
    const teacherId = document.getElementById('teacherSelect')?.value || '';
    
    // Create form data
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('term_id', termId);
    formData.append('teacher_id', teacherId);
    
    // Send POST request
    fetch('{{ route("analytics.export.teacher-performance") }}', {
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
        a.download = 'teacher_performance_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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

.grading-metrics {
    space-y: 15px;
}

.metric-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.metric-label {
    font-weight: 500;
    color: #6c757d;
}

.metric-value {
    font-weight: bold;
    color: #495057;
}
</style>
@endpush 