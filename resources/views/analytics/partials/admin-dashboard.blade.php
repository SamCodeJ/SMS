{{-- Admin Dashboard Analytics --}}
<div class="row">
    {{-- Overview Statistics --}}
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number">{{ $overview_stats['total_students'] ?? 0 }}</div>
            <div class="stats-label">Total Students</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card success">
            <div class="stats-number">{{ $overview_stats['total_teachers'] ?? 0 }}</div>
            <div class="stats-label">Total Teachers</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card warning">
            <div class="stats-number">{{ $overview_stats['total_classes'] ?? 0 }}</div>
            <div class="stats-label">Total Classes</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card info">
            <div class="stats-number">{{ $overview_stats['total_subjects'] ?? 0 }}</div>
            <div class="stats-label">Total Subjects</div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Class Performance Comparison --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>Class Performance Comparison</h5>
            <div class="chart-container">
                <canvas id="classPerformanceChart"></canvas>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-sm btn-outline-primary" onclick="exportChart('classPerformanceChart', 'class-performance.png')">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
    </div>

    {{-- Attendance Overview --}}
    <div class="col-lg-6">
        <div class="analytics-card">
            <h5>School-wide Attendance</h5>
            <div class="chart-container">
                <canvas id="attendanceOverviewChart"></canvas>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-sm btn-outline-primary" onclick="exportChart('attendanceOverviewChart', 'attendance-overview.png')">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Subject Performance Analysis --}}
    <div class="col-lg-8">
        <div class="analytics-card">
            <h5>Subject Performance Analysis</h5>
            <div class="chart-container">
                <canvas id="subjectPerformanceChart"></canvas>
            </div>
            <div class="text-center mt-3">
                <button class="btn btn-sm btn-outline-primary" onclick="exportChart('subjectPerformanceChart', 'subject-performance.png')">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-lg-4">
        <div class="analytics-card">
            <h5>Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="{{ route('analytics.comparative') }}" class="btn btn-primary">
                    <i class="fas fa-chart-line"></i> Comparative Analysis
                </a>
                <a href="{{ route('analytics.attendance') }}" class="btn btn-success">
                    <i class="fas fa-calendar-check"></i> Attendance Reports
                </a>
                <a href="{{ route('analytics.at-risk-students') }}" class="btn btn-warning">
                    <i class="fas fa-exclamation-triangle"></i> At-Risk Students
                </a>
                <a href="{{ route('analytics.performance-trends') }}" class="btn btn-info">
                    <i class="fas fa-trending-up"></i> Performance Trends
                </a>
            </div>
        </div>

        {{-- Attendance Summary --}}
        <div class="analytics-card">
            <h5>Attendance Summary</h5>
            @if(isset($attendance_overview['overall_stats']))
                <div class="quick-stats">
                    <div class="quick-stat">
                        <div class="number">{{ number_format($attendance_overview['overall_stats']['present_rate'] ?? 0, 1) }}%</div>
                        <div class="label">Present Rate</div>
                    </div>
                    <div class="quick-stat">
                        <div class="number">{{ number_format($attendance_overview['overall_stats']['absent_rate'] ?? 0, 1) }}%</div>
                        <div class="label">Absent Rate</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if(isset($attendance_overview['chronic_absentees']) && count($attendance_overview['chronic_absentees']) > 0)
<div class="row">
    <div class="col-12">
        <div class="analytics-card">
            <h5>Chronic Absentees Alert</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Total Days</th>
                            <th>Absent Days</th>
                            <th>Absence Rate</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($attendance_overview['chronic_absentees'], 0, 5) as $student)
                        <tr>
                            <td>{{ $student['name'] }}</td>
                            <td>{{ $student['total_days'] }}</td>
                            <td>{{ $student['absent_days'] }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $student['absence_rate'] }}%</span>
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
            @if(count($attendance_overview['chronic_absentees']) > 5)
                <div class="text-center mt-3">
                    <a href="{{ route('analytics.at-risk-students') }}" class="btn btn-sm btn-primary">
                        View All {{ count($attendance_overview['chronic_absentees']) }} Students
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endif

<script>
function initializeAdminCharts() {
    // Class Performance Chart
    @if(isset($comparative_analysis['labels']) && isset($comparative_analysis['averages']))
    createChart('classPerformanceChart', {
        type: 'bar',
        data: {
            labels: @json($comparative_analysis['labels']),
            datasets: [{
                label: 'Average Performance (%)',
                data: @json($comparative_analysis['averages']),
                backgroundColor: colorSchemes.primary[0],
                borderColor: colorSchemes.primary[0],
                borderWidth: 1
            }]
        },
        options: {
            ...chartDefaults,
            plugins: {
                ...chartDefaults.plugins,
                title: {
                    display: true,
                    text: 'Class Performance Comparison'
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

    // Attendance Overview Chart
    @if(isset($attendance_overview['overall_stats']))
    createChart('attendanceOverviewChart', {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Excused'],
            datasets: [{
                data: [
                    {{ $attendance_overview['overall_stats']['present_rate'] ?? 0 }},
                    {{ $attendance_overview['overall_stats']['absent_rate'] ?? 0 }},
                    {{ $attendance_overview['overall_stats']['late_rate'] ?? 0 }},
                    {{ $attendance_overview['overall_stats']['excused_rate'] ?? 0 }}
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
                    text: 'Attendance Distribution'
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    @endif

    // Subject Performance Chart (would need subject comparative data)
    createChart('subjectPerformanceChart', {
        type: 'line',
        data: {
            labels: ['Math', 'English', 'Science', 'History', 'Geography'],
            datasets: [{
                label: 'Average Performance',
                data: [85, 78, 92, 73, 81],
                borderColor: colorSchemes.success[0],
                backgroundColor: colorSchemes.success[0] + '20',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            ...chartDefaults,
            plugins: {
                ...chartDefaults.plugins,
                title: {
                    display: true,
                    text: 'Subject Performance Trends'
                }
            }
        }
    });
}
</script> 