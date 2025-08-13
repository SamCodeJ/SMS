@extends('layouts.admin')

@section('title', 'Notification Settings')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Notification Settings</h2>
            <p class="text-sm text-gray-600 mt-1">Manage how you receive communications and messages</p>
        </div>
                
                <div class="p-6">
                    <form action="{{ route('notification-settings.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Email Notifications -->
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Email Notifications</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <input type="checkbox" name="email_messages" id="email_messages" 
                                           class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->email_messages ? 'checked' : '' }}>
                                    <label for="email_messages" class="ml-3">
                                        <span class="font-medium text-gray-900">Direct Messages</span>
                                        <p class="text-sm text-gray-500">Receive emails for new direct messages and conversations</p>
                                    </label>
                                </div>
                                
                                <div class="flex items-start">
                                    <input type="checkbox" name="email_announcements" id="email_announcements" 
                                           class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->email_announcements ? 'checked' : '' }}>
                                    <label for="email_announcements" class="ml-3">
                                        <span class="font-medium text-gray-900">Announcements</span>
                                        <p class="text-sm text-gray-500">Receive emails for school announcements and notices</p>
                                    </label>
                                </div>
                                
                                <div class="flex items-start">
                                    <input type="checkbox" name="email_urgent_only" id="email_urgent_only" 
                                           class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->email_urgent_only ? 'checked' : '' }}>
                                    <label for="email_urgent_only" class="ml-3">
                                        <span class="font-medium text-gray-900">Urgent Messages Only</span>
                                        <p class="text-sm text-gray-500">Only receive emails for urgent priority messages</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- SMS Notifications -->
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">SMS Notifications</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <input type="checkbox" name="sms_messages" id="sms_messages" 
                                           class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->sms_messages ? 'checked' : '' }}>
                                    <label for="sms_messages" class="ml-3">
                                        <span class="font-medium text-gray-900">Direct Messages</span>
                                        <p class="text-sm text-gray-500">Receive SMS for new direct messages</p>
                                    </label>
                                </div>
                                
                                <div class="flex items-start">
                                    <input type="checkbox" name="sms_announcements" id="sms_announcements" 
                                           class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->sms_announcements ? 'checked' : '' }}>
                                    <label for="sms_announcements" class="ml-3">
                                        <span class="font-medium text-gray-900">Announcements</span>
                                        <p class="text-sm text-gray-500">Receive SMS for important announcements</p>
                                    </label>
                                </div>
                                
                                <div class="flex items-start">
                                    <input type="checkbox" name="sms_urgent_only" id="sms_urgent_only" 
                                           class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->sms_urgent_only ? 'checked' : '' }}>
                                    <label for="sms_urgent_only" class="ml-3">
                                        <span class="font-medium text-gray-900">Urgent Messages Only</span>
                                        <p class="text-sm text-gray-500">Only receive SMS for urgent priority messages</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Push Notifications -->
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Push Notifications</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <input type="checkbox" name="push_notifications" id="push_notifications" 
                                           class="mt-1 h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded" value="1" 
                                           {{ $settings->push_notifications ? 'checked' : '' }}>
                                    <label for="push_notifications" class="ml-3">
                                        <span class="font-medium text-gray-900">Browser Push Notifications</span>
                                        <p class="text-sm text-gray-500">Receive push notifications in your browser</p>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Quiet Hours -->
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900">Quiet Hours</h3>
                            </div>
                            <div class="space-y-4">
                                <p class="text-sm text-gray-600">Set hours when you don't want to receive notifications (except urgent messages)</p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="quiet_start" class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                        <input type="time" name="quiet_hours[start]" id="quiet_start" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                               value="{{ $settings->quiet_hours['start'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label for="quiet_end" class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                                        <input type="time" name="quiet_hours[end]" id="quiet_end" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                               value="{{ $settings->quiet_hours['end'] ?? '' }}">
                                    </div>
                                </div>
                                
                                <p class="text-sm text-gray-500">
                                    Leave blank to disable quiet hours. Urgent messages will always be delivered.
                                </p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-wrap gap-3 justify-between items-center pt-6 border-t border-gray-200">
                            <div class="flex flex-wrap gap-3">
                                <button @click="showTestModal = true" type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    Test Notifications
                                </button>
                                <a href="{{ route('notification-settings.export') }}" class="px-4 py-2 text-sm font-medium text-blue-700 bg-white border border-blue-300 rounded-lg hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    Export Settings
                                </a>
                                <form action="{{ route('notification-settings.reset') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-yellow-700 bg-white border border-yellow-300 rounded-lg hover:bg-yellow-50 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2" 
                                            onclick="return confirm('Reset all settings to default values?')">
                                        Reset to Default
                                    </button>
                                </form>
                            </div>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Blocked Users -->
            @if($blockedUsers->count() > 0 || true)
                <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900">Blocked Users</h3>
                        </div>
                        <button @click="showBlockModal = true; loadBlockUsers()" type="button" class="px-3 py-1 text-sm font-medium text-blue-700 bg-white border border-blue-300 rounded-lg hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Block User
                        </button>
                    </div>
                    <div class="p-6">
                        @if($blockedUsers->count() > 0)
                            <div class="space-y-3">
                                @foreach($blockedUsers as $blockedUser)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $blockedUser->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $blockedUser->email }}</p>
                                        </div>
                                        <form action="{{ route('notification-settings.unblock-user', $blockedUser->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-sm font-medium text-green-700 bg-white border border-green-300 rounded-lg hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                                Unblock
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No blocked users</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Test Notifications Modal -->
<div x-data="{ showTestModal: false }" x-show="showTestModal" @click.away="showTestModal = false" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Test Notifications</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Send a test notification to verify your settings are working correctly.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <div class="space-y-3 w-full">
                    <form action="{{ route('notification-settings.test') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="type" value="email">
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-blue-700 bg-white border border-blue-300 rounded-lg hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Send Test Email
                        </button>
                    </form>
                    
                    @if(auth()->user()->phone)
                        <form action="{{ route('notification-settings.test') }}" method="POST" class="w-full">
                            @csrf
                            <input type="hidden" name="type" value="sms">
                            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-green-700 bg-white border border-green-300 rounded-lg hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Send Test SMS
                            </button>
                        </form>
                    @endif
                    
                    <form action="{{ route('notification-settings.test') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="type" value="push">
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-purple-700 bg-white border border-purple-300 rounded-lg hover:bg-purple-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            Send Test Push
                        </button>
                    </form>
                    
                    <button @click="showTestModal = false" type="button" class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Block User Modal -->
