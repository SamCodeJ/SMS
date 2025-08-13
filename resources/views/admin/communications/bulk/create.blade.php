@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        
        <!-- Header Section -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.communications.index') }}" 
                       class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Communications
                    </a>
                </div>
                <div class="text-right">
                    <h1 class="text-2xl font-bold text-gray-900">Bulk Message Center</h1>
                    <p class="text-sm text-gray-600">Send announcements to multiple recipients</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.communications.bulk.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left Column: Recipient Selection -->
                <div class="lg:col-span-1">
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                Select Recipients
                                <span id="recipientCount" class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    0 selected
                                </span>
                            </h3>
                            
                            <!-- Quick Selection -->
                            <div class="mb-6">
                                <label class="text-sm font-medium text-gray-700 mb-3 block">Quick Selection</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="selectGroup('all')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Users
                                    </button>
                                    <button type="button" onclick="selectGroup('teachers')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Teachers
                                    </button>
                                    <button type="button" onclick="selectGroup('parents')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Parents
                                    </button>
                                    <button type="button" onclick="selectGroup('students')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Students
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Role Selection -->
                            <div class="mb-6">
                                <label class="text-sm font-medium text-gray-700 mb-3 block">By Role</label>
                                <div class="space-y-2">
                                    @php
                                        $roles = [
                                            ['key' => 'super_admin', 'label' => 'Super Administrators', 'count' => 3],
                                            ['key' => 'class_teacher', 'label' => 'Class Teachers', 'count' => 15],
                                            ['key' => 'subject_teacher', 'label' => 'Subject Teachers', 'count' => 22],
                                            ['key' => 'parent', 'label' => 'Parents', 'count' => 180],
                                            ['key' => 'student', 'label' => 'Students', 'count' => 250],
                                        ];
                                    @endphp
                                    @foreach($roles as $role)
                                        <div class="relative flex items-start">
                                            <div class="flex items-center h-5">
                                                <input id="role_{{ $role['key'] }}" name="roles[]" value="{{ $role['key'] }}" type="checkbox" 
                                                       class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <label for="role_{{ $role['key'] }}" class="font-medium text-gray-700">{{ $role['label'] }}</label>
                                                <p class="text-gray-500">({{ $role['count'] }} users)</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Class Selection -->
                            <div>
                                <label class="text-sm font-medium text-gray-700 mb-3 block">By Class</label>
                                <div class="space-y-2 max-h-40 overflow-y-auto">
                                    @php
                                        $classes = [
                                            ['id' => 1, 'name' => 'Grade 1A', 'students' => 25],
                                            ['id' => 2, 'name' => 'Grade 1B', 'students' => 28],
                                            ['id' => 3, 'name' => 'Grade 2A', 'students' => 26],
                                            ['id' => 4, 'name' => 'Grade 2B', 'students' => 24],
                                            ['id' => 5, 'name' => 'Grade 3A', 'students' => 27],
                                            ['id' => 6, 'name' => 'Grade 3B', 'students' => 29],
                                        ];
                                    @endphp
                                    @foreach($classes as $class)
                                        <div class="relative flex items-start">
                                            <div class="flex items-center h-5">
                                                <input id="class_{{ $class['id'] }}" name="classes[]" value="{{ $class['id'] }}" type="checkbox" 
                                                       class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                            </div>
                                            <div class="ml-3 text-sm">
                                                <label for="class_{{ $class['id'] }}" class="font-medium text-gray-700">{{ $class['name'] }}</label>
                                                <p class="text-gray-500">({{ $class['students'] }} students)</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column: Message Content & Settings -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Message Content -->
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Message Content</h3>
                            
                            <div class="space-y-4">
                                <!-- Subject -->
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700">Subject</label>
                                    <input type="text" name="title" id="title" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                           placeholder="Enter message subject..."
                                           value="{{ old('title') }}">
                                    @error('title')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Message Body -->
                                <div>
                                    <label for="content" class="block text-sm font-medium text-gray-700">Message</label>
                                    <textarea name="content" id="content" rows="8" required
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                              placeholder="Write your message here...">{{ old('content') }}</textarea>
                                    <p class="mt-1 text-sm text-gray-500" id="charCount">0 characters</p>
                                    @error('content')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Settings -->
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Message Settings</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Type -->
                                <div>
                                    <label for="type" class="block text-sm font-medium text-gray-700">Message Type</label>
                                    <select name="type" id="type" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="announcement">Announcement</option>
                                        <option value="notice">Notice</option>
                                        <option value="reminder">Reminder</option>
                                        <option value="event">Event</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                
                                <!-- Priority -->
                                <div>
                                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                                    <select name="priority" id="priority" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="low">Low</option>
                                        <option value="normal" selected>Normal</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                
                                <!-- Scheduled Time -->
                                <div>
                                    <label for="scheduled_at" class="block text-sm font-medium text-gray-700">Schedule for Later (Optional)</label>
                                    <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                           value="{{ old('scheduled_at') }}">
                                </div>
                                
                                <!-- Expiration -->
                                <div>
                                    <label for="expires_at" class="block text-sm font-medium text-gray-700">Expires At (Optional)</label>
                                    <input type="datetime-local" name="expires_at" id="expires_at"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                           value="{{ old('expires_at') }}">
                                </div>
                            </div>
                            
                            <!-- Notification Options -->
                            <div class="mt-6">
                                <label class="text-sm font-medium text-gray-700 mb-3 block">Notification Options</label>
                                <div class="space-y-3">
                                    <div class="relative flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="requires_acknowledgment" name="requires_acknowledgment" value="1" type="checkbox" 
                                                   class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="requires_acknowledgment" class="font-medium text-gray-700">Require Acknowledgment</label>
                                            <p class="text-gray-500">Recipients must confirm they have read this message</p>
                                        </div>
                                    </div>
                                    
                                    <div class="relative flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="send_email" name="send_email" value="1" type="checkbox" checked
                                                   class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="send_email" class="font-medium text-gray-700">Send Email Notifications</label>
                                            <p class="text-gray-500">Send email notifications to recipients</p>
                                        </div>
                                    </div>
                                    
                                    <div class="relative flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="send_sms" name="send_sms" value="1" type="checkbox" 
                                                   class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="send_sms" class="font-medium text-gray-700">Send SMS Notifications</label>
                                            <p class="text-gray-500">Send SMS for urgent/high priority messages only</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- File Attachment -->
                            <div class="mt-6">
                                <label for="attachment" class="block text-sm font-medium text-gray-700">Attachment (Optional)</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="attachment" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                <span>Upload a file</span>
                                                <input id="attachment" name="attachment" type="file" class="sr-only" 
                                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PDF, Word, images, or text files up to 10MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Preview -->
                    <div id="messagePreview" class="bg-white shadow rounded-lg hidden">
                        <div class="px-4 py-5 sm:p-6">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Message Preview</h3>
                            <div id="previewContent" class="border-l-4 border-indigo-500 pl-4 bg-gray-50 p-4 rounded-r-md">
                                <!-- Preview content will be inserted here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.communications.index') }}" 
                   class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancel
                </a>
                <button type="submit" name="action" value="preview"
                        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Preview
                </button>
                <button type="submit" name="action" value="send"
                        class="bg-indigo-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Send Message
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedCount = 0;
        
        // Update recipient count
        function updateRecipientCount() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked:not([name="requires_acknowledgment"]):not([name="send_email"]):not([name="send_sms"])');
            selectedCount = checkboxes.length;
            const countElement = document.getElementById('recipientCount');
            if (countElement) {
                countElement.textContent = selectedCount + ' selected';
            }
        }
        
        // Group selection functions
        window.selectGroup = function(group) {
            // Clear previous selections
            document.querySelectorAll('input[name="roles[]"], input[name="classes[]"]').forEach(cb => cb.checked = false);
            
            switch(group) {
                case 'all':
                    document.querySelectorAll('input[name="roles[]"]').forEach(cb => cb.checked = true);
                    break;
                case 'teachers':
                    const teacherInputs = document.querySelectorAll('input[value="class_teacher"], input[value="subject_teacher"]');
                    teacherInputs.forEach(cb => cb.checked = true);
                    break;
                case 'parents':
                    const parentInput = document.querySelector('input[value="parent"]');
                    if (parentInput) parentInput.checked = true;
                    break;
                case 'students':
                    const studentInput = document.querySelector('input[value="student"]');
                    if (studentInput) studentInput.checked = true;
                    break;
            }
            updateRecipientCount();
        };
        
        // Add event listeners to all relevant checkboxes
        document.querySelectorAll('input[name="roles[]"], input[name="classes[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', updateRecipientCount);
        });
        
        // Character counter
        const contentTextarea = document.getElementById('content');
        const charCount = document.getElementById('charCount');
        
        if (contentTextarea && charCount) {
            contentTextarea.addEventListener('input', function() {
                const length = this.value.length;
                charCount.textContent = length + ' characters';
                updatePreview();
            });
        }
        
        // Message preview
        const titleInput = document.getElementById('title');
        if (titleInput) {
            titleInput.addEventListener('input', updatePreview);
        }
        
        function updatePreview() {
            const title = document.getElementById('title')?.value || '';
            const content = document.getElementById('content')?.value || '';
            const preview = document.getElementById('messagePreview');
            const previewContent = document.getElementById('previewContent');
            
            if (title.length > 0 && preview && previewContent) {
                preview.classList.remove('hidden');
                previewContent.innerHTML = `
                    <h4 class="font-semibold text-lg text-gray-900 mb-2">${title}</h4>
                    <p class="text-gray-700">${content.substring(0, 300)}${content.length > 300 ? '...' : ''}</p>
                `;
            } else if (preview) {
                preview.classList.add('hidden');
            }
        }
        
        // SMS logic based on priority
        const prioritySelect = document.getElementById('priority');
        const smsCheckbox = document.getElementById('send_sms');
        
        if (prioritySelect && smsCheckbox) {
            prioritySelect.addEventListener('change', function() {
                const isHighPriority = this.value === 'urgent' || this.value === 'high';
                smsCheckbox.disabled = !isHighPriority;
                
                if (!isHighPriority) {
                    smsCheckbox.checked = false;
                }
                
                const label = smsCheckbox.closest('.relative');
                if (label) {
                    label.style.opacity = isHighPriority ? '1' : '0.5';
                }
            });
            
            // Initial state
            prioritySelect.dispatchEvent(new Event('change'));
        }
        
        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const selectedRecipients = document.querySelectorAll('input[name="roles[]"]:checked, input[name="classes[]"]:checked').length;
                
                if (selectedRecipients === 0) {
                    e.preventDefault();
                    alert('Please select at least one recipient group before sending the message.');
                    return false;
                }
                
                const title = document.getElementById('title')?.value.trim() || '';
                const content = document.getElementById('content')?.value.trim() || '';
                
                if (!title || !content) {
                    e.preventDefault();
                    alert('Please fill in both the subject and message content.');
                    return false;
                }
                
                // Confirmation for bulk send
                if (e.submitter && e.submitter.value === 'send') {
                    const confirmed = confirm(`Are you sure you want to send this message to ${selectedRecipients} recipient group(s)? This action cannot be undone.`);
                    if (!confirmed) {
                        e.preventDefault();
                        return false;
                    }
                }
            });
        }
        
        // Initialize count
        updateRecipientCount();
    });
</script>
@endpush
@endsection 