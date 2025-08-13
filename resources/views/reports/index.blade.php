@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Report Builder</h3>
                    <div class="btn-group">
                        <a href="{{ route('reports.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create New Report
                        </a>
                        <a href="{{ route('reports.templates') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-th-large"></i> Templates
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">My Reports</h5>
                            <h2 class="mb-0">{{ $myReports->total() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-bar fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Shared Reports</h5>
                            <h2 class="mb-0">{{ $sharedReports->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-share-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Public Reports</h5>
                            <h2 class="mb-0">{{ $publicReports->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-globe fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Recent Executions</h5>
                            <h2 class="mb-0">{{ $recentExecutions->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-play fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- My Reports -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">My Reports</h4>
                </div>
                <div class="card-body">
                    @if($myReports->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No reports created yet</h5>
                            <p class="text-muted">Create your first report to get started with data analysis.</p>
                            <a href="{{ route('reports.create') }}" class="btn btn-primary">Create Your First Report</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Template</th>
                                        <th>Last Modified</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myReports as $report)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <i class="fas fa-chart-line text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $report->name }}</h6>
                                                    @if($report->description)
                                                        <small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst($report->category) }}</span>
                                        </td>
                                        <td>
                                            @if($report->template)
                                                <span class="badge bg-info">{{ $report->template->name }}</span>
                                            @else
                                                <span class="text-muted">Custom</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $report->updated_at->format('M d, Y') }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('reports.show', $report) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-outline-secondary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-success btn-sm" onclick="executeReport({{ $report->id }})">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteReport({{ $report->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            {{ $myReports->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Shared Reports -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Shared with Me</h5>
                </div>
                <div class="card-body">
                    @if($sharedReports->isEmpty())
                        <p class="text-muted">No reports shared with you yet.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($sharedReports->take(5) as $report)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $report->name }}</h6>
                                        <small class="text-muted">by {{ $report->creator->name }}</small>
                                    </div>
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if($sharedReports->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('reports.shared') }}" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Public Reports -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title">Public Reports</h5>
                </div>
                <div class="card-body">
                    @if($publicReports->isEmpty())
                        <p class="text-muted">No public reports available.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($publicReports->take(5) as $report)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $report->name }}</h6>
                                        <small class="text-muted">by {{ $report->creator->name }}</small>
                                    </div>
                                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if($publicReports->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('reports.public') }}" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Recent Executions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Recent Executions</h5>
                </div>
                <div class="card-body">
                    @if($recentExecutions->isEmpty())
                        <p class="text-muted">No recent executions.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($recentExecutions->take(5) as $execution)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $execution->report->name }}</h6>
                                        <small class="text-muted">{{ $execution->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-{{ $execution->getStatusBadgeColor() }}">
                                            {{ ucfirst($execution->status) }}
                                        </span>
                                        @if($execution->status === 'completed' && $execution->file_path)
                                            <a href="{{ route('reports.download', $execution) }}" class="btn btn-sm btn-outline-primary ms-1">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Execute Report Modal -->
<div class="modal fade" id="executeReportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Execute Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="executeReportForm">
                    <div class="mb-3">
                        <label class="form-label">Export Format</label>
                        <select name="format" class="form-select" required>
                            <option value="json">Preview (JSON)</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Parameters (Optional)</label>
                        <textarea name="parameters" class="form-control" rows="3" 
                                  placeholder='{"start_date": "2024-01-01", "end_date": "2024-12-31"}'></textarea>
                        <small class="form-text text-muted">Enter parameters as JSON format</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmExecuteReport()">
                    <i class="fas fa-play"></i> Execute Report
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let selectedReportId = null;

function executeReport(reportId) {
    selectedReportId = reportId;
    new bootstrap.Modal(document.getElementById('executeReportModal')).show();
}

function confirmExecuteReport() {
    if (!selectedReportId) return;
    
    const form = document.getElementById('executeReportForm');
    const formData = new FormData(form);
    const data = {
        format: formData.get('format'),
        parameters: formData.get('parameters') ? JSON.parse(formData.get('parameters')) : {}
    };
    
    fetch(`/reports/${selectedReportId}/execute`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.result.download_url) {
                window.open(data.result.download_url, '_blank');
            } else {
                alert('Report executed successfully!');
            }
            bootstrap.Modal.getInstance(document.getElementById('executeReportModal')).hide();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while executing the report');
    });
}

function deleteReport(reportId) {
    if (confirm('Are you sure you want to delete this report?')) {
        fetch(`/reports/${reportId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the report');
        });
    }
}
</script>
@endpush 