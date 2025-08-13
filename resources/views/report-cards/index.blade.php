@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Report Cards</h1>
                @can('create', App\Models\ReportCard::class)
                    <div class="btn-group">
                        <a href="{{ route('report-cards.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Generate Report Card
                        </a>
                        <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#bulkGenerateModal">
                                <i class="fas fa-layer-group"></i> Bulk Generate
                            </a></li>
                            <li><a class="dropdown-item" href="#" onclick="bulkGeneratePdfs()">
                                <i class="fas fa-file-pdf"></i> Bulk Generate PDFs
                            </a></li>
                        </ul>
                    </div>
                @endcan
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="academic_term_id" class="form-label">Academic Term</label>
                            <select name="academic_term_id" id="academic_term_id" class="form-select">
                                <option value="">All Terms</option>
                                @foreach($academicTerms as $term)
                                    <option value="{{ $term->id }}" {{ request('academic_term_id') == $term->id ? 'selected' : '' }}>
                                        {{ $term->name }} ({{ $term->academic_year }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="distributed" {{ request('status') == 'distributed' ? 'selected' : '' }}>Distributed</option>
                            </select>
                        </div>

                        @can('viewAny', App\Models\ReportCard::class)
                            <div class="col-md-3">
                                <label for="class_id" class="form-label">Class</label>
                                <select name="class_id" id="class_id" class="form-select">
                                    <option value="">All Classes</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endcan

                        <div class="col-md-3">
                            <label for="submit" class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Report Cards List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Report Cards ({{ $reportCards->total() }})</h5>
                    @if($reportCards->where('status', 'approved')->count() > 0)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">
                                Select All
                            </label>
                        </div>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($reportCards->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        @if($reportCards->where('status', 'approved')->count() > 0)
                                            <th width="50">
                                                <input type="checkbox" id="selectAllHeader" class="form-check-input">
                                            </th>
                                        @endif
                                        <th>Student</th>
                                        <th>Class</th>
                                        <th>Term</th>
                                        <th>Overall Grade</th>
                                        <th>Position</th>
                                        <th>Status</th>
                                        <th>Generated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reportCards as $reportCard)
                                        <tr>
                                            @if($reportCards->where('status', 'approved')->count() > 0)
                                                <td>
                                                    @if($reportCard->status === 'approved')
                                                        <input type="checkbox" class="form-check-input report-card-checkbox" value="{{ $reportCard->id }}">
                                                    @endif
                                                </td>
                                            @endif
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $reportCard->student->user->profile_photo_url ?? 'https://via.placeholder.com/40' }}" 
                                                             alt="{{ $reportCard->student->user->name }}" 
                                                             class="rounded-circle" width="40" height="40">
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $reportCard->student->user->name }}</div>
                                                        <small class="text-muted">{{ $reportCard->student->admission_number }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $reportCard->student->class_name }}</td>
                                            <td>{{ $reportCard->academicTerm->name }}</td>
                                            <td>
                                                @if($reportCard->overall_grade)
                                                    <span class="badge bg-primary">{{ $reportCard->overall_grade }}</span>
                                                    <small class="text-muted d-block">{{ number_format($reportCard->overall_average, 1) }}%</small>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($reportCard->class_position)
                                                    <span class="badge bg-info">{{ $reportCard->formatted_position }}</span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $reportCard->status_badge_class }}">
                                                    {{ ucfirst($reportCard->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $reportCard->created_at->format('M d, Y') }}<br>
                                                    by {{ $reportCard->generatedBy->name }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    @can('view', $reportCard)
                                                        <a href="{{ route('report-cards.show', $reportCard) }}" 
                                                           class="btn btn-outline-primary" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    @can('update', $reportCard)
                                                        <a href="{{ route('report-cards.edit', $reportCard) }}" 
                                                           class="btn btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    <a href="{{ route('report-cards.generate-pdf', $reportCard) }}" 
                                                       class="btn btn-outline-info" title="View/Generate PDF" target="_blank">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                    
                                                    @can('delete', $reportCard)
                                                        <button type="button" class="btn btn-outline-danger" 
                                                                onclick="confirmDelete({{ $reportCard->id }})" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer">
                            {{ $reportCards->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Report Cards Found</h5>
                            <p class="text-muted">No report cards match your current filters.</p>
                            @can('create', App\Models\ReportCard::class)
                                <a href="{{ route('report-cards.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Generate Your First Report Card
                                </a>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Generate Modal -->
@can('create', App\Models\ReportCard::class)
<div class="modal fade" id="bulkGenerateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Generate Report Cards</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkGenerateForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulk_academic_term_id" class="form-label">Academic Term *</label>
                        <select name="academic_term_id" id="bulk_academic_term_id" class="form-select" required>
                            <option value="">Select Term</option>
                            @foreach($academicTerms as $term)
                                <option value="{{ $term->id }}" {{ $currentTerm && $currentTerm->id == $term->id ? 'selected' : '' }}>
                                    {{ $term->name }} ({{ $term->academic_year }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_class_id" class="form-label">Class *</label>
                        <select name="class_id" id="bulk_class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bulk_template_version" class="form-label">Template Version</label>
                        <select name="template_version" id="bulk_template_version" class="form-select">
                            <option value="v1.0">Version 1.0 (Standard)</option>
                            <option value="v2.0">Version 2.0 (Detailed)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-cog"></i> Generate Report Cards
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this report card? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle select all checkboxes
    const selectAll = document.getElementById('selectAll');
    const selectAllHeader = document.getElementById('selectAllHeader');
    const checkboxes = document.querySelectorAll('.report-card-checkbox');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            if (selectAllHeader) selectAllHeader.checked = this.checked;
        });
    }
    
    if (selectAllHeader) {
        selectAllHeader.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            if (selectAll) selectAll.checked = this.checked;
        });
    }
    
    // Handle bulk generate form
    const bulkGenerateForm = document.getElementById('bulkGenerateForm');
    if (bulkGenerateForm) {
        bulkGenerateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
            
            fetch('{{ route("report-cards.bulk-generate") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred during bulk generation.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
});

function confirmDelete(reportCardId) {
    const form = document.getElementById('deleteForm');
    form.action = `{{ url('report-cards') }}/${reportCardId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function bulkGeneratePdfs() {
    const checkedBoxes = document.querySelectorAll('.report-card-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Please select at least one report card.');
        return;
    }
    
    const reportCardIds = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (confirm(`Generate PDFs for ${reportCardIds.length} selected report cards?`)) {
        // Open each PDF in a new tab
        reportCardIds.forEach(id => {
            window.open(`{{ url('report-cards') }}/${id}/generate-pdf`, '_blank');
        });
    }
}
</script>
@endpush 