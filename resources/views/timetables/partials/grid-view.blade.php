<div class="timetable-grid">
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="time-slot">Time</th>
                    <th class="day-header">Monday</th>
                    <th class="day-header">Tuesday</th>
                    <th class="day-header">Wednesday</th>
                    <th class="day-header">Thursday</th>
                    <th class="day-header">Friday</th>
                    <th class="day-header">Saturday</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timeSlots as $slot)
                <tr>
                    <td class="time-slot">
                        <strong>{{ $slot['display'] }}</strong>
                    </td>
                    @for($day = 1; $day <= 6; $day++)
                    <td class="timetable-cell" data-day="{{ $day }}" data-time="{{ $slot['start'] }}">
                        @if(isset($timetableGrid[$day]))
                            @foreach($timetableGrid[$day] as $entry)
                                @if($entry->start_time->format('H:i') === $slot['start'])
                                <div class="timetable-entry" 
                                     draggable="true"
                                     data-entry-id="{{ $entry->id }}"
                                     style="background-color: {{ $entry->color_code ?? '#3498db' }}">
                                    <div class="fw-bold">{{ $entry->subject->name }}</div>
                                    <div class="small">{{ $entry->teacher->user->name }}</div>
                                    @if($entry->room_number)
                                        <div class="small">Room: {{ $entry->room_number }}</div>
                                    @endif
                                </div>
                                @endif
                            @endforeach
                        @endif
                    </td>
                    @endfor
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Add Form -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Add Entry</h5>
            </div>
            <div class="card-body">
                <form id="quickAddForm" class="row g-3">
                    @csrf
                    <div class="col-md-2">
                        <select class="form-select" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }} {{ $class->section }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="subject_id" required>
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="teacher_id" required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <select class="form-select" name="day_of_week" required>
                            <option value="">Day</option>
                            <option value="1">Mon</option>
                            <option value="2">Tue</option>
                            <option value="3">Wed</option>
                            <option value="4">Thu</option>
                            <option value="5">Fri</option>
                            <option value="6">Sat</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <input type="time" class="form-control" name="start_time" required>
                    </div>
                    <div class="col-md-1">
                        <input type="time" class="form-control" name="end_time" required>
                    </div>
                    <div class="col-md-1">
                        <input type="text" class="form-control" name="room_number" placeholder="Room">
                    </div>
                    <div class="col-md-1">
                        <input type="number" class="form-control" name="period_number" placeholder="Period" min="1" required>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Entry Details Modal -->
<div class="modal fade" id="entryDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Timetable Entry Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="entryDetailsContent">
                <!-- Entry details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="editEntry()">Edit</button>
                <button type="button" class="btn btn-danger" onclick="deleteEntry()">Delete</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let draggedEntry = null;
let currentEntryId = null;

// Initialize drag and drop
document.addEventListener('DOMContentLoaded', function() {
    initializeDragAndDrop();
});

function initializeDragAndDrop() {
    // Make timetable entries draggable
    const entries = document.querySelectorAll('.timetable-entry');
    entries.forEach(entry => {
        entry.addEventListener('dragstart', handleDragStart);
        entry.addEventListener('dragend', handleDragEnd);
    });

    // Make cells droppable
    const cells = document.querySelectorAll('.timetable-cell');
    cells.forEach(cell => {
        cell.addEventListener('dragover', handleDragOver);
        cell.addEventListener('drop', handleDrop);
        cell.addEventListener('dragenter', handleDragEnter);
        cell.addEventListener('dragleave', handleDragLeave);
    });
}

function handleDragStart(e) {
    draggedEntry = e.target;
    e.target.style.opacity = '0.5';
    
    // Store the original position
    e.dataTransfer.setData('text/plain', '');
    e.dataTransfer.effectAllowed = 'move';
}

function handleDragEnd(e) {
    e.target.style.opacity = '1';
    draggedEntry = null;
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
}

function handleDragEnter(e) {
    e.preventDefault();
    e.target.classList.add('drag-over');
}

function handleDragLeave(e) {
    e.target.classList.remove('drag-over');
}

function handleDrop(e) {
    e.preventDefault();
    e.target.classList.remove('drag-over');
    
    if (draggedEntry && e.target.classList.contains('timetable-cell')) {
        const newDay = e.target.dataset.day;
        const newTime = e.target.dataset.time;
        const entryId = draggedEntry.dataset.entryId;
        
        // Check if the cell already has an entry at this time
        const existingEntry = e.target.querySelector('.timetable-entry');
        if (existingEntry && existingEntry !== draggedEntry) {
            showAlert('error', 'This time slot is already occupied');
            return;
        }
        
        // Move the entry visually
        e.target.appendChild(draggedEntry);
        
        // Update the entry in the database
        updateTimetableEntry(entryId, newDay, newTime);
    }
}

function updateTimetableEntry(entryId, day, time) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/timetables/${entryId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            day_of_week: parseInt(day),
            start_time: time
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', 'Timetable entry updated successfully');
        } else {
            showAlert('error', data.message);
            if (data.conflicts) {
                showConflictModal(data.conflicts);
            }
            location.reload(); // Reload to revert changes
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'An error occurred while updating the entry');
        location.reload();
    });
}

