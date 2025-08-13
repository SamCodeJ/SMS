@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Conversations
                    </h4>
                    <a href="{{ route('conversations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Start Conversation
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <select name="type" class="form-select" onchange="filterConversations()">
                                <option value="all">All Types</option>
                                <option value="direct" {{ request('type') == 'direct' ? 'selected' : '' }}>Direct Messages</option>
                                <option value="group" {{ request('type') == 'group' ? 'selected' : '' }}>Group Conversations</option>
                                <option value="parent_teacher" {{ request('type') == 'parent_teacher' ? 'selected' : '' }}>Parent-Teacher</option>
                                <option value="class_discussion" {{ request('type') == 'class_discussion' ? 'selected' : '' }}>Class Discussions</option>
                            </select>
                        </div>
                    </div>

                    <!-- Conversations List -->
                    @if($conversations->count() > 0)
                        <div class="row">
                            @foreach($conversations as $conversation)
                                <div class="col-12 mb-3">
                                    <div class="card conversation-card {{ $conversation->unread_count > 0 ? 'border-primary' : '' }}">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <h6 class="card-title mb-0 me-3">
                                                            <a href="{{ route('conversations.show', $conversation) }}" class="text-decoration-none">
                                                                {{ $conversation->title }}
                                                            </a>
                                                        </h6>
                                                        
                                                        <!-- Type Badge -->
                                                        <span class="badge bg-secondary me-2">
                                                            {{ ucfirst(str_replace('_', ' ', $conversation->type)) }}
                                                        </span>
                                                        
                                                        <!-- Unread Count -->
                                                        @if($conversation->unread_count > 0)
                                                            <span class="badge bg-primary me-2">
                                                                {{ $conversation->unread_count }} unread
                                                            </span>
                                                        @endif
                                                        
                                                        <!-- Encryption Badge -->
                                                        @if($conversation->is_encrypted)
                                                            <span class="badge bg-success me-2">
                                                                <i class="fas fa-lock me-1"></i>
                                                                Encrypted
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Latest Message Preview -->
                                                    @if($conversation->latestMessage)
                                                        <p class="text-muted mb-2 small">
                                                            <strong>{{ $conversation->latestMessage->sender->name }}:</strong>
                                                            {{ Str::limit($conversation->latestMessage->excerpt, 100) }}
                                                        </p>
                                                    @endif
                                                    
                                                    <!-- Participants -->
                                                    <div class="d-flex align-items-center text-muted small">
                                                        <i class="fas fa-users me-1"></i>
                                                        <span class="me-3">
                                                            {{ $conversation->getParticipantUsers()->pluck('name')->join(', ') }}
                                                        </span>
                                                        
                                                        @if($conversation->last_message_at)
                                                            <i class="fas fa-clock me-1"></i>
                                                            <span>{{ $conversation->last_message_at->diffForHumans() }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="flex-shrink-0 ms-3">
                                                    <a href="{{ route('conversations.show', $conversation) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye me-1"></i>
                                                        Open
                                                    </a>
                                                    
                                                    <div class="btn-group ms-2">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                            <i class="fas fa-cog"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <form action="{{ route('conversations.archive', $conversation) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    <button type="submit" class="dropdown-item">
                                                                        <i class="fas fa-archive me-2"></i>Archive
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $conversations->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-comments fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">No conversations found</h5>
                            <p class="text-muted mb-4">Start a conversation with your colleagues, students, or parents.</p>
                            <a href="{{ route('conversations.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Start Your First Conversation
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterConversations() {
    const type = document.querySelector('select[name="type"]').value;
    
    const params = new URLSearchParams();
    if (type !== 'all') params.append('type', type);
    
    const url = '{{ route("conversations.index") }}' + (params.toString() ? '?' + params.toString() : '');
    window.location.href = url;
}
</script>

<style>
.conversation-card {
    transition: all 0.2s ease;
}

.conversation-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.badge {
    font-size: 0.7rem;
}
</style>
@endsection 