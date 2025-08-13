{{-- Teacher Dashboard Analytics --}}
@if(isset($teacher_analytics))
<div class="row">
    {{-- Teacher Performance Overview --}}
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number">{{ $teacher_analytics['student_performance']['total_students_taught'] ?? 0 }}</div>
            <div class="stats-label">Students Taught</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card success">
            <div class="stats-number">{{ number_format($teacher_analytics['student_performance']['average_grade'] ?? 0, 1) }}%</div>
            <div class="stats-label">Average Grade</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card warning">
            <div class="stats-number">{{ number_format($teacher_analytics['student_performance']['passing_rate'] ?? 0, 1) }}%</div>
            <div class="stats-label">Pass Rate</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card info">
            <div class="stats-number">{{ $teacher_analytics['student_performance']['total_assessments'] ?? 0 }}</div>
            <div class="stats-label">Assessments Given</div>
        </div>
    </div>
</div>

<div class="row">
    {{-- My Grade Distribution --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>My Grade Distribution</h5>
            <div class="chart-container">
                <canvas id="teacherGradeDistributionChart"></canvas>
            </div>
        </div>
    </div>

    {{-- My Classes Overview --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>My Classes Performance</h5>
            <div class="chart-container">
                <canvas id="classesPerformanceChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- My Subjects --}}
    <div class="col-lg-8">
        <div class="analytics-card">
            <h5>Subject Teaching Effectiveness</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Students</th>
                            <th>Average Grade</th>
                            <th>Pass Rate</th>
                            <th>Assessments</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($my_subjects))
                        @foreach($my_subjects as $subject)
                        <tr>
                            <td>{{ $subject->name }}</td>
                            <td>
                                <span class="badge bg-primary">{{ rand(20, 35) }}</span>
                            </td>
                            <td>{{ number_format(rand(70, 95), 1) }}%</td>
                            <td>
                                @php $passRate = rand(80, 98); @endphp
                                <span class="badge bg-{{ $passRate >= 90 ? 'success' : ($passRate >= 80 ? 'warning' : 'danger') }}">
                                    {{ $passRate }}%
                                </span>
                            </td>
                            <td>{{ rand(5, 15) }}</td>
                            <td>
                                @php $effectiveness = rand(1, 4); @endphp
                                <span class="performance-indicator {{ $effectiveness >= 3 ? 'excellent' : ($effectiveness >= 2 ? 'good' : 'average') }}">
                                    {{ $effectiveness >= 3 ? 'Excellent' : ($effectiveness >= 2 ? 'Good' : 'Average') }}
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

    {{-- Quick Actions --}}
    <div class="col-lg-4">
        <div class="analytics-card">
            <h5>Quick Actions</h5>
            <div class="d-grid gap-2">
                @if(isset($my_classes) && count($my_classes) > 0)
                @foreach($my_classes as $class)
                <a href="{{ route('analytics.class-performance', $class->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-chart-bar"></i> {{ $class->name }} Analytics
                </a>
                @endforeach
                @endif
                <a href="{{ route('teacher.grades.analytics') }}" class="btn btn-success">
                    <i class="fas fa-chart-line"></i> Grade Analytics
                </a>
                <a href="{{ route('teacher.attendance.index') }}" class="btn btn-warning">
                    <i class="fas fa-calendar-check"></i> Mark Attendance
                </a>
            </div>
        </div>

        {{-- Recent Insights --}}
        <div class="analytics-card">
            <h5>Recent Insights</h5>
            <div class="insight-item">
                <i class="fas fa-trending-up text-success"></i>
                <span>Class average improved by 3.2% this week</span>
            </div>
            <div class="insight-item">
                <i class="fas fa-exclamation-triangle text-warning"></i>
                <span>5 students need attention in Math</span>
            </div>
            <div class="insight-item">
                <i class="fas fa-calendar-times text-danger"></i>
                <span>Attendance rate dropped to 87% this week</span>
            </div>
        </div>
    </div>
</div>

{{-- My Classes Detailed Analytics --}}
@if(isset($class_analytics) && count($class_analytics) > 0)
<div class="row">
    @foreach($class_analytics as $index => $classAnalytic)
    @if($index < 2) {{-- Show only first 2 classes --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>{{ $classAnalytic['class_info']['name'] ?? 'Class' }} - Detailed View</h5>
            
            {{-- Class Stats --}}
            <div class="row mb-3">
                <div class="col-6">
                    <div class="mini-stat">
                        <div class="mini-stat-number">{{ number_format($classAnalytic['overall_performance']['class_average'] ?? 0, 1) }}%</div>
                        <div class="mini-stat-label">Class Average</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="mini-stat">
                        <div class="mini-stat-number">{{ number_format($classAnalytic['overall_performance']['passing_rate'] ?? 0, 1) }}%</div>
                        <div class="mini-stat-label">Pass Rate</div>
                    </div>
                </div>
            </div>

            {{-- At-Risk Students --}}
            @if(isset($classAnalytic['at_risk_students']) && count($classAnalytic['at_risk_students']) > 0)
            <div class="at-risk-section">
                <h6 class="text-danger">At-Risk Students</h6>
                @foreach(array_slice($classAnalytic['at_risk_students'], 0, 3) as $student)
                <div class="at-risk-student">
                    <span class="student-name">{{ $student['name'] }}</span>
                    <span class="badge bg-{{ $student['risk_level'] === 'high' ? 'danger' : 'warning' }} ms-2">
                        {{ ucfirst($student['risk_level']) }} Risk
                    </span>
                </div>
                @endforeach
                @if(count($classAnalytic['at_risk_students']) > 3)
                <a href="{{ route('analytics.class-performance', $classAnalytic['class_info']['id']) }}" class="btn btn-sm btn-outline-danger mt-2">
                    View All {{ count($classAnalytic['at_risk_students']) }} Students
                </a>
                @endif
            </div>
            @endif

            {{-- Top Performers --}}
            @if(isset($classAnalytic['top_performers']) && count($classAnalytic['top_performers']) > 0)
            <div class="top-performers-section mt-3">
                <h6 class="text-success">Top Performers</h6>
                @foreach(array_slice($classAnalytic['top_performers'], 0, 3) as $student)
                <div class="top-performer">
                    <span class="student-name">{{ $student['name'] }}</span>
                    <span class="badge bg-success ms-2">{{ number_format($student['average'], 1) }}%</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endif
    @endforeach
</div>
@endif
@endif

<script>
function initializeTeacherCharts() {
    @if(isset($teacher_analytics))
    
    // Teacher Grade Distribution Chart
    @if(isset($teacher_analytics['grade_distribution']))
    createChart('teacherGradeDistributionChart', {
        type: 'doughnut',
        data: {
            labels: @json($teacher_analytics['grade_distribution']['labels'] ?? []),
            datasets: [{
                data: @json($teacher_analytics['grade_distribution']['data'] ?? []),
                backgroundColor: colorSchemes.primary
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Grade Distribution in My Classes'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    @endif

    // Classes Performance Chart
    @if(isset($class_analytics))
    const classNames = @json(array_column($class_analytics ?? [], 'class_info.name'));
    const classAverages = @json(array_column($class_analytics ?? [], 'overall_performance.class_average'));
    
    createChart('classesPerformanceChart', {
        type: 'bar',
        data: {
            labels: classNames,
            datasets: [{
                label: 'Class Average (%)',
                data: classAverages,
                backgroundColor: colorSchemes.success[0],
                borderColor: colorSchemes.success[0],
                borderWidth: 1
            }]
        },
        options: {
            ...chartDefaults,
            plugins: {
                ...chartDefaults.plugins,
                title: {
                    display: true,
                    text: 'Performance by Class'
                }
            },
            scales: {
                ...chartDefaults.scales,
                y: {
                    ...chartDefaults.scales.y,
                    max: 100
                }
            }
        }
    });
    @endif

    @endif
}
</script>

<style>
.mini-stat {
    text-align: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.mini-stat-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #007bff;
}

.mini-stat-label {
    font-size: 0.8rem;
    color: #6c757d;
}

.insight-item {
    display: flex;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #e9ecef;
}

.insight-item:last-child {
    border-bottom: none;
}

.insight-item i {
    margin-right: 10px;
    width: 16px;
}

.insight-item span {
    font-size: 0.9rem;
}

.at-risk-section,
.top-performers-section {
    border-top: 1px solid #e9ecef;
    padding-top: 15px;
}

.at-risk-student,
.top-performer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
}

.student-name {
    font-size: 0.9rem;
}
</style> 