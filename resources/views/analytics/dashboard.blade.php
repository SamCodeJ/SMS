@extends('layouts.teacher')

@section('title', 'Academic Analytics Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Academic Analytics Dashboard</h1>
                <div class="d-flex gap-2">
                    <select id="termSelect" class="form-select">
                        @foreach($academic_terms as $term)
                            <option value="{{ $term->id }}" {{ $current_term && $current_term->id == $term->id ? 'selected' : '' }}>
                                {{ $term->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" onclick="refreshDashboard()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if($user_role === 'super_admin')
        @include('analytics.partials.admin-dashboard')
    @elseif(in_array($user_role, ['subject_teacher', 'class_teacher']))
        @include('analytics.partials.teacher-dashboard')
    @elseif($user_role === 'student')
        @include('analytics.partials.student-dashboard')
    @elseif($user_role === 'parent')
        @include('analytics.partials.parent-dashboard')
    @else
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            Analytics dashboard is not available for your role.
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let charts = {};

function refreshDashboard() {
    const termId = document.getElementById('termSelect').value;
    window.location.href = `{{ route('analytics.dashboard') }}?term_id=${termId}`;
}

// Initialize charts based on user role
document.addEventListener('DOMContentLoaded', function() {
    @if($user_role === 'super_admin')
        initializeAdminCharts();
    @elseif(in_array($user_role, ['subject_teacher', 'class_teacher']))
        initializeTeacherCharts();
    @elseif($user_role === 'student')
        initializeStudentCharts();
    @elseif($user_role === 'parent')
        initializeParentCharts();
    @endif
});

function createChart(canvasId, config) {
    const ctx = document.getElementById(canvasId);
    if (ctx && !charts[canvasId]) {
        charts[canvasId] = new Chart(ctx, config);
    }
}

function destroyChart(canvasId) {
    if (charts[canvasId]) {
        charts[canvasId].destroy();
        delete charts[canvasId];
    }
}

function updateChart(canvasId, data) {
    if (charts[canvasId]) {
        charts[canvasId].data = data;
        charts[canvasId].update();
    }
}

// Chart color schemes
const colorSchemes = {
    primary: ['#007bff', '#6c757d', '#28a745', '#dc3545', '#ffc107', '#17a2b8', '#6f42c1', '#fd7e14'],
    success: ['#28a745', '#20c997', '#17a2b8', '#6f42c1', '#fd7e14', '#ffc107', '#dc3545', '#6c757d'],
    warning: ['#ffc107', '#fd7e14', '#dc3545', '#6f42c1', '#17a2b8', '#20c997', '#28a745', '#6c757d'],
    info: ['#17a2b8', '#6f42c1', '#fd7e14', '#ffc107', '#dc3545', '#28a745', '#20c997', '#6c757d']
};

// Common chart configurations
const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'top',
        },
        tooltip: {
            mode: 'index',
            intersect: false,
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                display: true,
                color: '#e9ecef'
            }
        },
        x: {
            grid: {
                display: false
            }
        }
    }
};

// Export functionality
function exportChart(canvasId, filename) {
    const canvas = document.getElementById(canvasId);
    const url = canvas.toDataURL();
    const a = document.createElement('a');
    a.href = url;
    a.download = filename || 'chart.png';
    a.click();
}

// Print functionality
function printDashboard() {
    window.print();
}

// Real-time updates (if needed)
function startRealTimeUpdates() {
    setInterval(function() {
        // Update charts with fresh data
        // This would typically fetch new data via AJAX
    }, 300000); // 5 minutes
}
</script>
@endpush

@push('styles')
<style>
.chart-container {
    position: relative;
    height: 300px;
    margin-bottom: 20px;
}

.chart-container.large {
    height: 400px;
}

.chart-container.small {
    height: 200px;
}

.stats-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.stats-card .stats-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stats-card .stats-label {
    font-size: 0.9rem;
    opacity: 0.9;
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.analytics-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    border: 1px solid #e9ecef;
}

.analytics-card h5 {
    color: #495057;
    margin-bottom: 15px;
    font-weight: 600;
}

.performance-indicator {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    margin: 2px;
}

.performance-indicator.excellent {
    background-color: #d4edda;
    color: #155724;
}

.performance-indicator.good {
    background-color: #cce5ff;
    color: #004085;
}

.performance-indicator.average {
    background-color: #fff3cd;
    color: #856404;
}

.performance-indicator.poor {
    background-color: #f8d7da;
    color: #721c24;
}

.quick-stats {
    display: flex;
    justify-content: space-around;
    margin-bottom: 20px;
}

.quick-stat {
    text-align: center;
    padding: 10px;
}

.quick-stat .number {
    font-size: 1.5rem;
    font-weight: bold;
    color: #007bff;
}

.quick-stat .label {
    font-size: 0.9rem;
    color: #6c757d;
}

@media print {
    .no-print {
        display: none !important;
    }
    
    .chart-container {
        height: 250px;
    }
    
    .analytics-card {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}
</style>
@endpush
@endsection 