@extends('layouts.teacher')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <a href="{{ route('teacher.communications.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-all duration-200 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Messages
                </a>
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Last updated: {{ $communication->updated_at->format('M j, Y g:i A') }}</span>
                </div>
            </div>
            
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    ✏️ Edit Message
                </h1>
                <p class="text-lg text-gray-600">Update your communication details</p>
            </div>
        </div>

        <form action="{{ route('teacher.communications.update', $communication) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Message Basics -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Message Details
                    </h3>
                </div>
                
                <div class="p-8 space-y-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-3">
                            📝 Message Title
                        </label>
                        <input type="text" name="title" id="title" required
                               class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-lg @error('title') border-red-300 @enderror"
                               placeholder="Enter a clear, descriptive title..."
                               value="{{ old('title', $communication->title) }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type and Priority -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="type" class="block text-sm font-semibold text-gray-700 mb-3">
                                🏷️ Message Type
                            </label>
                            <select name="type" id="type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('type') border-red-300 @enderror">
                                <option value="">Choose type...</option>
                                <option value="announcement" {{ old('type', $communication->type) == 'announcement' ? 'selected' : '' }}>📢 Announcement</option>
                                <option value="notice" {{ old('type', $communication->type) == 'notice' ? 'selected' : '' }}>📋 Notice</option>
                                <option value="reminder" {{ old('type', $communication->type) == 'reminder' ? 'selected' : '' }}>⏰ Reminder</option>
                                <option value="event" {{ old('type', $communication->type) == 'event' ? 'selected' : '' }}>🎉 Event</option>
                            </select>
                            @error('type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="priority" class="block text-sm font-semibold text-gray-700 mb-3">
                                ⭐ Priority Level
                            </label>
                            <select name="priority" id="priority" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('priority') border-red-300 @enderror">
                                <option value="">Select priority...</option>
                                <option value="low" {{ old('priority', $communication->priority) == 'low' ? 'selected' : '' }}>🟢 Low Priority</option>
                                <option value="normal" {{ old('priority', $communication->priority) == 'normal' ? 'selected' : '' }}>🟡 Normal Priority</option>
                                <option value="high" {{ old('priority', $communication->priority) == 'high' ? 'selected' : '' }}>🟠 High Priority</option>
                            </select>
                            @error('priority')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Message Content -->
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-3">
                            💬 Your Message
                        </label>
                        <div class="relative">
                            <textarea name="message" id="message" rows="8" required
                                      class="w-full px-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 text-base resize-none @error('message') border-red-300 @enderror"
                                      placeholder="Write your message here... Be clear, informative, and engaging.">{{ old('message', $communication->message) }}</textarea>
                            <div class="absolute bottom-3 right-3 text-xs text-gray-400" id="charCount">{{ strlen($communication->message) }} characters</div>
                        </div>
                        @error('message')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">💡 Tip: Keep your message clear and organized for better engagement</p>
                    </div>
                </div>
            </div>

            <!-- Recipients -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Who Will Receive This Message?
                    </h3>
                </div>
                
                <div class="p-8 space-y-6">
                    <!-- Audience Type -->
                    <div>
                        <label for="target_audience" class="block text-sm font-semibold text-gray-700 mb-3">
                            👥 Choose Your Audience
                        </label>
                        <select name="target_audience" id="target_audience" required onchange="toggleTargetOptions()"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('target_audience') border-red-300 @enderror">
                            <option value="">Select audience...</option>
                            @foreach($targetOptions as $key => $label)
                                <option value="{{ $key }}" {{ old('target_audience', $communication->target_audience) == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('target_audience')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Specific Classes Selection -->
                    <div id="classesSelection" class="{{ old('target_audience', $communication->target_audience) == 'specific_class' ? '' : 'hidden' }}">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            🏫 Select Classes
                        </label>
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 max-h-64 overflow-y-auto">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($classes as $class)
                                    @php
                                        $selectedClasses = old('target_classes', $communication->target_classes ?? []);
                                        $isSelected = in_array($class->id, $selectedClasses);
                                    @endphp
                                    <label class="flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">
                                        <input type="checkbox" name="target_classes[]" value="{{ $class->id }}" 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                               {{ $isSelected ? 'checked' : '' }}>
                                        <div class="ml-3">
                                            <span class="text-sm font-medium text-gray-900">{{ $class->name }}</span>
                                            <p class="text-xs text-gray-500">({{ $class->students_count ?? 0 }} students)</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @error('target_classes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Specific Users Selection -->
                    <div id="usersSelection" class="{{ old('target_audience', $communication->target_audience) == 'specific_users' ? '' : 'hidden' }}">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            👤 Search and Select Users
                        </label>
                        <input type="text" id="userSearch" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent mb-4"
                               placeholder="🔍 Search by name or email...">
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 max-h-80 overflow-y-auto" id="usersList">
                            <!-- Users will be loaded here via JavaScript -->
                        </div>
                        @error('target_users')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Communication Options -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="px-8 py-6 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                        </svg>
                        Delivery & Options
                    </h3>
                </div>
                
                <div class="p-8 space-y-6">
                    <!-- Notification Options -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-4">
                            📱 How Should Recipients Be Notified?
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" name="send_email" value="1" 
                                       class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                       {{ old('send_email', $communication->send_email) ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-medium text-gray-900">📧 Email Notification</span>
                                    <p class="text-xs text-gray-500">Send via email</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" name="send_sms" value="1" 
                                       class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                       {{ old('send_sms', $communication->send_sms) ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-medium text-gray-900">📱 SMS Notification</span>
                                    <p class="text-xs text-gray-500">Send via text message</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" name="requires_acknowledgment" value="1" 
                                       class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                       {{ old('requires_acknowledgment', $communication->requires_acknowledgment) ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-medium text-gray-900">✋ Require Acknowledgment</span>
                                    <p class="text-xs text-gray-500">Recipients must confirm</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-8">
                    <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>💡 Changes will be saved and recipients will be notified</span>
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('teacher.communications.index') }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-xl text-gray-700 bg-white hover:bg-gray-50 transition-all duration-200 font-semibold">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Cancel
                            </a>
                            
                            <button type="submit" 
                                    class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                Update Message
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter
        const messageTextarea = document.getElementById('message');
        const charCount = document.getElementById('charCount');
        
        messageTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length + ' characters';
        });
        
        // Initialize toggle based on current selection
        toggleTargetOptions();
    });

    function toggleTargetOptions() {
        const targetAudience = document.getElementById('target_audience').value;
        const classesSelection = document.getElementById('classesSelection');
        const usersSelection = document.getElementById('usersSelection');
        
        classesSelection.classList.add('hidden');
        usersSelection.classList.add('hidden');
        
        if (targetAudience === 'specific_class') {
            classesSelection.classList.remove('hidden');
        } else if (targetAudience === 'specific_users') {
            usersSelection.classList.remove('hidden');
            loadUsers();
        }
    }

    function loadUsers() {
        // Pre-select existing users
        const selectedUsers = @json(old('target_users', $communication->target_users ?? []));
        
        fetch('{{ route("users.search-messaging") }}')
            .then(response => response.json())
            .then(data => {
                const usersList = document.getElementById('usersList');
                usersList.innerHTML = '';
                
                data.users.forEach(user => {
                    const isSelected = selectedUsers.includes(user.id);
                    const userDiv = document.createElement('label');
                    userDiv.className = 'flex items-center p-3 bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer mb-2';
                    userDiv.innerHTML = `
                        <input type="checkbox" name="target_users[]" value="${user.id}" 
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                               ${isSelected ? 'checked' : ''}>
                        <div class="ml-3 flex-1">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900">${user.name}</div>
                                    <div class="text-xs text-gray-500">${user.email} • ${user.role}</div>
                                </div>
                                <div class="text-lg">
                                    ${user.role === 'student' ? '🎓' : user.role === 'parent' ? '👨‍👩‍👧‍👦' : '👨‍🏫'}
                                </div>
                            </div>
                        </div>
                    `;
                    usersList.appendChild(userDiv);
                });
            })
            .catch(error => {
                console.error('Error loading users:', error);
                document.getElementById('usersList').innerHTML = `
                    <div class="text-center py-4 text-red-600">
                        <p>Error loading users. Please try again.</p>
                    </div>
                `;
            });
    }

    // User search functionality
    document.getElementById('userSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const userItems = document.querySelectorAll('#usersList label');
        
        userItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endpush
@endsection 