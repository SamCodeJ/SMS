@extends('layouts.app')

@section('title', 'Attendance Analytics')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Attendance Analytics</h1>
                <div class="d-flex gap-2">
                    <select id="classSelect" class="form-select">
                        <option value="">All Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $class_id == $class->id ? 'selected' : '' }}>
                                {{ $class->name }} - {{ $class->section }}
                            </option>
                        @endforeach
                    </select>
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

    {{-- Overall Statistics --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ number_format($analytics['overall_stats']['present_rate'], 1) }}%</div>
                <div class="stats-label">Present Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card danger">
                <div class="stats-number">{{ number_format($analytics['overall_stats']['absent_rate'], 1) }}%</div>
                <div class="stats-label">Absent Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['overall_stats']['late_rate'], 1) }}%</div>
                <div class="stats-label">Late Rate</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ $analytics['overall_stats']['total_records'] }}</div>
                <div class="stats-label">Total Records</div>
            </div>
        </div>
    </div>

    {{-- Daily Trends & Weekly Patterns --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Daily Attendance Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="dailyTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Weekly Patterns</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="weeklyPatternsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance by Day of Week & Class Comparison --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Attendance by Day of Week</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="dayOfWeekChart"></canvas>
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

    {{-- Tardiness Analysis --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Tardiness Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="tardinessChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Attendance Status Overview</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="statusOverviewChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chronic Absentees --}}
    @if(isset($analytics['chronic_absentees']) && count($analytics['chronic_absentees']) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title text-danger">Chronic Absentees (>20% Absence Rate)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Total Days</th>
                                    <th>Present Days</th>
                                    <th>Absent Days</th>
                                    <th>Absence Rate</th>
                                    <th>Risk Level</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($analytics['chronic_absentees'] as $student)
                                <tr>
                                    <td>{{ $student['name'] }}</td>
                                    <td>{{ $student['class_name'] }}</td>
                                    <td>{{ $student['total_days'] }}</td>
                                    <td>{{ $student['present_days'] }}</td>
                                    <td>{{ $student['absent_days'] }}</td>
                                    <td>
                                        <span class="badge bg-{{ $student['absence_rate'] >= 30 ? 'danger' : 'warning' }}">
                                            {{ number_format($student['absence_rate'], 1) }}%
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $student['risk_level'] === 'high' ? 'danger' : ($student['risk_level'] === 'medium' ? 'warning' : 'info') }}">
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Class-wise Attendance Summary --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Class-wise Attendance Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Total Students</th>
                                    <th>Present Rate</th>
                                    <th>Absent Rate</th>
                                    <th>Late Rate</th>
                                    <th>Excused Rate</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['class_comparison']))
                                    @foreach($analytics['class_comparison'] as $class)
                                    <tr>
                                        <td>{{ $class['class_name'] }}</td>
                                        <td>{{ $class['total_students'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $class['present_rate'] >= 90 ? 'success' : ($class['present_rate'] >= 80 ? 'warning' : 'danger') }}">
                                                {{ number_format($class['present_rate'], 1) }}%
                                            </span>
                                        </td>
                                        <td>{{ number_format($class['absent_rate'], 1) }}%</td>
                                        <td>{{ number_format($class['late_rate'], 1) }}%</td>
                                        <td>{{ number_format($class['excused_rate'], 1) }}%</td>
                                        <td>
                                            <span class="badge bg-{{ $class['status'] === 'excellent' ? 'success' : ($class['status'] === 'good' ? 'primary' : ($class['status'] === 'average' ? 'warning' : 'danger')) }}">
                                                {{ ucfirst($class['status']) }}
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
// Daily Trends Chart
const dailyTrendsCtx = document.getElementById('dailyTrendsChart').getContext('2d');
new Chart(dailyTrendsCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['daily_trends']['labels'] ?? []),
        datasets: [{
            label: 'Present Rate (%)',
            data: @json($analytics['daily_trends']['present_data'] ?? []),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }, {
            label: 'Absent Rate (%)',
            data: @json($analytics['daily_trends']['absent_data'] ?? []),
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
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

// Weekly Patterns Chart
const weeklyPatternsCtx = document.getElementById('weeklyPatternsChart').getContext('2d');
new Chart(weeklyPatternsCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['weekly_patterns']['labels'] ?? ['Week 1', 'Week 2', 'Week 3', 'Week 4']),
        datasets: [{
            label: 'Average Attendance (%)',
            data: @json($analytics['weekly_patterns']['data'] ?? []),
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

// Day of Week Chart
const dayOfWeekCtx = document.getElementById('dayOfWeekChart').getContext('2d');
new Chart(dayOfWeekCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['attendance_by_day']['labels'] ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']),
        datasets: [{
            label: 'Attendance Rate (%)',
            data: @json($analytics['attendance_by_day']['data'] ?? []),
            backgroundColor: [
                '#007bff', '#28a745', '#ffc107', '#17a2b8', '#6f42c1'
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

// Class Comparison Chart
const classComparisonCtx = document.getElementById('classComparisonChart').getContext('2d');
new Chart(classComparisonCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['class_comparison'] ? array_column($analytics['class_comparison'], 'class_name') : []),
        datasets: [{
            label: 'Present Rate (%)',
            data: @json($analytics['class_comparison'] ? array_column($analytics['class_comparison'], 'present_rate') : []),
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

// Tardiness Chart
const tardinessCtx = document.getElementById('tardinessChart').getContext('2d');
new Chart(tardinessCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['tardiness_analysis']['labels'] ?? []),
        datasets: [{
            label: 'Late Arrivals',
            data: @json($analytics['tardiness_analysis']['data'] ?? []),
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
                beginAtZero: true
            }
        }
    }
});

// Status Overview Chart
const statusOverviewCtx = document.getElementById('statusOverviewChart').getContext('2d');
new Chart(statusOverviewCtx, {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Absent', 'Late', 'Excused'],
        datasets: [{
            data: [
                {{ $analytics['overall_stats']['present_rate'] }},
                {{ $analytics['overall_stats']['absent_rate'] }},
                {{ $analytics['overall_stats']['late_rate'] }},
                {{ $analytics['overall_stats']['excused_rate'] ?? 0 }}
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

// Filters handling
document.getElementById('classSelect').addEventListener('change', function() {
    updateFilters();
});

document.getElementById('termSelect').addEventListener('change', function() {
    updateFilters();
});

function updateFilters() {
    const classId = document.getElementById('classSelect').value;
    const termId = document.getElementById('termSelect').value;
    
    let url = '{{ route("analytics.attendance") }}?';
    if (classId) url += `class_id=${classId}&`;
    if (termId) url += `term_id=${termId}`;
    
    window.location.href = url;
}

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
    fetch('{{ route("analytics.export.attendance-report") }}', {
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
        a.download = 'attendance_report_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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
</style>
@endpush 