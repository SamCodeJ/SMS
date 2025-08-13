@extends('layouts.teacher')

@section('title', 'Subject Performance Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Subject Performance Analytics</h1>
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

    {{-- Subject Info Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>{{ $analytics['subject_info']['name'] }}</h5>
                            <p class="text-muted mb-0">Subject Code: {{ $analytics['subject_info']['code'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($analytics['overall_statistics']['average_percentage'], 1) }}%</h3>
                                        <small class="text-muted">Overall Average</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ number_format($analytics['overall_statistics']['passing_rate'], 1) }}%</h3>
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
                <div class="stats-number">{{ $analytics['overall_statistics']['total_students'] }}</div>
                <div class="stats-label">Total Students</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-number">{{ number_format($analytics['overall_statistics']['highest_grade'], 1) }}%</div>
                <div class="stats-label">Highest Grade</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['overall_statistics']['lowest_grade'], 1) }}%</div>
                <div class="stats-label">Lowest Grade</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ number_format($analytics['overall_statistics']['average_gpa'], 2) }}</div>
                <div class="stats-label">Average GPA</div>
            </div>
        </div>
    </div>

    {{-- Grade Distribution & Class Comparison --}}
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
                    <h5 class="card-title">Class Comparison</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="classComparisonChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Teacher Performance & Difficulty Analysis --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Teacher Performance Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="teacherPerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Difficulty Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="difficulty-metrics">
                        <div class="metric-item">
                            <div class="metric-label">Subject Difficulty</div>
                            <div class="metric-value">
                                <span class="badge bg-{{ $analytics['difficulty_analysis']['level'] === 'easy' ? 'success' : ($analytics['difficulty_analysis']['level'] === 'medium' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($analytics['difficulty_analysis']['level'] ?? 'medium') }}
                                </span>
                            </div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Failure Rate</div>
                            <div class="metric-value">{{ number_format($analytics['difficulty_analysis']['failure_rate'] ?? 0, 1) }}%</div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Standard Deviation</div>
                            <div class="metric-value">{{ number_format($analytics['difficulty_analysis']['std_deviation'] ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Improvement Trends --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Improvement Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="improvementTrendsChart"></canvas>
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
                                    <th>Students</th>
                                    <th>Average Grade</th>
                                    <th>Pass Rate</th>
                                    <th>Highest Score</th>
                                    <th>Lowest Score</th>
                                    <th>Teacher</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['class_comparison']))
                                    @foreach($analytics['class_comparison'] as $class)
                                    <tr>
                                        <td>{{ $class['class_name'] }}</td>
                                        <td>{{ $class['student_count'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $class['average_grade'] >= 80 ? 'success' : ($class['average_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($class['average_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>{{ number_format($class['pass_rate'], 1) }}%</td>
                                        <td>{{ number_format($class['highest_score'], 1) }}%</td>
                                        <td>{{ number_format($class['lowest_score'], 1) }}%</td>
                                        <td>{{ $class['teacher_name'] }}</td>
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
    type: 'pie',
    data: {
        labels: @json($analytics['grade_distribution']['labels'] ?? []),
        datasets: [{
            data: @json($analytics['grade_distribution']['data'] ?? []),
            backgroundColor: [
                '#28a745', '#20c997', '#17a2b8', '#6f42c1', 
                '#fd7e14', '#ffc107', '#dc3545', '#6c757d'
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

// Class Comparison Chart
const classComparisonCtx = document.getElementById('classComparisonChart').getContext('2d');
new Chart(classComparisonCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['class_comparison'] ? array_column($analytics['class_comparison'], 'class_name') : []),
        datasets: [{
            label: 'Average Grade (%)',
            data: @json($analytics['class_comparison'] ? array_column($analytics['class_comparison'], 'average_grade') : []),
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

// Teacher Performance Chart
const teacherPerformanceCtx = document.getElementById('teacherPerformanceChart').getContext('2d');
new Chart(teacherPerformanceCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['teacher_performance']['labels'] ?? []),
        datasets: [{
            label: 'Average Grade (%)',
            data: @json($analytics['teacher_performance']['data'] ?? []),
            backgroundColor: '#28a745',
            borderColor: '#1e7e34',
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

// Improvement Trends Chart
const improvementTrendsCtx = document.getElementById('improvementTrendsChart').getContext('2d');
new Chart(improvementTrendsCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['improvement_trends']['labels'] ?? []),
        datasets: [{
            label: 'Subject Average (%)',
            data: @json($analytics['improvement_trends']['data'] ?? []),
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

// Term selection handler
document.getElementById('termSelect').addEventListener('change', function() {
    const termId = this.value;
    const subjectId = {{ $subject_id }};
    window.location.href = `{{ route('analytics.subject-performance', $subject_id) }}?term_id=${termId}`;
});

// Export functionality
function exportReport() {
    const termId = document.getElementById('termSelect')?.value || '';
    const subjectId = document.getElementById('subjectSelect')?.value || '';
    
    // Create form data
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('term_id', termId);
    formData.append('subject_id', subjectId);
    
    // Send POST request
    fetch('{{ route("analytics.export.subject-performance") }}', {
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
        a.download = 'subject_performance_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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

.difficulty-metrics {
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