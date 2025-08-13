@extends('layouts.app')

@section('title', 'Predictive Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Predictive Analytics - {{ $student->user->name }}</h1>
                <div class="d-flex gap-2">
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
                            <h5>{{ $student->user->name }}</h5>
                            <p class="text-muted mb-1">Admission Number: {{ $student->admission_number }}</p>
                            <p class="text-muted mb-1">Class: {{ $student->schoolClass->name ?? 'N/A' }}</p>
                            <p class="text-muted mb-0">Roll Number: {{ $student->roll_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-primary">{{ number_format($analytics['performance_prediction']['predicted_gpa'], 2) }}</h3>
                                        <small class="text-muted">Predicted GPA</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h3 class="text-success">{{ $analytics['performance_prediction']['confidence'] }}%</h3>
                                        <small class="text-muted">Confidence</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Risk Assessment Overview --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card {{ $analytics['risk_assessment']['overall_risk'] === 'low' ? 'success' : ($analytics['risk_assessment']['overall_risk'] === 'medium' ? 'warning' : 'danger') }}">
                <div class="stats-number">{{ ucfirst($analytics['risk_assessment']['overall_risk']) }}</div>
                <div class="stats-label">Overall Risk</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ $analytics['graduation_probability']['probability'] }}%</div>
                <div class="stats-label">Graduation Probability</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ $analytics['risk_assessment']['academic_risk_score'] }}%</div>
                <div class="stats-label">Academic Risk Score</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ $analytics['risk_assessment']['attendance_risk_score'] }}%</div>
                <div class="stats-label">Attendance Risk Score</div>
            </div>
        </div>
    </div>

    {{-- Performance Prediction & Risk Factors --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Prediction Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="predictionTimelineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Risk Factors</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="riskFactorsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subject Predictions & Graduation Factors --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Subject Performance Predictions</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="subjectPredictionsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Graduation Probability Factors</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="graduationFactorsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Intervention Recommendations --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Intervention Recommendations</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if(isset($analytics['intervention_recommendations']))
                            @foreach($analytics['intervention_recommendations'] as $recommendation)
                            <div class="col-md-6 mb-3">
                                <div class="recommendation-card">
                                    <div class="recommendation-header">
                                        <h6 class="mb-1">{{ $recommendation['title'] }}</h6>
                                        <span class="badge bg-{{ $recommendation['priority'] === 'high' ? 'danger' : ($recommendation['priority'] === 'medium' ? 'warning' : 'info') }}">
                                            {{ ucfirst($recommendation['priority']) }} Priority
                                        </span>
                                    </div>
                                    <p class="recommendation-description">{{ $recommendation['description'] }}</p>
                                    <div class="recommendation-actions">
                                        <small class="text-muted">Suggested Actions:</small>
                                        <ul class="small">
                                            @foreach($recommendation['actions'] as $action)
                                            <li>{{ $action }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subject Recommendations --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Subject-wise Recommendations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Current Grade</th>
                                    <th>Predicted Grade</th>
                                    <th>Risk Level</th>
                                    <th>Recommendation</th>
                                    <th>Focus Areas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['subject_recommendations']))
                                    @foreach($analytics['subject_recommendations'] as $subject)
                                    <tr>
                                        <td>{{ $subject['subject_name'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $subject['current_grade'] >= 80 ? 'success' : ($subject['current_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($subject['current_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $subject['predicted_grade'] >= 80 ? 'success' : ($subject['predicted_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($subject['predicted_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $subject['risk_level'] === 'low' ? 'success' : ($subject['risk_level'] === 'medium' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($subject['risk_level']) }}
                                            </span>
                                        </td>
                                        <td>{{ $subject['recommendation'] }}</td>
                                        <td>
                                            <small>{{ implode(', ', $subject['focus_areas']) }}</small>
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
// Prediction Timeline Chart
const predictionTimelineCtx = document.getElementById('predictionTimelineChart').getContext('2d');
new Chart(predictionTimelineCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['performance_prediction']['timeline']['labels'] ?? []),
        datasets: [{
            label: 'Historical Performance',
            data: @json($analytics['performance_prediction']['timeline']['historical'] ?? []),
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            borderWidth: 2,
            fill: false
        }, {
            label: 'Predicted Performance',
            data: @json($analytics['performance_prediction']['timeline']['predicted'] ?? []),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            borderWidth: 2,
            borderDash: [5, 5],
            fill: false
        }, {
            label: 'Confidence Interval',
            data: @json($analytics['performance_prediction']['timeline']['confidence_upper'] ?? []),
            borderColor: 'rgba(40, 167, 69, 0.3)',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            borderWidth: 1,
            fill: '+1'
        }, {
            label: '',
            data: @json($analytics['performance_prediction']['timeline']['confidence_lower'] ?? []),
            borderColor: 'rgba(40, 167, 69, 0.3)',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            borderWidth: 1,
            fill: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top'
            },
            title: {
                display: true,
                text: 'Performance Prediction with Confidence Interval'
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

// Risk Factors Chart
const riskFactorsCtx = document.getElementById('riskFactorsChart').getContext('2d');
new Chart(riskFactorsCtx, {
    type: 'doughnut',
    data: {
        labels: @json($analytics['risk_assessment']['factors']['labels'] ?? []),
        datasets: [{
            data: @json($analytics['risk_assessment']['factors']['scores'] ?? []),
            backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#6f42c1']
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

// Subject Predictions Chart
const subjectPredictionsCtx = document.getElementById('subjectPredictionsChart').getContext('2d');
new Chart(subjectPredictionsCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['subject_recommendations'] ? array_column($analytics['subject_recommendations'], 'subject_name') : []),
        datasets: [{
            label: 'Current Grade',
            data: @json($analytics['subject_recommendations'] ? array_column($analytics['subject_recommendations'], 'current_grade') : []),
            backgroundColor: '#007bff',
            borderColor: '#0056b3',
            borderWidth: 1
        }, {
            label: 'Predicted Grade',
            data: @json($analytics['subject_recommendations'] ? array_column($analytics['subject_recommendations'], 'predicted_grade') : []),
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
                position: 'top'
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

// Graduation Factors Chart
const graduationFactorsCtx = document.getElementById('graduationFactorsChart').getContext('2d');
new Chart(graduationFactorsCtx, {
    type: 'radar',
    data: {
        labels: @json($analytics['graduation_probability']['factors']['labels'] ?? []),
        datasets: [{
            label: 'Current Status',
            data: @json($analytics['graduation_probability']['factors']['scores'] ?? []),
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
    fetch('{{ route("analytics.export.predictive") }}', {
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
        a.download = 'predictive_analytics_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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

.stats-card.danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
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

.recommendation-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    height: 100%;
}

.recommendation-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.recommendation-description {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 10px;
}

.recommendation-actions ul {
    margin-bottom: 0;
    padding-left: 20px;
}
</style>
@endpush 