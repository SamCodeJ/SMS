@props(['messageData' => null, 'userRole' => 'student'])

@if($messageData)
    <!-- Messages & Communications Section -->
    <div class="bg-white overflow-hidden shadow-lg rounded-xl mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Messages & Communications
                </h3>
                @if($messageData['unread_count'] > 0)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 animate-pulse">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2L13.09 8.26L20 9L15 14L16.18 21L10 17.77L3.82 21L5 14L0 9L6.91 8.26L10 2Z"></path>
                        </svg>
                        {{ $messageData['unread_count'] }} new
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Conversations -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-md font-medium text-gray-900">Recent Conversations</h4>
                        @if($userRole === 'student')
                            <a href="{{ route('student.messages.index') }}" class="text-sm text-purple-600 hover:text-purple-800">View all →</a>
                        @elseif($userRole === 'teacher')
                            <a href="{{ route('teacher.conversations.index') }}" class="text-sm text-purple-600 hover:text-purple-800">View all →</a>
                        @elseif($userRole === 'parent')
                            <a href="{{ route('parent.conversations.index') }}" class="text-sm text-purple-600 hover:text-purple-800">View all →</a>
                        @endif
                    </div>

                    @if($messageData['recent_conversations']->count() > 0)
                        <div class="space-y-3">
                            @foreach($messageData['recent_conversations'] as $conversation)
                                @php
                                    $lastMessage = $conversation->messages->first();
                                    $isUnread = $lastMessage && $lastMessage->sender_id !== auth()->id() && !$lastMessage->is_read;
                                @endphp
                                <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors {{ $isUnread ? 'bg-blue-50 border-blue-200' : '' }}">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 {{ $isUnread ? 'bg-blue-500' : 'bg-gray-400' }} rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <h5 class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $conversation->title ?? 'Conversation' }}
                                                </h5>
                                                @if($isUnread)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        New
                                                    </span>
                                                @endif
                                            </div>
                                            @if($lastMessage)
                                                <p class="text-xs text-gray-600 mt-1 truncate">
                                                    <span class="font-medium">{{ $lastMessage->sender->name }}:</span>
                                                    {{ Str::limit($lastMessage->content, 60) }}
                                                </p>
                                                <p class="text-xs text-gray-400 mt-1">
                                                    {{ $lastMessage->created_at->diffForHumans() }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-2 flex justify-end">
                                        @if($userRole === 'student')
                                            <a href="{{ route('student.messages.conversations.show', $conversation) }}" class="text-xs text-purple-600 hover:text-purple-800">View →</a>
                                        @elseif($userRole === 'teacher')
                                            <a href="{{ route('teacher.conversations.show', $conversation) }}" class="text-xs text-purple-600 hover:text-purple-800">View →</a>
                                        @elseif($userRole === 'parent')
                                            <a href="{{ route('parent.conversations.show', $conversation) }}" class="text-xs text-purple-600 hover:text-purple-800">View →</a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <p class="text-sm">No recent conversations</p>
                        </div>
                    @endif
                </div>

                <!-- Recent Communications -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-md font-medium text-gray-900">School Communications</h4>
                        @if($userRole === 'admin')
                            <a href="{{ route('admin.communications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all →</a>
                        @elseif($userRole === 'teacher')
                            <a href="{{ route('teacher.communications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all →</a>
                        @elseif($userRole === 'parent')
                            <a href="{{ route('parent.communications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all →</a>
                        @elseif($userRole === 'student')
                            <a href="{{ route('student.communications.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all →</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:text-blue-800">View all →</a>
                        @endif
                    </div>

                    @if($messageData['recent_communications']->count() > 0)
                        <div class="space-y-3">
                            @foreach($messageData['recent_communications'] as $communication)
                                <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <h5 class="text-sm font-medium text-gray-900 truncate">
                                                    {{ $communication->title }}
                                                </h5>
                                                @if($communication->priority === 'urgent')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        Urgent
                                                    </span>
                                                @elseif($communication->priority === 'high')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        High
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-600 mt-1 truncate">
                                                {{ Str::limit(strip_tags($communication->message), 80) }}
                                            </p>
                                            <div class="flex items-center justify-between mt-2">
                                                <p class="text-xs text-gray-400">
                                                    By {{ $communication->sender->name }} • {{ $communication->published_at->diffForHumans() }}
                                                </p>
                                                @if($userRole === 'admin')
                                                    <a href="{{ route('admin.communications.show', $communication) }}" class="text-xs text-blue-600 hover:text-blue-800">Read →</a>
                                                @elseif($userRole === 'teacher')
                                                    <a href="{{ route('teacher.communications.show', $communication) }}" class="text-xs text-blue-600 hover:text-blue-800">Read →</a>
                                                @elseif($userRole === 'parent')
                                                    <a href="{{ route('parent.communications.show', $communication) }}" class="text-xs text-blue-600 hover:text-blue-800">Read →</a>
                                                @elseif($userRole === 'student')
                                                    <a href="{{ route('student.communications.show', $communication) }}" class="text-xs text-blue-600 hover:text-blue-800">Read →</a>
                                                @else
                                                    <a href="{{ route('dashboard') }}" class="text-xs text-blue-600 hover:text-blue-800">Read →</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                            <p class="text-sm">No recent communications</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <div class="flex flex-wrap gap-3">
                    @if($userRole === 'student')
                        <a href="{{ route('student.messages.conversations.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            New Message
                        </a>
                        <a href="{{ route('student.messages.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            All Messages
                        </a>
                    @elseif($userRole === 'teacher')
                        <a href="{{ route('teacher.conversations.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            New Message
                        </a>
                        <a href="{{ route('teacher.communications.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                            </svg>
                            Send Announcement
                        </a>
                    @elseif($userRole === 'parent')
                        <a href="{{ route('parent.conversations.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Message Teacher
                        </a>
                    @else
                        @if($userRole === 'admin')
                            <a href="{{ route('admin.communications.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Send Message
                            </a>
                        @else
                            <a href="{{ route('communications.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Send Message
                            </a>
                        @endif
                    @endif
                    @if($userRole === 'admin')
                        <a href="{{ route('admin.communications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    @elseif($userRole === 'teacher')
                        <a href="{{ route('teacher.communications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    @elseif($userRole === 'parent')
                        <a href="{{ route('parent.communications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    @elseif($userRole === 'student')
                        <a href="{{ route('student.communications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-5a7.5 7.5 0 110-15c2.8 0 5.2 1.5 6.5 3.8L19 7"></path>
                            </svg>
                            All Announcements
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif 