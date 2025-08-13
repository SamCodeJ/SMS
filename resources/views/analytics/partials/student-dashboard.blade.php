{{-- Student Dashboard Analytics --}}
@if(isset($student_analytics))
<div class="row">
    {{-- Academic Performance Overview --}}
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number">{{ number_format($student_analytics['academic_performance']['overall_percentage'] ?? 0, 1) }}%</div>
            <div class="stats-label">Overall Average</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card success">
            <div class="stats-number">{{ number_format($student_analytics['academic_performance']['overall_gpa'] ?? 0, 2) }}</div>
            <div class="stats-label">GPA</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card warning">
            <div class="stats-number">{{ $student_analytics['class_ranking']['position'] ?? 'N/A' }}</div>
            <div class="stats-label">Class Rank</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card info">
            <div class="stats-number">{{ number_format($student_analytics['attendance_analysis']['attendance_rate'] ?? 0, 1) }}%</div>
            <div class="stats-label">Attendance Rate</div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Grade Trends --}}
    <div class="col-lg-8">
        <div class="analytics-card">
            <h5>My Performance Trends</h5>
            <div class="chart-container large">
                <canvas id="gradeTrendsChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Class Ranking --}}
    <div class="col-lg-4">
        <div class="analytics-card">
            <h5>Class Position</h5>
            @if(isset($student_analytics['class_ranking']))
            <div class="text-center mb-3">
                <div class="position-relative d-inline-block">
                    <div class="ranking-circle">
                        <span class="rank-number">{{ $student_analytics['class_ranking']['position'] ?? 'N/A' }}</span>
                        <small>out of {{ $student_analytics['class_ranking']['total_students'] ?? 0 }}</small>
                    </div>
                </div>
            </div>
            
            <div class="quick-stats">
                <div class="quick-stat">
                    <div class="number">{{ number_format($student_analytics['class_ranking']['student_average'] ?? 0, 1) }}%</div>
                    <div class="label">My Average</div>
                </div>
                <div class="quick-stat">
                    <div class="number">{{ number_format($student_analytics['class_ranking']['class_average'] ?? 0, 1) }}%</div>
                    <div class="label">Class Average</div>
                </div>
            </div>
            @endif
        </div>

        {{-- Risk Assessment Alert --}}
        @if(isset($predictive_analytics['risk_assessment']))
        <div class="analytics-card">
            <h5>Performance Alert</h5>
            @php
                $riskLevel = $predictive_analytics['risk_assessment']['overall_risk'];
                $riskClass = match($riskLevel) {
                    'high' => 'danger',
                    'medium' => 'warning',
                    'low' => 'info',
                    default => 'success'
                };
                $riskIcon = match($riskLevel) {
                    'high' => 'exclamation-triangle',
                    'medium' => 'exclamation-circle',
                    'low' => 'info-circle',
                    default => 'check-circle'
                };
                $riskText = match($riskLevel) {
                    'high' => 'Needs Immediate Attention',
                    'medium' => 'Requires Improvement',
                    'low' => 'Monitor Progress',
                    default => 'Performing Well'
                };
            @endphp
            
            <div class="alert alert-{{ $riskClass }}" role="alert">
                <i class="fas fa-{{ $riskIcon }}"></i>
                <strong>{{ $riskText }}</strong>
                @if(count($predictive_analytics['risk_assessment']['factors']) > 0)
                    <ul class="mt-2 mb-0">
                        @foreach($predictive_analytics['risk_assessment']['factors'] as $factor)
                            <li>{{ $factor }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<div class="row">
    {{-- Subject Performance --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>Subject Performance</h5>
            <div class="chart-container">
                <canvas id="subjectPerformanceChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Attendance Analysis --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>Attendance Breakdown</h5>
            <div class="chart-container">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Performance Prediction --}}
@if(isset($predictive_analytics['performance_prediction']))
<div class="row">
    <div class="col-12">
        <div class="analytics-card">
            <h5>Performance Prediction</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="prediction-card">
                        <h6>Predicted Next Term GPA</h6>
                        <div class="prediction-value">{{ $predictive_analytics['performance_prediction']['predicted_gpa'] ?? 'N/A' }}</div>
                        <small class="text-muted">Confidence: {{ $predictive_analytics['performance_prediction']['confidence'] ?? 0 }}%</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="prediction-card">
                        <h6>Trend</h6>
                        @php
                            $trend = $predictive_analytics['performance_prediction']['trend'] ?? 'stable';
                            $trendClass = match($trend) {
                                'improving' => 'success',
                                'declining' => 'danger',
                                default => 'warning'
                            };
                            $trendIcon = match($trend) {
                                'improving' => 'trending-up',
                                'declining' => 'trending-down',
                                default => 'minus'
                            };
                        @endphp
                        <div class="prediction-value text-{{ $trendClass }}">
                            <i class="fas fa-{{ $trendIcon }}"></i> {{ ucfirst($trend) }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="prediction-card">
                        <h6>Graduation Probability</h6>
                        @if(isset($predictive_analytics['graduation_probability']))
                        <div class="prediction-value">{{ $predictive_analytics['graduation_probability']['probability'] ?? 0 }}%</div>
                        @else
                        <div class="prediction-value">N/A</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Recommendations --}}
