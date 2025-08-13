@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-bullhorn me-2"></i>
                        Communications & Announcements
                    </h4>
                    @if(auth()->user()->hasAnyRole(['super_admin', 'class_teacher', 'subject_teacher']))
                        <a href="{{ route('communications.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            Create Communication
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <select name="type" class="form-select" onchange="filterCommunications()">
                                <option value="all">All Types</option>
                                <option value="announcement" {{ request('type') == 'announcement' ? 'selected' : '' }}>Announcements</option>
                                <option value="notice" {{ request('type') == 'notice' ? 'selected' : '' }}>Notices</option>
                                <option value="reminder" {{ request('type') == 'reminder' ? 'selected' : '' }}>Reminders</option>
                                <option value="emergency" {{ request('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>Events</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="priority" class="form-select" onchange="filterCommunications()">
                                <option value="all">All Priorities</option>
                                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>
                    </div>

                    <!-- Communications List -->
                    @if($communications->count() > 0)
                        <div class="row">
                            @foreach($communications as $communication)
                                <div class="col-12 mb-3">
                                    <div class="card communication-card {{ $communication->priority === 'urgent' ? 'border-danger' : ($communication->priority === 'high' ? 'border-warning' : '') }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <h5 class="card-title mb-0 me-3">
                                                            <a href="{{ route('communications.show', $communication) }}" class="text-decoration-none">
                                                                {{ $communication->title }}
                                                            </a>
                                                        </h5>
                                                        
                                                        <!-- Type Badge -->
                                                        <span class="badge bg-secondary me-2">
                                                            {{ ucfirst($communication->type) }}
                                                        </span>
                                                        
                                                        <!-- Priority Badge -->
                                                        @if($communication->priority === 'urgent')
                                                            <span class="badge bg-danger me-2">
                                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                                Urgent
                                                            </span>
                                                        @elseif($communication->priority === 'high')
                                                            <span class="badge bg-warning me-2">
                                                                High Priority
                                                            </span>
                                                        @endif
                                                        
                                                        <!-- Acknowledgment Required -->
                                                        @if($communication->requires_acknowledgment)
                                                            <span class="badge bg-info me-2">
                                                                <i class="fas fa-check-circle me-1"></i>
                                                                Requires Acknowledgment
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <p class="card-text text-muted mb-2">
                                                        {{ Str::limit(strip_tags($communication->message), 200) }}
                                                    </p>
                                                    
                                                    <div class="d-flex align-items-center text-muted small">
                                                        <i class="fas fa-user me-1"></i>
                                                        <span class="me-3">{{ $communication->sender->name }}</span>
                                                        
                                                        <i class="fas fa-clock me-1"></i>
                                                        <span class="me-3">{{ $communication->created_at->diffForHumans() }}</span>
                                                        
                                                        @if($communication->attachments && count($communication->attachments) > 0)
                                                            <i class="fas fa-paperclip me-1"></i>
                                                            <span class="me-3">{{ count($communication->attachments) }} attachment(s)</span>
                                                        @endif
                                                        
                                                        @if($communication->expires_at)
                                                            <i class="fas fa-calendar-times me-1"></i>
                                                            <span class="me-3">Expires: {{ $communication->expires_at->format('M d, Y') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="flex-shrink-0 ms-3">
                                                    <a href="{{ route('communications.show', $communication) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye me-1"></i>
                                                        View
                                                    </a>
                                                    
                                                    @if($communication->sender_id === auth()->id() || auth()->user()->hasRole('super_admin'))
                                                        <div class="btn-group ms-2">
                                                            <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                                <i class="fas fa-cog"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item" href="{{ route('communications.edit', $communication) }}">
                                                                    <i class="fas fa-edit me-2"></i>Edit
                                                                </a></li>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('communications.destroy', $communication) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this communication?')">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="fas fa-trash me-2"></i>Delete
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $communications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-bullhorn fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">No communications found</h5>
                            <p class="text-muted mb-4">
                                @if(auth()->user()->hasAnyRole(['super_admin', 'class_teacher', 'subject_teacher']))
                                    Create your first communication to start engaging with your school community.
                                @else
                                    There are no communications available at the moment.
                                @endif
                            </p>
                            @if(auth()->user()->hasAnyRole(['super_admin', 'class_teacher', 'subject_teacher']))
                                <a href="{{ route('communications.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>
                                    Create Communication
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterCommunications() {
    const type = document.querySelector('select[name="type"]').value;
    const priority = document.querySelector('select[name="priority"]').value;
    
    const params = new URLSearchParams();
    if (type !== 'all') params.append('type', type);
    if (priority !== 'all') params.append('priority', priority);
    
    const url = '{{ route("communications.index") }}' + (params.toString() ? '?' + params.toString() : '');
    window.location.href = url;
}
</script>

<style>
.communication-card {
    transition: all 0.2s ease;
}

.communication-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.badge {
    font-size: 0.7rem;
}
</style>
@endsection 