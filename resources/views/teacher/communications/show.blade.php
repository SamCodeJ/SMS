@extends('layouts.teacher')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <!-- Header with Back Button -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <a href="{{ route('teacher.communications.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">{{ $communication->title }}</h4>
                        <div class="d-flex align-items-center text-muted small">
                            <span class="badge bg-{{ $communication->priority === 'high' ? 'danger' : ($communication->priority === 'medium' ? 'warning' : 'success') }} me-2">
                                {{ ucfirst($communication->priority) }}
                            </span>
                            <i class="fas fa-clock me-1"></i>
                            {{ $communication->created_at->format('M j, Y g:i A') }}
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if($communication->sender_id === auth()->id())
                        <a href="{{ route('teacher.communications.edit', $communication) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                    @endif
                </div>
            </div>

            <!-- Main Content Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- Sender Info -->
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                        <div class="avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold">{{ $communication->sender->name }}</h6>
                            <div class="text-muted small">
                                <i class="fas fa-envelope me-1"></i>{{ $communication->sender->email }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-tag me-1"></i>{{ ucfirst($communication->type) }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-light text-dark border">{{ $communication->target_audience }}</div>
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div class="mb-4">
                        <div class="message-content bg-light rounded p-3">
                            {!! nl2br(e($communication->message)) !!}
                        </div>
                    </div>

                    <!-- Attachments -->
                    @if(!empty($communication->attachments))
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="fas fa-paperclip me-2"></i>Attachments ({{ count($communication->attachments) }})
                            </h6>
                            <div class="row g-3">
                                @foreach($communication->attachments as $attachment)
                                    <div class="col-md-6 col-lg-4">
                                        <div class="attachment-card border rounded p-3 h-100">
                                            <div class="d-flex align-items-center">
                                                <div class="attachment-icon bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-file text-white"></i>
                                                </div>
                                                <div class="flex-grow-1 min-w-0">
                                                    <div class="text-truncate fw-medium">{{ $attachment['original_name'] ?? basename($attachment['file_path'] ?? '') }}</div>
                                                    <div class="text-muted small">{{ number_format(($attachment['file_size'] ?? 0) / 1024, 1) }} KB</div>
                                                </div>
                                                <a href="{{ url('files/' . ($attachment['file_path'] ?? '')) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Communication Details -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="form-label fw-bold text-muted small mb-1">Target Classes</label>
                                <div class="text-dark">
                                    @if(!empty($communication->target_classes))
                                        @foreach($communication->target_classes as $classId)
                                            @php $class = \App\Models\SchoolClass::find($classId) @endphp
                                            @if($class)
                                                <span class="badge bg-info me-1">{{ $class->name }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-muted">All Classes</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <label class="form-label fw-bold text-muted small mb-1">Expires</label>
                                <div class="text-dark">
                                    @if($communication->expires_at)
                                        {{ $communication->expires_at->format('M j, Y g:i A') }}
                                    @else
                                        <span class="text-muted">No expiration</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acknowledgment Section -->
            @if($communication->requires_acknowledgment)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-check-circle me-2 text-success"></i>Acknowledgment Required
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        @if($userAcknowledgment && $userAcknowledgment->acknowledged_at)
                            <div class="alert alert-success border-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Acknowledged!</h6>
                                        <p class="mb-1 small">You acknowledged this communication on {{ $userAcknowledgment->acknowledged_at->format('F j, Y \a\t g:i A') }}</p>
                                        @if($userAcknowledgment->response)
                                            <small class="text-muted">Your response: "{{ $userAcknowledgment->response }}"</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <form action="{{ route('teacher.communications.acknowledge', $communication) }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label for="response" class="form-label fw-bold">
                                            <i class="fas fa-comment me-1"></i>Optional Response
                                        </label>
                                        <textarea name="response" id="response" class="form-control" rows="3" 
                                                  placeholder="Add any comments or feedback about this communication..."></textarea>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-check-circle me-2"></i>Acknowledge
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Recipients List (for sender) -->
            @if($communication->sender_id === auth()->id() && $communication->acknowledgments->count() > 0)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-light border-0">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="fas fa-users me-2"></i>Recipients & Acknowledgments
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3 fw-bold">Recipient</th>
                                        <th class="border-0 px-4 py-3 fw-bold">Role</th>
                                        <th class="border-0 px-4 py-3 fw-bold">Status</th>
                                        <th class="border-0 px-4 py-3 fw-bold">Acknowledged At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($communication->acknowledgments as $acknowledgment)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-secondary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                        <i class="fas fa-user text-white small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $acknowledgment->user->name }}</div>
                                                        <div class="text-muted small">{{ $acknowledgment->user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="badge bg-light text-dark">{{ $acknowledgment->user->roles->first()->name ?? 'N/A' }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($acknowledgment->acknowledged_at)
                                                    <span class="badge bg-success">Acknowledged</span>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($acknowledgment->acknowledged_at)
                                                    <div class="text-success small">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        {{ $acknowledgment->acknowledged_at->format('M j, Y g:i A') }}
                                                    </div>
                                                @else
                                                    <span class="text-muted small">Not acknowledged</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.attachment-card {
    transition: all 0.2s ease;
    background: #f8f9fa;
}

.attachment-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.attachment-icon {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.message-content {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-left: 4px solid #667eea;
}

.detail-item {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
}

.card {
    border-radius: 1rem;
    overflow: hidden;
}

.btn {
    border-radius: 0.5rem;
    font-weight: 500;
}

.badge {
    border-radius: 0.375rem;
    font-weight: 500;
}
</style>
@endsection 