@if(isset($predictive_analytics['intervention_recommendations']) && count($predictive_analytics['intervention_recommendations']) > 0)
<div class="row">
    <div class="col-12">
        <div class="analytics-card">
            <h5>Recommendations for Improvement</h5>
            <div class="row">
                @foreach($predictive_analytics['intervention_recommendations'] as $recommendation)
                <div class="col-md-6 mb-3">
                    <div class="recommendation-card">
                        <i class="fas fa-lightbulb text-warning"></i>
                        {{ $recommendation }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endif

<script>
function initializeStudentCharts() {
    @if(isset($student_analytics))
    
    // Grade Trends Chart
    @if(isset($student_analytics['grade_trends']))
    createChart('gradeTrendsChart', {
        type: 'line',
        data: {
            labels: @json($student_analytics['grade_trends']['labels'] ?? []),
            datasets: [{
                label: 'Average Grade (%)',
                data: @json($student_analytics['grade_trends']['data'] ?? []),
                borderColor: colorSchemes.primary[0],
                backgroundColor: colorSchemes.primary[0] + '20',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            ...chartDefaults,
            plugins: {
                ...chartDefaults.plugins,
                title: {
                    display: true,
                    text: 'My Performance Over Time'
                }
            },
            scales: {
                ...chartDefaults.scales,
                y: {
                    ...chartDefaults.scales.y,
                    min: 0,
                    max: 100
                }
            }
        }
    });
    @endif

    // Subject Performance Chart
    @if(isset($student_analytics['subject_performance']))
    createChart('subjectPerformanceChart', {
        type: 'radar',
        data: {
            labels: @json($student_analytics['subject_performance']['labels'] ?? []),
            datasets: [{
                label: 'My Performance',
                data: @json($student_analytics['subject_performance']['percentages'] ?? []),
                borderColor: colorSchemes.success[0],
                backgroundColor: colorSchemes.success[0] + '20',
                pointBackgroundColor: colorSchemes.success[0],
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: colorSchemes.success[0]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Performance by Subject'
                }
            },
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: '#e9ecef'
                    },
                    angleLines: {
                        color: '#dee2e6'
                    }
                }
            }
        }
    });
    @endif

    // Attendance Chart
    @if(isset($student_analytics['attendance_analysis']))
    createChart('attendanceChart', {
        type: 'pie',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Excused'],
            datasets: [{
                data: [
                    {{ $student_analytics['attendance_analysis']['present_days'] ?? 0 }},
                    {{ $student_analytics['attendance_analysis']['absent_days'] ?? 0 }},
                    {{ $student_analytics['attendance_analysis']['late_days'] ?? 0 }},
                    {{ $student_analytics['attendance_analysis']['excused_days'] ?? 0 }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#dc3545',
                    '#ffc107',
                    '#17a2b8'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'My Attendance Record'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    @endif

    @endif
}
</script>

<style>
.ranking-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.rank-number {
    font-size: 2.5rem;
    font-weight: bold;
    line-height: 1;
}

.prediction-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    margin-bottom: 15px;
}

.prediction-value {
    font-size: 1.5rem;
    font-weight: bold;
    margin-top: 10px;
}

.recommendation-card {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
}

.recommendation-card i {
    margin-right: 10px;
}
</style> 