<div x-data="{ showBlockModal: false }" x-show="showBlockModal" @click.away="showBlockModal = false" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="{{ route('notification-settings.block-user') }}" method="POST">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Block User</h3>
                            <div class="mt-2">
                                <div class="mb-4">
                                    <label for="block_user_id" class="block text-sm font-medium text-gray-700 mb-2">Select User to Block</label>
                                    <select name="user_id" id="block_user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500" required>
                                        <option value="">Choose a user...</option>
                                    </select>
                                </div>
                                <p class="text-sm text-gray-500">Blocked users will not be able to send you direct messages.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Block User
                    </button>
                    <button @click="showBlockModal = false" type="button" class="mt-3 w-full sm:w-auto px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load available users for blocking when modal opens
    const userSelect = document.getElementById('block_user_id');
    
    // Function to load users when block modal opens
    window.loadBlockUsers = function() {
        // Clear existing options
        userSelect.innerHTML = '<option value="">Loading...</option>';
        
        // Fetch available users
        fetch('{{ route("notification-settings.show") }}/../get-available-users')
            .then(response => response.json())
            .then(users => {
                userSelect.innerHTML = '<option value="">Choose a user...</option>';
                users.forEach(user => {
                    const option = document.createElement('option');
                    option.value = user.id;
                    option.textContent = `${user.name} (${user.email})`;
                    userSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error loading users:', error);
                userSelect.innerHTML = '<option value="">Error loading users</option>';
            });
    };

    // Update quiet hours logic
    const quietStart = document.getElementById('quiet_start');
    const quietEnd = document.getElementById('quiet_end');
    
    [quietStart, quietEnd].forEach(input => {
        input.addEventListener('change', function() {
            if (quietStart.value && quietEnd.value) {
                const start = new Date(`2000-01-01 ${quietStart.value}`);
                const end = new Date(`2000-01-01 ${quietEnd.value}`);
                
                if (end <= start) {
                    alert('End time must be after start time');
                    this.value = '';
                }
            }
        });
    });

    // Notification preferences logic
    const emailUrgentOnly = document.getElementById('email_urgent_only');
    const smsUrgentOnly = document.getElementById('sms_urgent_only');
    const emailMessages = document.getElementById('email_messages');
    const emailAnnouncements = document.getElementById('email_announcements');
    const smsMessages = document.getElementById('sms_messages');
    const smsAnnouncements = document.getElementById('sms_announcements');

    // When urgent only is checked, disable other email options
    emailUrgentOnly.addEventListener('change', function() {
        if (this.checked) {
            emailMessages.checked = false;
            emailAnnouncements.checked = false;
            emailMessages.disabled = true;
            emailAnnouncements.disabled = true;
        } else {
            emailMessages.disabled = false;
            emailAnnouncements.disabled = false;
        }
    });

    smsUrgentOnly.addEventListener('change', function() {
        if (this.checked) {
            smsMessages.checked = false;
            smsAnnouncements.checked = false;
            smsMessages.disabled = true;
            smsAnnouncements.disabled = true;
        } else {
            smsMessages.disabled = false;
            smsAnnouncements.disabled = false;
        }
    });

    // Initialize state
    if (emailUrgentOnly.checked) {
        emailMessages.disabled = true;
        emailAnnouncements.disabled = true;
    }
    
    if (smsUrgentOnly.checked) {
        smsMessages.disabled = true;
        smsAnnouncements.disabled = true;
    }
});
</script>
@endsection 