@extends('layouts.app')

@section('title', 'Comparative Analysis')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Comparative Analysis</h1>
                <div class="d-flex gap-2">
                    <select id="typeSelect" class="form-select">
                        <option value="class" {{ $type === 'class' ? 'selected' : '' }}>Compare Classes</option>
                        <option value="subject" {{ $type === 'subject' ? 'selected' : '' }}>Compare Subjects</option>
                        <option value="teacher" {{ $type === 'teacher' ? 'selected' : '' }}>Compare Teachers</option>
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

    {{-- Overview Statistics --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-number">{{ number_format($analytics['overview']['average_performance'] ?? 0, 1) }}%</div>
                <div class="stats-label">Overall Average</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-number">{{ number_format($analytics['overview']['best_performance'] ?? 0, 1) }}%</div>
                <div class="stats-label">Best Performance</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-number">{{ number_format($analytics['overview']['lowest_performance'] ?? 0, 1) }}%</div>
                <div class="stats-label">Lowest Performance</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-number">{{ $analytics['overview']['total_items'] ?? 0 }}</div>
                <div class="stats-label">Total {{ ucfirst($type) }}s</div>
            </div>
        </div>
    </div>

    {{-- Performance Comparison Chart --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ ucfirst($type) }} Performance Comparison</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container large">
                        <canvas id="performanceComparisonChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Performance Metrics & Distribution --}}
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Metrics Analysis</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="metricsAnalysisChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Distribution</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="distributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Trends Analysis --}}
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Performance Trends</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="trendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Improvement Rates</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="improvementChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Detailed Comparison Table --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detailed {{ ucfirst($type) }} Comparison</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>{{ ucfirst($type) }} Name</th>
                                    @if($type === 'class')
                                        <th>Students</th>
                                        <th>Class Teacher</th>
                                    @elseif($type === 'subject')
                                        <th>Classes</th>
                                        <th>Students</th>
                                    @elseif($type === 'teacher')
                                        <th>Subjects</th>
                                        <th>Classes</th>
                                    @endif
                                    <th>Average Grade</th>
                                    <th>Pass Rate</th>
                                    <th>Improvement</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($analytics['detailed_comparison']))
                                    @foreach($analytics['detailed_comparison'] as $index => $item)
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
                                        <td>{{ $item['name'] }}</td>
                                        @if($type === 'class')
                                            <td>{{ $item['student_count'] }}</td>
                                            <td>{{ $item['teacher_name'] }}</td>
                                        @elseif($type === 'subject')
                                            <td>{{ $item['class_count'] }}</td>
                                            <td>{{ $item['student_count'] }}</td>
                                        @elseif($type === 'teacher')
                                            <td>{{ $item['subject_count'] }}</td>
                                            <td>{{ $item['class_count'] }}</td>
                                        @endif
                                        <td>
                                            <span class="badge bg-{{ $item['average_grade'] >= 80 ? 'success' : ($item['average_grade'] >= 60 ? 'warning' : 'danger') }}">
                                                {{ number_format($item['average_grade'], 1) }}%
                                            </span>
                                        </td>
                                        <td>{{ number_format($item['pass_rate'], 1) }}%</td>
                                        <td>
                                            <i class="fas fa-{{ $item['improvement'] > 0 ? 'arrow-up text-success' : ($item['improvement'] < 0 ? 'arrow-down text-danger' : 'minus text-secondary') }}"></i>
                                            {{ number_format($item['improvement'], 1) }}%
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $item['status'] === 'excellent' ? 'success' : ($item['status'] === 'good' ? 'primary' : ($item['status'] === 'average' ? 'warning' : 'danger')) }}">
                                                {{ ucfirst($item['status']) }}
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
// Performance Comparison Chart
const performanceComparisonCtx = document.getElementById('performanceComparisonChart').getContext('2d');
new Chart(performanceComparisonCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['comparison_chart']['labels'] ?? []),
        datasets: [{
            label: 'Average Performance (%)',
            data: @json($analytics['comparison_chart']['data'] ?? []),
            backgroundColor: function(context) {
                const value = context.parsed.y;
                if (value >= 80) return '#28a745';
                if (value >= 60) return '#ffc107';
                return '#dc3545';
            },
            borderColor: '#fff',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.parsed.y + '%';
                    }
                }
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
            },
            x: {
                ticks: {
                    maxRotation: 45
                }
            }
        }
    }
});

// Metrics Analysis Chart
const metricsAnalysisCtx = document.getElementById('metricsAnalysisChart').getContext('2d');
new Chart(metricsAnalysisCtx, {
    type: 'radar',
    data: {
        labels: ['Performance', 'Consistency', 'Improvement', 'Pass Rate', 'Engagement'],
        datasets: @json($analytics['metrics_analysis'] ?? [])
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

// Distribution Chart
const distributionCtx = document.getElementById('distributionChart').getContext('2d');
new Chart(distributionCtx, {
    type: 'pie',
    data: {
        labels: ['Excellent (80-100%)', 'Good (60-79%)', 'Average (40-59%)', 'Poor (<40%)'],
        datasets: [{
            data: @json($analytics['distribution']['data'] ?? []),
            backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545']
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

// Trends Chart
const trendsCtx = document.getElementById('trendsChart').getContext('2d');
new Chart(trendsCtx, {
    type: 'line',
    data: {
        labels: @json($analytics['trends']['labels'] ?? []),
        datasets: @json($analytics['trends']['datasets'] ?? [])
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

// Improvement Chart
const improvementCtx = document.getElementById('improvementChart').getContext('2d');
new Chart(improvementCtx, {
    type: 'bar',
    data: {
        labels: @json($analytics['improvement']['labels'] ?? []),
        datasets: [{
            label: 'Improvement Rate (%)',
            data: @json($analytics['improvement']['data'] ?? []),
            backgroundColor: function(context) {
                const value = context.parsed.y;
                if (value > 0) return '#28a745';
                if (value < 0) return '#dc3545';
                return '#6c757d';
            },
            borderColor: '#fff',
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
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Filter handlers
document.getElementById('typeSelect').addEventListener('change', function() {
    updateFilters();
});

document.getElementById('termSelect').addEventListener('change', function() {
    updateFilters();
});

function updateFilters() {
    const type = document.getElementById('typeSelect').value;
    const termId = document.getElementById('termSelect').value;
    
    let url = '{{ route("analytics.comparative") }}?';
    if (type) url += `type=${type}&`;
    if (termId) url += `term_id=${termId}`;
    
    window.location.href = url;
}

// Export functionality
function exportReport() {
    const termId = document.getElementById('termSelect')?.value || '';
    const typeSelect = document.getElementById('typeSelect')?.value || 'class';
    
    // Create form data
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('term_id', termId);
    formData.append('comparison_type', typeSelect);
    
    // Send POST request
    fetch('{{ route("analytics.export.comparative") }}', {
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
        a.download = 'comparative_analysis_export_' + new Date().toISOString().slice(0, 10) + '.csv';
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
    height: 500px;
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