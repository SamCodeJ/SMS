@extends('layouts.teacher')

@section('title', $conversation->title ?: 'Conversation')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Conversation Header -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="{{ $conversation->icon }} me-2"></i>
                            {{ $conversation->title ?: 'Conversation' }}
                        </h4>
                        <small class="text-muted">
                            {{ $conversation->type_label }} • {{ count($conversation->participants) }} participants
                            @if($conversation->is_encrypted)
                                <i class="fas fa-lock text-success ms-2" title="Encrypted conversation"></i>
                            @endif
                        </small>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('conversations.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        @if(!$conversation->isArchived())
                            <form action="{{ route('conversations.archive', $conversation) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-archive"></i> Archive
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Messages Container -->
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body" style="height: 60vh; overflow-y: auto;" id="messages-container">
                            @if($messages->count() > 0)
                                @foreach($messages as $message)
                                    <div class="message-item {{ $message->sender_id === auth()->id() ? 'message-sent' : 'message-received' }} mb-3">
                                        <div class="d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                                            <div class="message-bubble {{ $message->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 70%; padding: 12px; border-radius: 18px;">
                                                <!-- Message Header -->
                                                <div class="message-header mb-2">
                                                    <small class="fw-bold">{{ $message->sender->name }}</small>
                                                    <small class="text-muted ms-2">{{ $message->formatted_timestamp }}</small>
                                                    @if($message->priority !== 'normal')
                                                        <span class="badge bg-{{ $message->priority_badge_color }} ms-2">{{ ucfirst($message->priority) }}</span>
                                                    @endif
                                                    @if($message->edited_at)
                                                        <small class="text-muted ms-2">(edited)</small>
                                                    @endif
                                                </div>

                                                <!-- Reply to indicator -->
                                                @if($message->replyTo)
                                                    <div class="reply-to bg-secondary bg-opacity-10 p-2 rounded mb-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-reply me-1"></i>
                                                            Replying to {{ $message->replyTo->sender->name }}:
                                                        </small>
                                                        <div class="small">{{ $message->replyTo->excerpt }}</div>
                                                    </div>
                                                @endif

                                                <!-- Message Content -->
                                                <div class="message-content">
                                                    {!! nl2br(e($message->actual_content)) !!}
                                                </div>

                                                <!-- Attachments -->
                                                @if($message->hasAttachments())
                                                    <div class="attachments mt-2">
                                                        @foreach($message->messageAttachments as $attachment)
                                                            <div class="attachment-item d-flex align-items-center p-2 bg-white bg-opacity-10 rounded mb-1">
                                                                <i class="{{ $attachment->file_icon }} me-2"></i>
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-semibold">{{ $attachment->original_filename }}</div>
                                                                    <small class="text-muted">{{ $attachment->human_file_size }}</small>
                                                                </div>
                                                                <div class="btn-group btn-group-sm">
                                                                    @if($attachment->canPreview())
                                                                        <a href="{{ $attachment->preview_url }}" target="_blank" class="btn btn-outline-light btn-sm">
                                                                            <i class="fas fa-eye"></i>
                                                                        </a>
                                                                    @endif
                                                                    <a href="{{ $attachment->download_url }}" class="btn btn-outline-light btn-sm">
                                                                        <i class="fas fa-download"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <!-- Message Actions -->
                                                <div class="message-actions mt-2">
                                                    <button type="button" class="btn btn-link btn-sm p-0 me-2 reply-btn" data-message-id="{{ $message->id }}" data-sender-name="{{ $message->sender->name }}">
                                                        <i class="fas fa-reply"></i> Reply
                                                    </button>
                                                    @if($message->sender_id === auth()->id() && $message->canBeEdited())
                                                        <button type="button" class="btn btn-link btn-sm p-0 me-2 edit-btn" data-message-id="{{ $message->id }}" data-content="{{ $message->actual_content }}">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                    @endif
                                                    @if($message->sender_id === auth()->id() && $message->canBeDeleted())
                                                        <form action="{{ route('messages.delete', $message) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger" onclick="return confirm('Are you sure you want to delete this message?')">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Pagination -->
                                @if($messages->hasPages())
                                    <div class="d-flex justify-content-center">
                                        {{ $messages->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center text-muted py-5">
                                    <i class="fas fa-comments fa-3x mb-3"></i>
                                    <p>No messages yet. Start the conversation!</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-md-4">
                    <!-- Participants -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Participants ({{ count($participants) }})</h6>
                        </div>
                        <div class="card-body">
                            @foreach($participants as $participant)
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        {{ substr($participant->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $participant->name }}</div>
                                        <small class="text-muted">{{ $participant->email }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Conversation Info -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Conversation Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Type:</strong> {{ $conversation->type_label }}
                            </div>
                            <div class="mb-2">
                                <strong>Created:</strong> {{ $conversation->created_at->format('M j, Y g:i A') }}
                            </div>
                            <div class="mb-2">
                                <strong>Last Activity:</strong> 
                                {{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : 'No messages yet' }}
                            </div>
                            @if($conversation->is_encrypted)
                                <div class="mb-2">
                                    <i class="fas fa-lock text-success"></i>
                                    <span class="text-success">End-to-end encrypted</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Composition -->
            <div class="card mt-3">
                <div class="card-body">
                    <form action="{{ route('conversations.send-message', $conversation) }}" method="POST" enctype="multipart/form-data" id="message-form">
                        @csrf
                        <input type="hidden" name="reply_to_id" id="reply_to_id">
                        
                        <!-- Reply indicator -->
                        <div id="reply-indicator" class="alert alert-info" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span id="reply-text"></span>
                                <button type="button" class="btn-close" onclick="cancelReply()"></button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <textarea name="content" id="message-content" class="form-control" rows="3" placeholder="Type your message..." maxlength="10000" required></textarea>
                                <div class="form-text">
                                    <span id="message-char-count">0</span>/10,000 characters
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select name="priority" id="priority" class="form-select form-select-sm">
                                        <option value="low">Low</option>
                                        <option value="normal" selected>Normal</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label for="attachments" class="form-label">Attachments</label>
                                    <input type="file" name="attachments[]" id="attachments" class="form-control form-control-sm" multiple>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                @if($conversation->is_encrypted)
                                    <i class="fas fa-lock text-success"></i> Messages will be encrypted
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageContent = document.getElementById('message-content');
    const charCount = document.getElementById('message-char-count');
    const messagesContainer = document.getElementById('messages-container');

    // Character counter
    messageContent.addEventListener('input', function() {
        charCount.textContent = this.value.length;
        
        if (this.value.length > 9000) {
            charCount.style.color = 'red';
        } else if (this.value.length > 8000) {
            charCount.style.color = 'orange';
        } else {
            charCount.style.color = '';
        }
    });

    // Reply functionality
    document.querySelectorAll('.reply-btn').forEach(button => {
        button.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            const senderName = this.dataset.senderName;
            
            document.getElementById('reply_to_id').value = messageId;
            document.getElementById('reply-text').textContent = `Replying to ${senderName}`;
            document.getElementById('reply-indicator').style.display = 'block';
            messageContent.focus();
        });
    });

    // Auto-scroll to bottom
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    // Auto-refresh messages every 30 seconds
    setInterval(function() {
        // You can implement AJAX refresh here
    }, 30000);
});

function cancelReply() {
    document.getElementById('reply_to_id').value = '';
    document.getElementById('reply-indicator').style.display = 'none';
}
</script>

<style>
.message-bubble {
    position: relative;
    word-wrap: break-word;
}

.message-sent .message-bubble::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: -8px;
    width: 0;
    height: 0;
    border: 8px solid transparent;
    border-left-color: #0d6efd;
    border-bottom: 0;
    margin-top: -8px;
    margin-bottom: -8px;
}

.message-received .message-bubble::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: -8px;
    width: 0;
    height: 0;
    border: 8px solid transparent;
    border-right-color: #f8f9fa;
    border-bottom: 0;
    margin-top: -8px;
    margin-bottom: -8px;
}

.message-actions .btn-link {
    color: inherit;
    opacity: 0.7;
}

.message-actions .btn-link:hover {
    opacity: 1;
}

.avatar {
    font-size: 12px;
    font-weight: bold;
}
</style>
@endsection 