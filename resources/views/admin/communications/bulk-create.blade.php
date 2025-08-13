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

        <form action="{{ route('admin.communications.bulk.send') }}" method="POST" id="bulkMessageForm" class="space-y-6">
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
                            
                            <!-- Quick Selection Buttons -->
                            <div class="mb-6">
                                <label class="text-sm font-medium text-gray-700 mb-3 block">Quick Selection</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="selectAllUsers()" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Select All
                                    </button>
                                    <button type="button" onclick="clearAllUsers()" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Clear All
                                    </button>
                                    <button type="button" onclick="selectByRole('teacher')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Teachers
                                    </button>
                                    <button type="button" onclick="selectByRole('parent')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Parents
                                    </button>
                                    <button type="button" onclick="selectByRole('student')" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        All Students
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Search -->
                            <div class="mb-4">
                                <label for="userSearch" class="block text-sm font-medium text-gray-700 mb-2">Search Users</label>
                                <input type="text" id="userSearch" 
                                       class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                       placeholder="Search by name or email...">
                            </div>
                            
                            <!-- User List -->
                            <div class="space-y-1 max-h-96 overflow-y-auto border border-gray-200 rounded-md p-3" id="userList">
                                @foreach($users->groupBy('role.name') as $roleName => $roleUsers)
                                    <div class="user-group mb-4">
                                        <h4 class="text-sm font-semibold text-gray-900 mb-2 px-2 py-1 bg-gray-100 rounded">
                                            {{ ucfirst(str_replace('_', ' ', $roleName)) }} ({{ $roleUsers->count() }})
                                        </h4>
                                        @foreach($roleUsers as $user)
                                            <div class="user-item flex items-center p-2 hover:bg-gray-50 rounded" data-role="{{ $user->role->name ?? '' }}" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}">
                                                <input type="checkbox" 
                                                       name="recipients[]" 
                                                       value="{{ $user->id }}" 
                                                       id="user_{{ $user->id }}"
                                                       class="user-checkbox h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                                <label for="user_{{ $user->id }}" class="ml-3 flex-1 cursor-pointer">
                                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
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
                                    <label for="title" class="block text-sm font-medium text-gray-700">
                                        Subject <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="title" id="title" required
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('title') border-red-300 @enderror"
                                           placeholder="Enter message subject..."
                                           value="{{ old('title') }}">
                                    @error('title')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Message Body -->
                                <div>
                                    <label for="content" class="block text-sm font-medium text-gray-700">
                                        Message <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="content" id="content" rows="8" required
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('content') border-red-300 @enderror"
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
                                    <label for="type" class="block text-sm font-medium text-gray-700">
                                        Message Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="type" id="type" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('type') border-red-300 @enderror">
                                        <option value="">Select Type</option>
                                        <option value="announcement" {{ old('type') == 'announcement' ? 'selected' : '' }}>Announcement</option>
                                        <option value="notice" {{ old('type') == 'notice' ? 'selected' : '' }}>Notice</option>
                                        <option value="reminder" {{ old('type') == 'reminder' ? 'selected' : '' }}>Reminder</option>
                                        <option value="emergency" {{ old('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                        <option value="event" {{ old('type') == 'event' ? 'selected' : '' }}>Event</option>
                                    </select>
                                    @error('type')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Priority -->
                                <div>
                                    <label for="priority" class="block text-sm font-medium text-gray-700">
                                        Priority <span class="text-red-500">*</span>
                                    </label>
                                    <select name="priority" id="priority" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('priority') border-red-300 @enderror">
                                        <option value="">Select Priority</option>
                                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                        <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    </select>
                                    @error('priority')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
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
                <button type="button" onclick="previewMessage()"
                        class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Preview
                </button>
                <button type="submit"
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
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            selectedCount = checkboxes.length;
            const countElement = document.getElementById('recipientCount');
            if (countElement) {
                countElement.textContent = selectedCount + ' selected';
            }
        }
        
        // Group selection functions
        window.selectAllUsers = function() {
            document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = true);
            updateRecipientCount();
        };
        
        window.clearAllUsers = function() {
            document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = false);
            updateRecipientCount();
        };
        
        window.selectByRole = function(role) {
            document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = false);
            document.querySelectorAll(`.user-item[data-role*="${role}"] .user-checkbox`).forEach(cb => cb.checked = true);
            updateRecipientCount();
        };
        
        // Add event listeners to all checkboxes
        document.querySelectorAll('.user-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateRecipientCount);
        });
        
        // Search functionality
        const searchInput = document.getElementById('userSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                document.querySelectorAll('.user-item').forEach(item => {
                    const name = item.getAttribute('data-name');
                    const email = item.getAttribute('data-email');
                    const isVisible = name.includes(searchTerm) || email.includes(searchTerm);
                    item.style.display = isVisible ? 'flex' : 'none';
                });
            });
        }
        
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
        
        window.previewMessage = function() {
            updatePreview();
            const preview = document.getElementById('messagePreview');
            if (preview) {
                preview.classList.remove('hidden');
                preview.scrollIntoView({ behavior: 'smooth' });
            }
        };
        
        function updatePreview() {
            const title = document.getElementById('title')?.value || '';
            const content = document.getElementById('content')?.value || '';
            const preview = document.getElementById('messagePreview');
            const previewContent = document.getElementById('previewContent');
            
            if (title.length > 0 && preview && previewContent) {
                previewContent.innerHTML = `
                    <h4 class="font-semibold text-lg text-gray-900 mb-2">${title}</h4>
                    <p class="text-gray-700">${content.substring(0, 300)}${content.length > 300 ? '...' : ''}</p>
                `;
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
        }
        
        // Form validation
        const form = document.getElementById('bulkMessageForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const selectedRecipients = document.querySelectorAll('.user-checkbox:checked').length;
                
                if (selectedRecipients === 0) {
                    e.preventDefault();
                    alert('Please select at least one recipient before sending the message.');
                    return false;
                }
                
                const title = document.getElementById('title')?.value.trim() || '';
                const content = document.getElementById('content')?.value.trim() || '';
                const type = document.getElementById('type')?.value || '';
                const priority = document.getElementById('priority')?.value || '';
                
                if (!title || !content || !type || !priority) {
                    e.preventDefault();
                    alert('Please fill in all required fields (Title, Message, Type, Priority).');
                    return false;
                }
                
                // Confirmation for bulk send
                const confirmed = confirm(`Are you sure you want to send this message to ${selectedRecipients} recipient(s)? This action cannot be undone.`);
                if (!confirmed) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Initialize count
        updateRecipientCount();
    });
</script>
@endpush
@endsection 