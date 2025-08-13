@extends('layouts.app')

@section('title', 'New Conversation')

@push('styles')
<style>
/* Modern Design Variables */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    --hover-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    --border-radius: 1rem;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Background and Layout */
.min-h-screen {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    min-height: 100vh;
    position: relative;
}

.min-h-screen::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
    pointer-events: none;
}

/* Card Styling */
.modern-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    transition: var(--transition);
    overflow: hidden;
}

.modern-card:hover {
    box-shadow: var(--hover-shadow);
    transform: translateY(-5px);
}

.modern-card-header {
    background: var(--primary-gradient);
    color: white;
    padding: 2rem;
    border: none;
    position: relative;
    overflow: hidden;
}

.modern-card-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
    opacity: 0.3;
}

/* Participant Selector */
.participant-selector {
    max-height: 400px;
    overflow-y: auto;
    border: 2px solid #e9ecef;
    border-radius: var(--border-radius);
    padding: 1rem;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
}

.participant-item {
    padding: 1rem;
    margin-bottom: 0.75rem;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    border: 2px solid transparent;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.participant-item:hover {
    background: rgba(103, 126, 234, 0.1);
    border-color: #667eea;
    transform: translateX(5px);
}

.participant-item.selected {
    background: var(--primary-gradient);
    border-color: #667eea;
    color: white;
    transform: scale(1.02);
}

.participant-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary-gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 1.5rem;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.selected-participants {
    background: rgba(103, 126, 234, 0.1);
    border: 2px solid #667eea;
    border-radius: var(--border-radius);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    backdrop-filter: blur(10px);
}

.participant-tag {
    background: var(--primary-gradient);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 2rem;
    font-size: 0.9rem;
    margin: 0.25rem;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    transition: var(--transition);
}

.participant-tag:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

/* Message Composer */
.message-composer {
    background: rgba(255, 255, 255, 0.9);
    border-radius: var(--border-radius);
    border: 2px solid #e9ecef;
    padding: 2rem;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

/* Priority Selector */
.priority-selector {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.priority-option {
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    position: relative;
    overflow: hidden;
}

.priority-option::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--primary-gradient);
    opacity: 0;
    transition: var(--transition);
    z-index: 0;
}

.priority-option:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.priority-option.selected {
    border-color: #667eea;
    color: white;
    transform: scale(1.05);
}

.priority-option.selected::before {
    opacity: 1;
}

.priority-option > * {
    position: relative;
    z-index: 1;
}

.priority-urgent.selected {
    background: var(--danger-gradient);
}

.priority-high.selected {
    background: var(--warning-gradient);
}

.priority-low.selected {
    background: var(--success-gradient);
}

/* Form Controls */
.form-control, .form-select {
    border: 2px solid #e9ecef;
    border-radius: var(--border-radius);
    padding: 0.75rem 1rem;
    transition: var(--transition);
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    background: rgba(255, 255, 255, 1);
}

/* Buttons */
.btn-modern {
    border-radius: var(--border-radius);
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: var(--transition);
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-modern:hover::before {
    left: 100%;
}

.btn-primary-modern {
    background: var(--primary-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-secondary-modern {
    background: rgba(255, 255, 255, 0.9);
    color: #667eea;
    border: 2px solid #667eea;
    backdrop-filter: blur(5px);
}

.btn-secondary-modern:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

/* Search Box */
.search-participants {
    margin-bottom: 1.5rem;
}

.search-participants .input-group {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.search-participants .form-control {
    border: none;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.search-participants .input-group-text {
    background: var(--primary-gradient);
    border: none;
    color: white;
}

/* User Role Badges */
.user-role-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    margin-left: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.role-teacher {
    background: var(--primary-gradient);
    color: white;
}

.role-student {
    background: var(--secondary-gradient);
    color: white;
}

/* Alert Styling */
.alert-modern {
    border: none;
    border-radius: var(--border-radius);
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.alert-info-modern {
    background: linear-gradient(135deg, rgba(103, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    border-left: 4px solid #667eea;
}

/* Conversation Options */
.conversation-options {
    background: rgba(255, 255, 255, 0.8);
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Attachment Preview */
.attachment-preview {
    max-width: 120px;
    max-height: 120px;
    border-radius: var(--border-radius);
    margin: 0.5rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: var(--transition);
}

.attachment-preview:hover {
    transform: scale(1.05);
}

/* Character Count */
.character-count {
    font-weight: 600;
    color: #667eea;
}

/* Responsive Design */
@media (max-width: 768px) {
    .participant-selector {
        max-height: 300px;
    }
    
    .priority-selector {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .modern-card-header {
        padding: 1.5rem;
    }
    
    .message-composer {
        padding: 1.5rem;
    }
}

/* Scrollbar Styling */
.participant-selector::-webkit-scrollbar {
    width: 8px;
}

.participant-selector::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 4px;
}

.participant-selector::-webkit-scrollbar-thumb {
    background: var(--primary-gradient);
    border-radius: 4px;
}

.participant-selector::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4c93 100%);
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.slide-in {
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from { transform: translateX(-100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

/* Loading States */
.loading {
    position: relative;
    overflow: hidden;
}

.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { left: -100%; }
    100% { left: 100%; }
}
</style>
@endpush

@section('content')
<div class="min-h-screen">
    <div class="container-fluid px-4 py-6">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="modern-card fade-in">
                    <div class="modern-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="h3 mb-2 fw-bold">
                                    <i class="fas fa-plus-circle me-3"></i>Start New Conversation
                                </h2>
                                <p class="mb-0 opacity-75">Connect with teachers and classmates</p>
                            </div>
                            <a href="{{ route('student.messages.index') }}" class="btn btn-light btn-modern">
                                <i class="fas fa-arrow-left me-2"></i>Back to Messages
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('student.messages.conversations.store') }}" 
                              enctype="multipart/form-data" id="conversation-form">
                            @csrf

                            <!-- In-App Messaging Notice -->
                            <div class="alert alert-modern alert-info-modern mb-4 slide-in">
                                <div class="d-flex align-items-center">
                                    <div class="me-4">
                                        <span style="font-size: 3rem;">🎯</span>
                                    </div>
                                    <div>
                                        <h5 class="alert-heading mb-2 fw-bold">
                                            <strong>In-App Dashboard Messaging</strong>
                                            <span class="badge bg-primary ms-2">ENABLED</span>
                                        </h5>
                                        <p class="mb-0">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Your messages will appear on recipients' dashboards and in their messaging sections for instant in-app communication.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Conversation Options -->
                            <div class="conversation-options slide-in">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="title" class="form-label fw-bold">
                                            <i class="fas fa-heading me-2"></i>Conversation Title (Optional)
                                        </label>
                                        <input type="text" name="title" id="title" class="form-control" 
                                               placeholder="Enter conversation title..." maxlength="255">
                                        <small class="text-muted">Leave empty for auto-generated title</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-flag me-2"></i>Message Priority
                                        </label>
                                        <div class="priority-selector">
                                            <div class="priority-option priority-normal selected" data-priority="normal">
                                                <i class="fas fa-flag mb-2" style="font-size: 1.5rem;"></i>
                                                <div class="fw-bold">Normal</div>
                                            </div>
                                            <div class="priority-option priority-high" data-priority="high">
                                                <i class="fas fa-exclamation mb-2" style="font-size: 1.5rem;"></i>
                                                <div class="fw-bold">High</div>
                                            </div>
                                            <div class="priority-option priority-urgent" data-priority="urgent">
                                                <i class="fas fa-exclamation-triangle mb-2" style="font-size: 1.5rem;"></i>
                                                <div class="fw-bold">Urgent</div>
                                            </div>
                                            <div class="priority-option priority-low" data-priority="low">
                                                <i class="fas fa-minus mb-2" style="font-size: 1.5rem;"></i>
                                                <div class="fw-bold">Low</div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="priority" id="priority-input" value="normal">
                                    </div>
                                </div>
                            </div>

                            <!-- Participant Selection -->
                            <div class="mb-5 slide-in">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-users me-2"></i>Select Participants
                                </label>
                                
                                <!-- Selected Participants Display -->
                                <div class="selected-participants" id="selected-participants" style="display: none;">
                                    <h6 class="mb-3 fw-bold">
                                        <i class="fas fa-check-circle me-2"></i>Selected Participants
                                    </h6>
                                    <div class="d-flex flex-wrap" id="selected-participants-list"></div>
                                </div>

                                <!-- Search Participants -->
                                <div class="search-participants">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" id="search-participants" class="form-control" 
                                               placeholder="Search teachers and classmates...">
                                    </div>
                                </div>

                                <!-- Participant List -->
                                <div class="participant-selector" id="participant-list">
                                    @foreach($availableUsers as $user)
                                        <div class="participant-item" data-user-id="{{ $user->id }}" 
                                             data-user-name="{{ $user->name }}" data-user-email="{{ $user->email }}">
                                            <div class="d-flex align-items-center">
                                                <div class="participant-avatar">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                <div class="ms-3 flex-grow-1">
                                                    <div class="fw-bold">{{ $user->name }}</div>
                                                    <div class="text-muted small">{{ $user->email }}</div>
                                                </div>
                                                <div>
                                                    @if($user->hasRole('teacher'))
                                                        <span class="user-role-badge role-teacher">Teacher</span>
                                                    @else
                                                        <span class="user-role-badge role-student">Student</span>
                                                    @endif
                                                    <i class="fas fa-check text-success ms-2" style="display: none;"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Hidden inputs for selected participants -->
                                <div id="participants-inputs"></div>
                            </div>

                            <!-- Message Composer -->
                            <div class="message-composer slide-in">
                                <div class="mb-4">
                                    <label for="message" class="form-label fw-bold">
                                        <i class="fas fa-comment me-2"></i>Your Message
                                    </label>
                                    <textarea name="message" id="message" class="form-control" rows="8" 
                                              placeholder="Type your message here..." required></textarea>
                                    <div class="form-text mt-2">
                                        <span id="character-count" class="character-count">0</span> / 5000 characters
                                    </div>
                                </div>

                                <!-- Attachments -->
                                <div class="mb-4">
                                    <label for="attachments" class="form-label fw-bold">
                                        <i class="fas fa-paperclip me-2"></i>Attachments (Optional)
                                    </label>
                                    <input type="file" name="attachments[]" id="attachments" class="form-control" 
                                           multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt">
                                    <div class="form-text mt-2">
                                        Maximum 5 files, 10MB each. Supported formats: JPG, PNG, GIF, PDF, DOC, DOCX, TXT
                                    </div>
                                    <div id="attachment-preview" class="mt-3"></div>
                                </div>

                                <!-- Additional Options -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="encrypt-conversation" 
                                               name="encrypt" value="1">
                                        <label class="form-check-label fw-bold" for="encrypt-conversation">
                                            <i class="fas fa-lock me-2"></i>
                                            Encrypt this conversation for enhanced security
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit Buttons -->
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary-modern btn-modern" onclick="history.back()">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary-modern btn-modern" id="submit-btn">
                                        <i class="fas fa-paper-plane me-2"></i>Start Conversation
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectedParticipants = new Set();
    const participantsList = document.getElementById('participant-list');
    const selectedParticipantsDiv = document.getElementById('selected-participants');
    const selectedParticipantsListDiv = document.getElementById('selected-participants-list');
    const participantsInputsDiv = document.getElementById('participants-inputs');
    const searchInput = document.getElementById('search-participants');
    const messageTextarea = document.getElementById('message');
    const characterCount = document.getElementById('character-count');
    const attachmentInput = document.getElementById('attachments');
    const attachmentPreview = document.getElementById('attachment-preview');
    const conversationForm = document.getElementById('conversation-form');
    const submitBtn = document.getElementById('submit-btn');

    // Add animation classes
    document.querySelectorAll('.participant-item').forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
        item.classList.add('fade-in');
    });

    // Handle participant selection
    participantsList.addEventListener('click', function(e) {
        const participantItem = e.target.closest('.participant-item');
        if (!participantItem) return;

        const userId = participantItem.dataset.userId;
        const userName = participantItem.dataset.userName;
        const userEmail = participantItem.dataset.userEmail;
        const checkIcon = participantItem.querySelector('.fa-check');

        if (selectedParticipants.has(userId)) {
            // Remove participant
            selectedParticipants.delete(userId);
            participantItem.classList.remove('selected');
            checkIcon.style.display = 'none';
        } else {
            // Add participant
            selectedParticipants.add(userId);
            participantItem.classList.add('selected');
            checkIcon.style.display = 'inline';
        }

        updateSelectedParticipants();
    });

    // Update selected participants display
    function updateSelectedParticipants() {
        if (selectedParticipants.size === 0) {
            selectedParticipantsDiv.style.display = 'none';
            participantsInputsDiv.innerHTML = '';
            return;
        }

        selectedParticipantsDiv.style.display = 'block';
        selectedParticipantsListDiv.innerHTML = '';
        participantsInputsDiv.innerHTML = '';

        selectedParticipants.forEach(userId => {
            const participantItem = document.querySelector(`[data-user-id="${userId}"]`);
            const userName = participantItem.dataset.userName;
            const userEmail = participantItem.dataset.userEmail;

            // Create participant tag
            const tag = document.createElement('div');
            tag.className = 'participant-tag';
            tag.innerHTML = `
                <span>${userName}</span>
                <button type="button" class="btn-close btn-close-white" style="font-size: 0.7rem;" 
                        onclick="removeParticipant('${userId}')"></button>
            `;
            selectedParticipantsListDiv.appendChild(tag);

            // Create hidden input
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'participants[]';
            input.value = userId;
            participantsInputsDiv.appendChild(input);
        });
    }

    // Remove participant function (global scope)
    window.removeParticipant = function(userId) {
        selectedParticipants.delete(userId);
        const participantItem = document.querySelector(`[data-user-id="${userId}"]`);
        participantItem.classList.remove('selected');
        participantItem.querySelector('.fa-check').style.display = 'none';
        updateSelectedParticipants();
    };

    // Search participants
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const participantItems = participantsList.querySelectorAll('.participant-item');

        participantItems.forEach(item => {
            const userName = item.dataset.userName.toLowerCase();
            const userEmail = item.dataset.userEmail.toLowerCase();
            
            if (userName.includes(searchTerm) || userEmail.includes(searchTerm)) {
                item.style.display = 'block';
                item.classList.add('fade-in');
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Handle priority selection
    document.querySelectorAll('.priority-option').forEach(option => {
        option.addEventListener('click', function() {
            // Remove selected class from all options
            document.querySelectorAll('.priority-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            this.classList.add('selected');
            
            // Update hidden input
            document.getElementById('priority-input').value = this.dataset.priority;
        });
    });

    // Character count for message
    messageTextarea.addEventListener('input', function() {
        const count = this.value.length;
        characterCount.textContent = count;
        
        if (count > 5000) {
            characterCount.style.color = '#dc3545';
        } else if (count > 4500) {
            characterCount.style.color = '#fd7e14';
        } else {
            characterCount.style.color = '#667eea';
        }
    });

    // Handle attachment preview
    attachmentInput.addEventListener('change', function() {
        attachmentPreview.innerHTML = '';
        const files = Array.from(this.files);
        
        if (files.length > 5) {
            alert('Maximum 5 files allowed');
            this.value = '';
            return;
        }

        files.forEach(file => {
            if (file.size > 10 * 1024 * 1024) { // 10MB
                alert(`File ${file.name} is too large. Maximum size is 10MB.`);
                this.value = '';
                return;
            }

            const previewDiv = document.createElement('div');
            previewDiv.className = 'd-inline-block me-3 mb-3';
            
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.className = 'attachment-preview';
                img.onload = () => URL.revokeObjectURL(img.src);
                previewDiv.appendChild(img);
            } else {
                const fileDiv = document.createElement('div');
                fileDiv.className = 'border rounded p-3 text-center';
                fileDiv.style.width = '120px';
                fileDiv.style.height = '120px';
                fileDiv.innerHTML = `
                    <i class="fas fa-file text-muted mb-2" style="font-size: 2.5rem;"></i>
                    <div class="small text-muted">${file.name}</div>
                `;
                previewDiv.appendChild(fileDiv);
            }
            
            attachmentPreview.appendChild(previewDiv);
        });
    });

    // Form validation
    conversationForm.addEventListener('submit', function(e) {
        if (selectedParticipants.size === 0) {
            e.preventDefault();
            alert('Please select at least one participant.');
            return;
        }

        if (messageTextarea.value.trim().length === 0) {
            e.preventDefault();
            alert('Please enter a message.');
            messageTextarea.focus();
            return;
        }

        // Disable submit button to prevent double submission
        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Starting Conversation...';
    });

    // Auto-resize message textarea
    messageTextarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });

    // Pre-select user if provided in URL
    const urlParams = new URLSearchParams(window.location.search);
    const preselectedUser = urlParams.get('user');
    if (preselectedUser) {
        const participantItem = document.querySelector(`[data-user-id="${preselectedUser}"]`);
        if (participantItem) {
            participantItem.click();
        }
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+Enter to submit
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            if (!submitBtn.disabled) {
                conversationForm.submit();
            }
        }
        
        // Escape to cancel
        if (e.key === 'Escape') {
            if (confirm('Are you sure you want to cancel? All entered data will be lost.')) {
                history.back();
            }
        }
    });

    // Add hover effects to form elements
    document.querySelectorAll('.form-control, .form-select').forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.classList.add('fade-in');
        });
    });
});
</script>
@endpush 