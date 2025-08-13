@extends('layouts.teacher')

@section('title', 'Create Communication')

@push('styles')
<style>
    .form-section {
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-section h3 {
        color: #1f2937;
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background: #4b5563;
    }

    .priority-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        margin-left: 0.5rem;
    }

    .priority-urgent { background: #fef2f2; color: #dc2626; }
    .priority-high { background: #fffbeb; color: #d97706; }
    .priority-normal { background: #f0f9ff; color: #0284c7; }
    .priority-low { background: #f0fdf4; color: #16a34a; }

    .attachment-preview {
        background: #f9fafb;
        border: 1px dashed #d1d5db;
        border-radius: 0.5rem;
        padding: 1rem;
        text-align: center;
        transition: all 0.2s;
    }

    .attachment-preview:hover {
        border-color: #3b82f6;
        background: #f0f9ff;
    }

    .in-app-highlight {
        background: linear-gradient(45deg, #e6f3ff, #f0f9ff);
        border: 2px solid #3b82f6;
        border-radius: 0.5rem;
        padding: 0.75rem;
    }

    .delivery-method-section {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 0.5rem;
    }

    .delivery-method-section.primary {
        border-color: #3b82f6;
        background: #f8fafc;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Create Communication</h1>
                    <p class="text-muted">Send announcements, notices, or messages to your school community</p>
                </div>
                <a href="{{ route('admin.communications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Communications
                </a>
            </div>

            <!-- Communication Form -->
            <form action="{{ route('admin.communications.store') }}" method="POST" enctype="multipart/form-data" id="communicationForm">
                @csrf

                <!-- Basic Information -->
                <div class="form-section">
                    <h3><i class="fas fa-info-circle me-2 text-primary"></i>Basic Information</h3>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title" class="form-label">
                                    Communication Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="title" 
                                       name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       value="{{ old('title') }}" 
                                       placeholder="Enter a clear, descriptive title"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type" class="form-label">
                                    Communication Type <span class="text-danger">*</span>
                                </label>
                                <select id="type" 
                                        name="type" 
                                        class="form-control @error('type') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Type</option>
                                    <option value="announcement" {{ old('type') === 'announcement' ? 'selected' : '' }}>📢 Announcement</option>
                                    <option value="notice" {{ old('type') === 'notice' ? 'selected' : '' }}>📋 Notice</option>
                                    <option value="message" {{ old('type') === 'message' ? 'selected' : '' }}>💬 Message</option>
                                    <option value="alert" {{ old('type') === 'alert' ? 'selected' : '' }}>⚠️ Alert</option>
                                    <option value="reminder" {{ old('type') === 'reminder' ? 'selected' : '' }}>⏰ Reminder</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">
                            Message Content <span class="text-danger">*</span>
                        </label>
                        <textarea id="message" 
                                  name="message" 
                                  rows="6" 
                                  class="form-control @error('message') is-invalid @enderror" 
                                  placeholder="Write your message content here..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">You can use basic formatting and line breaks</small>
                    </div>
                </div>

                <!-- Targeting & Priority -->
                <div class="form-section">
                    <h3><i class="fas fa-users me-2 text-info"></i>Targeting & Priority</h3>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="target_audience" class="form-label">
                                    Target Audience <span class="text-danger">*</span>
                                </label>
                                <select id="target_audience" 
                                        name="target_audience" 
                                        class="form-control @error('target_audience') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Audience</option>
                                    <option value="all" {{ old('target_audience') === 'all' ? 'selected' : '' }}>👥 Everyone</option>
                                    <option value="students" {{ old('target_audience') === 'students' ? 'selected' : '' }}>🎓 All Students</option>
                                    <option value="teachers" {{ old('target_audience') === 'teachers' ? 'selected' : '' }}>👨‍🏫 All Teachers</option>
                                    <option value="parents" {{ old('target_audience') === 'parents' ? 'selected' : '' }}>👨‍👩‍👧‍👦 All Parents</option>
                                    <option value="specific_class" {{ old('target_audience') === 'specific_class' ? 'selected' : '' }}>🏫 Specific Classes</option>
                                    <option value="specific_users" {{ old('target_audience') === 'specific_users' ? 'selected' : '' }}>👤 Specific Users</option>
                                </select>
                                @error('target_audience')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="priority" class="form-label">
                                    Priority Level <span class="text-danger">*</span>
                                </label>
                                <select id="priority" 
                                        name="priority" 
                                        class="form-control @error('priority') is-invalid @enderror" 
                                        required>
                                    <option value="">Select Priority</option>
                                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                        🟢 Low Priority
                                    </option>
                                    <option value="normal" {{ old('priority') === 'normal' ? 'selected' : '' }}>
                                        🔵 Normal Priority
                                    </option>
                                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                        🟡 High Priority
                                    </option>
                                    <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>
                                        🔴 Urgent
                                    </option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Class Selection (conditional) -->
                    <div id="class-selection" class="form-group" style="display: none;">
                        <label for="target_classes" class="form-label">Select Classes</label>
                        <select id="target_classes" 
                                name="target_classes[]" 
                                class="form-control" 
                                multiple>
                            @if(isset($classes))
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple classes</small>
                    </div>
                </div>

                <!-- Delivery Options -->
                <div class="form-section">
                    <h3><i class="fas fa-paper-plane me-2 text-success"></i>Delivery Options</h3>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label mb-3">
                                    <i class="fas fa-paper-plane me-2 text-primary"></i>
                                    Delivery Methods
                                </label>
                                
                                <!-- In-App Notifications (Primary) -->
                                <div class="delivery-method-section primary mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               id="send_inapp" 
                                               name="send_inapp" 
                                               class="form-check-input" 
                                               value="1" 
                                               checked 
                                               disabled>
                                        <label for="send_inapp" class="form-check-label fw-bold text-primary">
                                            🎯 In-App Dashboard Notifications
                                            <span class="badge bg-primary ms-2">PRIMARY</span>
                                        </label>
                                        <input type="hidden" name="send_inapp" value="1">
                                    </div>
                                    <small class="text-primary d-block mt-1">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Messages will appear on user dashboards and in the messaging section. This is always enabled for in-app communication.
                                    </small>
                                </div>

                                <!-- Additional Notification Methods -->
                                <div class="delivery-method-section mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               id="send_email" 
                                               name="send_email" 
                                               class="form-check-input" 
                                               value="1" 
                                               {{ old('send_email', true) ? 'checked' : '' }}>
                                        <label for="send_email" class="form-check-label">
                                            📧 Email Notifications
                                        </label>
                                    </div>
                                    <small class="text-muted d-block">Send additional email alerts to user email addresses</small>
                                </div>

                                <div class="delivery-method-section">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               id="send_sms" 
                                               name="send_sms" 
                                               class="form-check-input" 
                                               value="1" 
                                               {{ old('send_sms') ? 'checked' : '' }}>
                                        <label for="send_sms" class="form-check-label">
                                            📱 SMS Text Messages
                                        </label>
                                    </div>
                                    <small class="text-muted d-block">Send additional SMS alerts to phone numbers</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Additional Options</label>
                                <div class="form-check">
                                    <input type="checkbox" 
                                           id="requires_acknowledgment" 
                                           name="requires_acknowledgment" 
                                           class="form-check-input" 
                                           value="1" 
                                           {{ old('requires_acknowledgment') ? 'checked' : '' }}>
                                    <label for="requires_acknowledgment" class="form-check-label">
                                        ✅ Require Acknowledgment
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="expires_at" class="form-label">Expiration Date (Optional)</label>
                                <input type="date" 
                                       id="expires_at" 
                                       name="expires_at" 
                                       class="form-control @error('expires_at') is-invalid @enderror" 
                                       value="{{ old('expires_at') }}" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                @error('expires_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Leave blank if this communication doesn't expire</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="scheduled_at" class="form-label">Schedule for Later (Optional)</label>
                                <input type="datetime-local" 
                                       id="scheduled_at" 
                                       name="scheduled_at" 
                                       class="form-control @error('scheduled_at') is-invalid @enderror" 
                                       value="{{ old('scheduled_at') }}" 
                                       min="{{ date('Y-m-d\TH:i', strtotime('+1 hour')) }}">
                                @error('scheduled_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Leave blank to send immediately</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attachments -->
                <div class="form-section">
                    <h3><i class="fas fa-paperclip me-2 text-warning"></i>Attachments (Optional)</h3>
                    
                    <div class="form-group">
                        <label for="attachments" class="form-label">Upload Files</label>
                        <div class="attachment-preview">
                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-2">Click to select files or drag and drop</p>
                            <input type="file" 
                                   id="attachments" 
                                   name="attachments[]" 
                                   class="form-control @error('attachments.*') is-invalid @enderror" 
                                   multiple 
                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif">
                            @error('attachments.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">
                            Supported formats: PDF, Word, Excel, PowerPoint, Images (JPG, PNG, GIF). Maximum 10MB per file.
                        </small>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-section">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            <small>Communications will be sent according to user notification preferences</small>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <a href="{{ route('admin.communications.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="sendBtn">
                                <i class="fas fa-paper-plane me-2"></i>
                                <span id="sendBtnText">Send Communication</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const targetAudienceSelect = document.getElementById('target_audience');
    const classSelection = document.getElementById('class-selection');
    const scheduledAtInput = document.getElementById('scheduled_at');
    const sendBtn = document.getElementById('sendBtn');
    const sendBtnText = document.getElementById('sendBtnText');
    
    // Show/hide class selection based on target audience
    targetAudienceSelect.addEventListener('change', function() {
        if (this.value === 'specific_class') {
            classSelection.style.display = 'block';
            document.getElementById('target_classes').required = true;
        } else {
            classSelection.style.display = 'none';
            document.getElementById('target_classes').required = false;
        }
    });
    
    // Update button text based on scheduling
    scheduledAtInput.addEventListener('change', function() {
        if (this.value) {
            sendBtnText.textContent = 'Schedule Communication';
            sendBtn.innerHTML = '<i class="fas fa-clock me-2"></i>' + sendBtnText.textContent;
        } else {
            sendBtnText.textContent = 'Send Communication';
            sendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>' + sendBtnText.textContent;
        }
    });
    
    // Form submission handling
    document.getElementById('communicationForm').addEventListener('submit', function(e) {
        sendBtn.disabled = true;
        sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    });
    
    // File upload preview
    document.getElementById('attachments').addEventListener('change', function() {
        const fileCount = this.files.length;
        const preview = this.parentElement.querySelector('p');
        
        if (fileCount > 0) {
            preview.textContent = `${fileCount} file(s) selected`;
            preview.classList.add('text-success');
        } else {
            preview.textContent = 'Click to select files or drag and drop';
            preview.classList.remove('text-success');
        }
    });
});
</script>
@endpush 