function showEntryDetails(entryId) {
    currentEntryId = entryId;
    
    fetch(`/timetables/${entryId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const entry = data.timetable;
                const content = `
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Subject:</strong> ${entry.subject.name}<br>
                            <strong>Teacher:</strong> ${entry.teacher.user.name}<br>
                            <strong>Class:</strong> ${entry.class.name} ${entry.class.section}
                        </div>
                        <div class="col-md-6">
                            <strong>Day:</strong> ${entry.day_name}<br>
                            <strong>Time:</strong> ${entry.time_range}<br>
                            <strong>Room:</strong> ${entry.room_number || 'Not specified'}
                        </div>
                    </div>
                    ${entry.notes ? `<div class="mt-3"><strong>Notes:</strong><br>${entry.notes}</div>` : ''}
                `;
                
                document.getElementById('entryDetailsContent').innerHTML = content;
                const modal = new bootstrap.Modal(document.getElementById('entryDetailsModal'));
                modal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Could not load entry details');
        });
}

function editEntry() {
    if (currentEntryId) {
        window.location.href = `/timetables/${currentEntryId}/edit`;
    }
}

function deleteEntry() {
    if (currentEntryId && confirm('Are you sure you want to delete this timetable entry?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/timetables/${currentEntryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'Timetable entry deleted successfully');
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

// Quick add form submission
document.getElementById('quickAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Add required fields
    data.academic_term_id = {{ $academicTerms->where('is_current', true)->first()->id ?? 1 }};
    data.period_type = 'regular';
    data.recurring = true;
    
    fetch('/timetables', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showAlert('success', result.message);
            this.reset();
            location.reload();
        } else {
            showAlert('error', result.message);
            if (result.conflicts) {
                showConflictModal(result.conflicts);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'An error occurred while creating the entry');
    });
});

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

function showConflictModal(conflicts) {
    let conflictHtml = '<div class="alert alert-warning"><h6>Conflicts detected:</h6><ul>';
    conflicts.forEach(conflict => {
        conflictHtml += `<li>${conflict.message}</li>`;
    });
    conflictHtml += '</ul></div>';
    
    // You can show this in a modal or alert
    alert('Conflicts detected: ' + conflicts.map(c => c.message).join(', '));
}
</script>

<style>
.drag-over {
    background-color: #e3f2fd !important;
    border: 2px dashed #2196f3 !important;
}

.timetable-entry {
    user-select: none;
}

.timetable-entry:hover {
    cursor: grab;
}

.timetable-entry:active {
    cursor: grabbing;
}
</style>
@endpush 