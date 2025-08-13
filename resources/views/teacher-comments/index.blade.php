@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Teacher Comments</h1>
                <div class="btn-group">
                    <a href="{{ route('teacher-comments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Comment
                    </a>
                    <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('teacher-comments.bulk-create') }}">
                            <i class="fas fa-layer-group"></i> Bulk Add Comments
                        </a></li>
                    </ul>
                </div>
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

                        <div class="col-md-2">
                            <label for="comment_type" class="form-label">Comment Type</label>
                            <select name="comment_type" id="comment_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="subject" {{ request('comment_type') == 'subject' ? 'selected' : '' }}>Subject</option>
                                <option value="class_teacher" {{ request('comment_type') == 'class_teacher' ? 'selected' : '' }}>Class Teacher</option>
                                <option value="head_teacher" {{ request('comment_type') == 'head_teacher' ? 'selected' : '' }}>Head Teacher</option>
                                <option value="general" {{ request('comment_type') == 'general' ? 'selected' : '' }}>General</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="subject_id" class="form-label">Subject</label>
                            <select name="subject_id" id="subject_id" class="form-select">
                                <option value="">All Subjects</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="approved" class="form-label">Status</label>
                            <select name="approved" id="approved" class="form-select">
                                <option value="">All Status</option>
                                <option value="1" {{ request('approved') == '1' ? 'selected' : '' }}>Approved</option>
                                <option value="0" {{ request('approved') == '0' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="submit" class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <a href="{{ route('teacher-comments.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Comments List -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Comments ({{ $comments->total() }})</h5>
                </div>
                <div class="card-body p-0">
                    @if($comments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Student</th>
                                        <th>Term</th>
                                        <th>Type</th>
                                        <th>Subject</th>
                                        <th>Comment</th>
                                        <th>Conduct</th>
                                        <th>Effort</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comments as $comment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $comment->student->user->profile_photo_url ?? 'https://via.placeholder.com/40' }}" 
                                                             alt="{{ $comment->student->user->name }}" 
                                                             class="rounded-circle" width="40" height="40">
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $comment->student->user->name }}</div>
                                                        <small class="text-muted">{{ $comment->student->admission_number }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $comment->academicTerm->name }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucwords(str_replace('_', ' ', $comment->comment_type)) }}</span>
                                            </td>
                                            <td>
                                                @if($comment->subject)
                                                    {{ $comment->subject->name }}
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div style="max-width: 300px;">
                                                    <p class="mb-1">{{ Str::limit($comment->comment, 100) }}</p>
                                                    @if($comment->recommendation)
                                                        <small class="text-muted">
                                                            <strong>Rec:</strong> {{ Str::limit($comment->recommendation, 50) }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                @if($comment->conduct_grade)
                                                    <span class="badge bg-info">{{ $comment->conduct_grade }}/5</span>
                                                    <small class="d-block text-muted">{{ $comment->formatted_conduct_grade }}</small>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($comment->effort_grade)
                                                    <span class="badge bg-warning">{{ $comment->effort_grade }}/5</span>
                                                    <small class="d-block text-muted">{{ $comment->formatted_effort_grade }}</small>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($comment->approved)
                                                    <span class="badge bg-success">Approved</span>
                                                    @if($comment->approvedBy)
                                                        <small class="d-block text-muted">by {{ $comment->approvedBy->name }}</small>
                                                    @endif
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                                                <a href="{{ route('teacher-comments.edit', $comment) }}" 
                               class="btn btn-outline-warning" @tooltipCrud('edit', 'comment')>
                                <i class="fas fa-edit"></i>
                            </a>
                                                    
                                                    @if(!$comment->approved)
                                                        <form method="POST" action="{{ route('teacher-comments.approve', $comment) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success" title="Approve">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form method="POST" action="{{ route('teacher-comments.unapprove', $comment) }}" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-secondary" title="Remove Approval">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            onclick="confirmDelete({{ $comment->id }})" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer">
                            {{ $comments->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Comments Found</h5>
                            <p class="text-muted">No teacher comments match your current filters.</p>
                            <a href="{{ route('teacher-comments.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Your First Comment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this teacher comment? This action cannot be undone.</p>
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
function confirmDelete(commentId) {
    const form = document.getElementById('deleteForm');
    form.action = `{{ url('teacher-comments') }}/${commentId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
@endpush 