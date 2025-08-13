@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('admin.communications.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Communications
                </a>
            </div>
            
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                Compose New Message
            </h1>
            <p class="text-lg text-gray-600">Create and send communications to your school community</p>
        </div>

        <form method="POST" action="{{ route('admin.communications.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Main Content Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Message Details
                    </h3>
                </div>
                
                <div class="p-8 space-y-6">
                    <!-- Message Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-3">
                            Message Title
                        </label>
                        <input type="text" name="title" id="title" required
                               class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-lg"
                               placeholder="Enter a clear, descriptive title..."
                               value="{{ old('title') }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Message Content -->
                    <div>
                        <label for="content" class="block text-sm font-semibold text-gray-700 mb-3">
                            Message Content
                        </label>
                        <textarea name="content" id="content" rows="8" required
                                  class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-base"
                                  placeholder="Write your message here...">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Settings Cards -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Message Type & Priority -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Classification
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Message Type -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Message Type</label>
                            <select name="type" id="type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                                <option value="announcement" {{ old('type') == 'announcement' ? 'selected' : '' }}>📢 Announcement</option>
                                <option value="notice" {{ old('type') == 'notice' ? 'selected' : '' }}>📋 Notice</option>
                                <option value="reminder" {{ old('type') == 'reminder' ? 'selected' : '' }}>⏰ Reminder</option>
                                <option value="event" {{ old('type') == 'event' ? 'selected' : '' }}>🎉 Event</option>
                                <option value="urgent" {{ old('type') == 'urgent' ? 'selected' : '' }}>🚨 Urgent</option>
                            </select>
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority Level</label>
                            <select name="priority" id="priority" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>🟢 Low Priority</option>
                                <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>🟡 Normal Priority</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>🟠 High Priority</option>
                                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Audience & Delivery -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-indigo-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Recipients & Delivery
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Target Audience -->
                        <div>
                            <label for="target_audience" class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                            <select name="target_audience" id="target_audience" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                                <option value="all_users" {{ old('target_audience') == 'all_users' ? 'selected' : '' }}>👥 Everyone</option>
                                <option value="students" {{ old('target_audience') == 'students' ? 'selected' : '' }}>🎓 All Students</option>
                                <option value="teachers" {{ old('target_audience') == 'teachers' ? 'selected' : '' }}>👨‍🏫 All Teachers</option>
                                <option value="parents" {{ old('target_audience') == 'parents' ? 'selected' : '' }}>👨‍👩‍👧‍👦 All Parents</option>
                                <option value="specific_class" {{ old('target_audience') == 'specific_class' ? 'selected' : '' }}>🏫 Specific Class</option>
                                <option value="specific_users" {{ old('target_audience') == 'specific_users' ? 'selected' : '' }}>👤 Specific Users</option>
                            </select>
                        </div>

                        <!-- Notification Channels -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Notification Methods</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="notification_channels[]" value="in_app" checked
                                           class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                    <span class="ml-3 text-sm text-gray-700">📱 In-App Notification</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="notification_channels[]" value="email"
                                           class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                    <span class="ml-3 text-sm text-gray-700">📧 Email</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="notification_channels[]" value="sms"
                                           class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                    <span class="ml-3 text-sm text-gray-700">📱 SMS</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Options -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-amber-50 to-orange-50 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Advanced Options
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Acknowledgment Required -->
                        <div>
                            <label class="flex items-start">
                                <input type="checkbox" name="requires_acknowledgment" value="1" {{ old('requires_acknowledgment') ? 'checked' : '' }}
                                       class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300 rounded">
                                <div class="ml-3">
                                    <span class="text-sm font-medium text-gray-700">Require Acknowledgment</span>
                                    <p class="text-xs text-gray-500">Recipients must confirm they've read this message</p>
                                </div>
                            </label>
                        </div>

                        <!-- File Attachment -->
                        <div>
                            <label for="attachment" class="block text-sm font-medium text-gray-700 mb-2">Attach File</label>
                            <input type="file" name="attachment" id="attachment"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <p class="mt-1 text-xs text-gray-500">PDF, Word documents, or images (max 10MB)</p>
                        </div>

                        <!-- Schedule for Later -->
                        <div>
                            <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-2">Schedule for Later (Optional)</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduled_at"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200"
                                   value="{{ old('scheduled_at') }}">
                        </div>

                        <!-- Expiration Date -->
                        <div>
                            <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">Expiration Date (Optional)</label>
                            <input type="datetime-local" name="expires_at" id="expires_at"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-200"
                                   value="{{ old('expires_at') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('admin.communications.index') }}" 
                   class="inline-flex items-center justify-center px-8 py-4 border border-gray-300 text-gray-700 bg-white rounded-xl hover:bg-gray-50 transition-all duration-200 font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </a>
                
                <button type="submit" name="action" value="draft"
                        class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    Save as Draft
                </button>
                
                <button type="submit" name="action" value="publish"
                        class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    Send Message
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Auto-save draft functionality
    let autoSaveTimer;
    const form = document.querySelector('form');
    
    function autoSave() {
        const formData = new FormData(form);
        formData.append('action', 'auto_save');
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(response => {
            if (response.ok) {
                console.log('Draft auto-saved');
            }
        }).catch(error => {
            console.error('Auto-save failed:', error);
        });
    }
    
    // Auto-save every 30 seconds
    form.addEventListener('input', () => {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(autoSave, 30000);
    });
    
    // Character counter for content
    const contentTextarea = document.getElementById('content');
    const counterDiv = document.createElement('div');
    counterDiv.className = 'text-xs text-gray-500 mt-1';
    contentTextarea.parentNode.appendChild(counterDiv);
    
    contentTextarea.addEventListener('input', () => {
        const length = contentTextarea.value.length;
        counterDiv.textContent = `${length} characters`;
    });
</script>
@endpush
@endsection 