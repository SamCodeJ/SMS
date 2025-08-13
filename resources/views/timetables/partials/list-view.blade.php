<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Class</th>
                        <th>Room</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timetables as $entry)
                    <tr>
                        <td>{{ $entry->day_name }}</td>
                        <td>{{ $entry->time_range }}</td>
                        <td>{{ $entry->subject->name }}</td>
                        <td>{{ $entry->teacher->user->name }}</td>
                        <td>{{ $entry->class->name }} {{ $entry->class->section }}</td>
                        <td>{{ $entry->room_number ?? 'Not assigned' }}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewEntry({{ $entry->id }})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-success" onclick="editEntry({{ $entry->id }})">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No timetable entries found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bulk Actions -->
@if($timetables->count() > 0)
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                            <label class="form-check-label" for="selectAll">
                                Select All
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm" onclick="bulkAction('activate')">
                                <i class="fas fa-check"></i> Activate Selected
                            </button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="bulkAction('deactivate')">
                                <i class="fas fa-pause"></i> Deactivate Selected
                            </button>
                            <button type="button" class="btn btn-info btn-sm" onclick="bulkAction('publish')">
                                <i class="fas fa-upload"></i> Publish Selected
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="bulkAction('delete')">
                                <i class="fas fa-trash"></i> Delete Selected
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function viewEntry(entryId) {
    fetch(`/timetables/${entryId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showEntryModal(data.timetable);
            } else {
                showAlert('error', 'Could not load entry details');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while loading entry details');
        });
}

function editEntry(entryId) {
    window.location.href = `/timetables/${entryId}/edit`;
}

function deleteEntry(entryId) {
    if (confirm('Are you sure you want to delete this timetable entry?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/timetables/${entryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                location.reload();
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while deleting the entry');
        });
    }
}

function showEntryModal(entry) {
    const modalHtml = `
        <div class="modal fade" id="entryModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Timetable Entry Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Basic Information</h6>
                                <p><strong>Subject:</strong> ${entry.subject.name}</p>
                                <p><strong>Teacher:</strong> ${entry.teacher.user.name}</p>
                                <p><strong>Class:</strong> ${entry.class.name} ${entry.class.section}</p>
                                <p><strong>Day:</strong> ${entry.day_name}</p>
                                <p><strong>Time:</strong> ${entry.time_range}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Additional Details</h6>
                                <p><strong>Room:</strong> ${entry.room_number || 'Not specified'}</p>
                                <p><strong>Period:</strong> ${entry.period_number}</p>
                                <p><strong>Type:</strong> ${entry.period_type}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge ${entry.is_active ? 'bg-success' : 'bg-danger'}">
                                        ${entry.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </p>
                                <p><strong>Version:</strong> ${entry.version || '1.0'}</p>
                            </div>
                        </div>
                        ${entry.notes ? `<div class="mt-3"><h6>Notes</h6><p>${entry.notes}</p></div>` : ''}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="editEntry(${entry.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal
    const existingModal = document.getElementById('entryModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add new modal
    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const modal = new bootstrap.Modal(document.getElementById('entryModal'));
    modal.show();
    
    // Clean up when hidden
    document.getElementById('entryModal').addEventListener('hidden.bs.modal', function() {
        this.remove();
    });
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('input[name="selected_entries[]"]');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function bulkAction(action) {
    const checkboxes = document.querySelectorAll('input[name="selected_entries[]"]:checked');
    const selectedIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        showAlert('warning', 'Please select at least one entry');
        return;
    }
    
    let confirmMessage = '';
    switch (action) {
        case 'delete':
            confirmMessage = `Are you sure you want to delete ${selectedIds.length} selected entries?`;
            break;
        case 'activate':
            confirmMessage = `Are you sure you want to activate ${selectedIds.length} selected entries?`;
            break;
        case 'deactivate':
            confirmMessage = `Are you sure you want to deactivate ${selectedIds.length} selected entries?`;
            break;
        case 'publish':
            confirmMessage = `Are you sure you want to publish ${selectedIds.length} selected entries?`;
            break;
    }
    
    if (confirm(confirmMessage)) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch('/timetables/bulk-operation', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                operation: action,
                timetable_ids: selectedIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                location.reload();
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while performing the bulk operation');
        });
    }
}

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endpush 