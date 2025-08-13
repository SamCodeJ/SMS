@extends('layouts.app')

@section('title', $conversation->title ?? 'Conversation')

@push('styles')
<style>
.conversation-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 0.5rem 0.5rem 0 0;
}

.message-bubble {
    max-width: 70%;
    border-radius: 1rem;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    position: relative;
    word-wrap: break-word;
}

.message-bubble.sent {
    background: #007bff;
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 0.25rem;
}

.message-bubble.received {
    background: #f8f9fa;
    color: #333;
    margin-right: auto;
    border-bottom-left-radius: 0.25rem;
}

.message-info {
    font-size: 0.75rem;
    opacity: 0.8;
    margin-top: 0.25rem;
}

.message-actions {
    opacity: 0;
    transition: opacity 0.3s ease;
    position: absolute;
    top: 0.5rem;
    right: -3rem;
}

.message-bubble:hover .message-actions {
    opacity: 1;
}

.messages-container {
    height: 60vh;
    overflow-y: auto;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
}

.message-input-container {
    background: white;
    border-radius: 0.5rem;
    border: 1px solid #e9ecef;
    padding: 1rem;
    margin-top: 1rem;
}

.reply-indicator {
    background: #e3f2fd;
    border-left: 4px solid #2196f3;
    padding: 0.5rem 1rem;
    margin-bottom: 1rem;
    border-radius: 0.25rem;
}

.attachment-preview {
    max-width: 200px;
    max-height: 200px;
    border-radius: 0.5rem;
    margin-top: 0.5rem;
}

