@extends('layouts.teacher')

@section('title', 'Create Timetable')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">
                        <i class="fas fa-plus-circle"></i> Create Timetable
                    </h3>
                    <nav aria-label="breadcrumb" class="ms-auto">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('timetables.index') }}">Timetables</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </nav>
                </div>

                <div class="card-body">
                    <form id="timetableForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Class</label>
                                    <select class="form-select" name="class_id" required>
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }} {{ $class->section }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Subject</label>
                                    <select class="form-select" name="subject_id" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Teacher</label>
                                    <select class="form-select" name="teacher_id" required>
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Day</label>
                                    <select class="form-select" name="day_of_week" required>
                                        <option value="">Select Day</option>
                                        <option value="1">Monday</option>
                                        <option value="2">Tuesday</option>
                                        <option value="3">Wednesday</option>
                                        <option value="4">Thursday</option>
                                        <option value="5">Friday</option>
                                        <option value="6">Saturday</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" class="form-control" name="start_time" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">End Time</label>
                                    <input type="time" class="form-control" name="end_time" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Room</label>
                                    <select class="form-select" name="room_number">
                                        <option value="">Select Room</option>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room }}">{{ $room }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Period Number</label>
                                    <input type="number" class="form-control" name="period_number" min="1" required>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="academic_term_id" value="{{ $academicTerms->first()->id ?? 1 }}">
                        <input type="hidden" name="period_type" value="regular">
                        
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Timetable Entry
                            </button>
                            <a href="{{ route('timetables.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Entry Details Modal -->
<div class="modal fade" id="entryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Timetable Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="entryForm">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" id="modal_day" name="day_of_week">
                    <input type="hidden" id="modal_start_time" name="start_time">
                    <input type="hidden" id="modal_end_time" name="end_time">
                    <input type="hidden" name="academic_term_id" value="{{ $academicTerms->first()->id ?? '' }}">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Class</label>
                                <select class="form-select" name="class_id" required>
                                    <option value="">Select Class</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }} {{ $class->section }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-select" name="subject_id" required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Teacher</label>
                                <select class="form-select" name="teacher_id" required>
                                    <option value="">Select Teacher</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Room</label>
                                <select class="form-select" name="room_number">
                                    <option value="">Select Room</option>
                                    @foreach($rooms as $room)
                                        <option value="{{ $room }}">{{ $room }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Period Number</label>
                                <input type="number" class="form-control" name="period_number" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Period Type</label>
                                <select class="form-select" name="period_type">
                                    <option value="regular">Regular</option>
                                    <option value="break">Break</option>
                                    <option value="lunch">Lunch</option>
                                    <option value="assembly">Assembly</option>
                                    <option value="sports">Sports</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Color</label>
                                <input type="color" class="form-control form-control-color" name="color_code" value="#3498db">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="recurring" id="recurring" checked>
                        <label class="form-check-label" for="recurring">
                            Recurring weekly
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timetable-builder .timetable-cell {
    min-height: 80px;
    position: relative;
    padding: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.timetable-builder .timetable-cell:hover {
    background-color: #f8f9fa;
}

.drop-zone {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed #dee2e6;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.drop-zone:hover {
    border-color: #007bff;
    background-color: rgba(0, 123, 255, 0.1);
}

.timetable-entry {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px;
    border-radius: 4px;
    font-size: 0.85em;
    position: relative;
    cursor: pointer;
    transition: all 0.3s ease;
}

.timetable-entry:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.time-slot {
    width: 100px;
    font-weight: bold;
    text-align: center;
    background-color: #e9ecef;
}

.day-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: bold;
    text-align: center;
    padding: 10px;
}
</style>
@endpush

@push('scripts')
<script>
let currentType = '{{ $type }}';
let currentTargetId = '{{ $targetId }}';

function switchType(type) {
    currentType = type;
    window.location.href = `{{ route('timetables.create') }}?type=${type}`;
}

function loadExistingTimetable() {
    const targetId = document.getElementById('targetSelector').value;
    if (targetId) {
        window.location.href = `{{ route('timetables.create') }}?type=${currentType}&target_id=${targetId}`;
    }
}

function openEntryForm(day, startTime, endTime) {
    document.getElementById('modal_day').value = day;
    document.getElementById('modal_start_time').value = startTime;
    document.getElementById('modal_end_time').value = endTime;
    
    const modal = new bootstrap.Modal(document.getElementById('entryModal'));
    modal.show();
}

// Form submissions
document.getElementById('entryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    submitTimetableEntry(this);
});

document.getElementById('timetableForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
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
            alert('Timetable entry created successfully!');
            window.location.href = '/timetables';
        } else {
            alert('Error: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while creating the entry');
    });
});

function submitTimetableEntry(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Add default values
    data.period_type = data.period_type || 'regular';
    data.recurring = data.recurring ? true : false;
    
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
            
            // Close modal if open
            const modal = bootstrap.Modal.getInstance(document.getElementById('entryModal'));
            if (modal) {
                modal.hide();
            }
            
            // Reset forms
            form.reset();
            
            // Add entry to grid
            addEntryToGrid(result.timetable);
            
        } else {
            showAlert('error', result.message);
            if (result.conflicts) {
                showConflictDialog(result.conflicts);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'An error occurred while creating the entry');
    });
}

function addEntryToGrid(entry) {
    const cell = document.querySelector(`[data-day="${entry.day_of_week}"][data-time="${entry.start_time}"]`);
    if (cell) {
        const entryDiv = document.createElement('div');
        entryDiv.className = 'timetable-entry';
        entryDiv.style.backgroundColor = entry.color_code || '#3498db';
        entryDiv.innerHTML = `
            <div class="fw-bold">${entry.subject.name}</div>
            <div class="small">${entry.teacher.user.name}</div>
            ${entry.room_number ? `<div class="small">Room: ${entry.room_number}</div>` : ''}
        `;
        
        cell.innerHTML = '';
        cell.appendChild(entryDiv);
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

function showConflictDialog(conflicts) {
    let message = 'Conflicts detected:\n';
    conflicts.forEach(conflict => {
        message += `- ${conflict.message}\n`;
    });
    alert(message);
}
</script>
@endpush 