.priority-urgent { border-left: 4px solid #dc3545; }
.priority-high { border-left: 4px solid #fd7e14; }
.priority-normal { border-left: 4px solid #6c757d; }
.priority-low { border-left: 4px solid #28a745; }

.typing-indicator {
    display: none;
    opacity: 0.7;
    font-style: italic;
    color: #6c757d;
    padding: 0.5rem;
}

.message-timestamp {
    font-size: 0.7rem;
    color: #6c757d;
    margin: 0.25rem 0;
}

.edit-message-form {
    display: none;
    margin-top: 0.5rem;
}

.participants-info {
    background: rgba(255, 255, 255, 0.1);
    padding: 0.5rem 1rem;
    border-radius: 0.25rem;
    margin-top: 0.5rem;
}

@media (max-width: 768px) {
    .message-bubble {
        max-width: 85%;
    }
    
    .message-actions {
        opacity: 1;
        position: static;
        margin-top: 0.5rem;
    }
    
    .messages-container {
        height: 50vh;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <!-- Conversation Header -->
                <div class="conversation-header p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="mb-2">{{ $conversation->title ?? 'Conversation' }}</h4>
                            <div class="participants-info">
                                <small>
                                    <i class="fas fa-users me-1"></i>
                                    Participants: 
                                    @foreach($conversation->getParticipantUsers() as $participant)
                                        {{ $participant->name }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('student.messages.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Messages
                            </a>
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    @if($conversation->isArchived())
                                        <li>
                                            <form method="POST" action="{{ route('student.messages.conversation.unarchive', $conversation) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-inbox me-2"></i>Unarchive
                                                </button>
                                            </form>
                                        </li>
                                    @else
                                        <li>
                                            <form method="POST" action="{{ route('student.messages.conversation.archive', $conversation) }}" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-archive me-2"></i>Archive
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                    <li>
                                        <form method="POST" action="{{ route('student.messages.conversation.read', $conversation) }}" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-check-double me-2"></i>Mark All as Read
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Container -->
                <div class="messages-container" id="messages-container">
                    @if($messages->count() > 0)
                        @foreach($messages as $message)
                            <div class="d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}" 
                                 id="message-{{ $message->id }}">
                                <div class="message-bubble {{ $message->sender_id === auth()->id() ? 'sent' : 'received' }} priority-{{ $message->priority }}">
                                    <!-- Reply Indicator -->
                                    @if($message->replyTo)
                                        <div class="reply-indicator">
                                            <small class="text-muted">
                                                <i class="fas fa-reply me-1"></i>
                                                Replying to {{ $message->replyTo->sender->name }}:
                                            </small>
                                            <div class="mt-1">{{ Str::limit($message->replyTo->content, 50) }}</div>
                                        </div>
                                    @endif

                                    <!-- Message Content -->
                                    <div class="message-content">
                                        <div class="message-text">{{ $message->content }}</div>
                                        
                                        <!-- Attachments -->
                                        @if($message->messageAttachments->count() > 0)
                                            <div class="attachments mt-2">
                                                @foreach($message->messageAttachments as $attachment)
                                                    <div class="attachment-item">
                                                        @if(str_contains($attachment->mime_type, 'image'))
                                                            <img src="{{ Storage::url($attachment->file_path) }}" 
                                                                 class="attachment-preview" 
                                                                 alt="{{ $attachment->filename }}">
                                                        @else
                                                            <a href="{{ route('messages.attachments.download', $attachment) }}" 
                                                               class="btn btn-sm btn-outline-light">
                                                                <i class="fas fa-download me-1"></i>
                                                                {{ $attachment->filename }}
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- Message Info -->
                                        <div class="message-info">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small>
                                                    @if($message->sender_id !== auth()->id())
                                                        {{ $message->sender->name }} • 
                                                    @endif
                                                    {{ $message->created_at->format('M j, Y g:i A') }}
                                                    @if($message->edited_at)
                                                        <span class="text-muted">(edited)</span>
                                                    @endif
                                                </small>
                                                @if($message->priority !== 'normal')
                                                    <span class="badge bg-{{ $message->priority === 'urgent' ? 'danger' : ($message->priority === 'high' ? 'warning' : 'secondary') }}">
                                                        {{ ucfirst($message->priority) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Edit Form (Hidden by default) -->
                                        @if($message->sender_id === auth()->id() && $message->canBeEdited())
                                            <div class="edit-message-form" id="edit-form-{{ $message->id }}">
                                                <form method="POST" action="{{ route('student.messages.message.edit', $message) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-2">
                                                        <textarea name="content" class="form-control" rows="3" required>{{ $message->content }}</textarea>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                                        <button type="button" class="btn btn-sm btn-secondary cancel-edit" 
                                                                data-message-id="{{ $message->id }}">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Message Actions -->
                                    @if($message->sender_id === auth()->id())
                                        <div class="message-actions">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    @if($message->canBeEdited())
                                                        <li>
                                                            <button class="dropdown-item edit-message" data-message-id="{{ $message->id }}">
                                                                <i class="fas fa-edit me-2"></i>Edit
                                                            </button>
                                                        </li>
                                                    @endif
                                                    @if($message->canBeDeleted())
                                                        <li>
                                                            <form method="POST" action="{{ route('student.messages.message.delete', $message) }}" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger delete-message">
                                                                    <i class="fas fa-trash me-2"></i>Delete
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <button class="dropdown-item reply-message" data-message-id="{{ $message->id }}">
                                                            <i class="fas fa-reply me-2"></i>Reply
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    @else
                                        <div class="message-actions">
                                            <button class="btn btn-sm btn-outline-primary reply-message" data-message-id="{{ $message->id }}">
                                                <i class="fas fa-reply"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        @if($messages->hasPages())
                            <div class="text-center mt-3">
                                {{ $messages->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comments text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 text-muted">No messages yet</h5>
                            <p class="text-muted">Start the conversation by sending a message below.</p>
                        </div>
                    @endif

                    <!-- Typing Indicator -->
                    <div class="typing-indicator" id="typing-indicator">
                        <i class="fas fa-circle-notch fa-spin me-2"></i>
                        Someone is typing...
                    </div>
                </div>

                <!-- Message Input -->
                <div class="message-input-container">
                    <!-- Reply Indicator -->
                    <div class="reply-indicator" id="reply-indicator" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-reply me-1"></i>
                                    Replying to <span id="reply-to-name"></span>:
                                </small>
                                <div class="mt-1" id="reply-to-content"></div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="cancel-reply">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('student.messages.conversation.send', $conversation) }}" 
                          enctype="multipart/form-data" id="message-form">
                        @csrf
                        <input type="hidden" name="reply_to" id="reply_to_input">
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <textarea name="message" class="form-control" rows="3" 
                                          placeholder="Type your message..." required 
                                          id="message-input"></textarea>
                            </div>
                            
                            <div class="col-md-6">
                                <select name="priority" class="form-select">
                                    <option value="normal">Normal Priority</option>
                                    <option value="high">High Priority</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="low">Low Priority</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <input type="file" name="attachments[]" class="form-control" 
                                       multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt">
                                <small class="text-muted">Max 5 files, 10MB each</small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="encrypt-message" name="encrypt" value="1">
                                <label class="form-check-label" for="encrypt-message">
                                    <i class="fas fa-lock me-1"></i>Encrypt message
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messages-container');
    const messageInput = document.getElementById('message-input');
    const messageForm = document.getElementById('message-form');
    const replyIndicator = document.getElementById('reply-indicator');
    const replyToInput = document.getElementById('reply_to_input');
    const cancelReplyBtn = document.getElementById('cancel-reply');

    // Auto-scroll to bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Initial scroll to bottom
    scrollToBottom();

    // Handle reply button clicks
    document.querySelectorAll('.reply-message').forEach(button => {
        button.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            const messageElement = document.getElementById(`message-${messageId}`);
            const messageContent = messageElement.querySelector('.message-text').textContent;
            const senderName = messageElement.querySelector('.message-info small').textContent.split(' • ')[0];
            
            // Show reply indicator
            replyIndicator.style.display = 'block';
            document.getElementById('reply-to-name').textContent = senderName;
            document.getElementById('reply-to-content').textContent = messageContent.substring(0, 100) + '...';
            replyToInput.value = messageId;
            
            // Focus on input
            messageInput.focus();
        });
    });

    // Handle cancel reply
    cancelReplyBtn.addEventListener('click', function() {
        replyIndicator.style.display = 'none';
        replyToInput.value = '';
    });

    // Handle edit message
    document.querySelectorAll('.edit-message').forEach(button => {
        button.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            const messageElement = document.getElementById(`message-${messageId}`);
            const contentElement = messageElement.querySelector('.message-text');
            const editForm = document.getElementById(`edit-form-${messageId}`);
            
            contentElement.style.display = 'none';
            editForm.style.display = 'block';
        });
    });

    // Handle cancel edit
    document.querySelectorAll('.cancel-edit').forEach(button => {
        button.addEventListener('click', function() {
            const messageId = this.dataset.messageId;
            const messageElement = document.getElementById(`message-${messageId}`);
            const contentElement = messageElement.querySelector('.message-text');
            const editForm = document.getElementById(`edit-form-${messageId}`);
            
            contentElement.style.display = 'block';
            editForm.style.display = 'none';
        });
    });

    // Handle delete message
    document.querySelectorAll('.delete-message').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Auto-resize message input
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });

    // Handle form submission
    messageForm.addEventListener('submit', function(e) {
        const messageText = messageInput.value.trim();
        if (!messageText) {
            e.preventDefault();
            alert('Please enter a message.');
            return;
        }

        // Disable submit button to prevent double submission
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    });

    // Keyboard shortcuts
    messageInput.addEventListener('keydown', function(e) {
        // Ctrl+Enter or Cmd+Enter to send
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            messageForm.submit();
        }
        
        // Escape to cancel reply
        if (e.key === 'Escape' && replyIndicator.style.display === 'block') {
            cancelReplyBtn.click();
        }
    });

    // Auto-refresh messages every 30 seconds
    setInterval(function() {
        fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newMessages = doc.getElementById('messages-container').innerHTML;
                
                if (newMessages !== messagesContainer.innerHTML) {
                    messagesContainer.innerHTML = newMessages;
                    scrollToBottom();
                }
            })
            .catch(error => console.error('Error refreshing messages:', error));
    }, 30000);
});
</script>
@endpush 