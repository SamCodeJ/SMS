@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        💬 My Messages
                    </h1>
                    <p class="text-lg text-gray-600">Stay connected with teachers, classmates, and school updates!</p>
                </div>
                <div class="flex items-center space-x-3">
                    @if($unreadCount > 0)
                        <div class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium animate-pulse">
                            🔔 {{ $unreadCount }} unread
                        </div>
                    @endif
                    <a href="{{ route('student.messages.conversations.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        New Message
                    </a>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search & Filter Messages
                </h3>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('student.messages.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-2">🔍 Search Messages</label>
                        <input type="text" name="search" id="search" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                               placeholder="Search conversations, messages..." 
                               value="{{ $search }}">
                    </div>
                    
                    <!-- Filter -->
                    <div>
                        <label for="filter" class="block text-sm font-medium text-gray-700 mb-2">📂 Filter</label>
                        <select name="filter" id="filter" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>📥 All Messages</option>
                            <option value="unread" {{ $filter === 'unread' ? 'selected' : '' }}>🔔 Unread</option>
                            <option value="sent" {{ $filter === 'sent' ? 'selected' : '' }}>📤 Sent</option>
                            <option value="archived" {{ $filter === 'archived' ? 'selected' : '' }}>📦 Archived</option>
                        </select>
                    </div>
                    
                    <!-- Sort -->
                    <div>
                        <label for="sort_by" class="block text-sm font-medium text-gray-700 mb-2">🔄 Sort By</label>
                        <select name="sort_by" id="sort_by" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="updated_at" {{ $sortBy === 'updated_at' ? 'selected' : '' }}>⏰ Last Updated</option>
                            <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>📅 Created</option>
                            <option value="title" {{ $sortBy === 'title' ? 'selected' : '' }}>🔤 Title</option>
                        </select>
                    </div>
                    
                    <!-- Submit -->
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                            Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Messages Area -->
            <div class="lg:col-span-2 space-y-6">
                
                @if($conversations->isEmpty() && $communications->isEmpty())
                    <!-- Empty State -->
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="p-12 text-center">
                            <div class="w-24 h-24 bg-gradient-to-r from-purple-100 to-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-4xl">📮</span>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">No messages yet!</h3>
                            <p class="text-gray-600 mb-6">Start a conversation with your teachers or classmates to get started.</p>
                            <a href="{{ route('student.messages.conversations.create') }}" 
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Start Your First Conversation
                            </a>
                        </div>
                    </div>
                @else
                    
                    <!-- School Announcements -->
                    @if($communications->isNotEmpty())
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-red-50 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <span class="text-2xl mr-3">📢</span>
                                    School Announcements
                                    <span class="ml-auto bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-sm font-medium">
                                        {{ $communications->count() }}
                                    </span>
                                </h3>
                            </div>
                            <div class="p-6 space-y-4">
                                @foreach($communications as $communication)
                                    <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-4 border border-orange-200 hover:shadow-md transition-all duration-200">
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center">
                                                    <span class="text-white text-lg">📢</span>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $communication->subject }}</h4>
                                                <p class="text-gray-700 mb-3">{{ Str::limit($communication->content, 150) }}</p>
                                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                    <span class="flex items-center">
                                                        👤 {{ $communication->sender->name ?? 'School Admin' }}
                                                    </span>
                                                    <span class="flex items-center">
                                                        ⏰ {{ $communication->created_at->diffForHumans() }}
                                                    </span>
                                                    <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs font-medium">
                                                        Announcement
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Conversations -->
                    @if($conversations->isNotEmpty())
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <span class="text-2xl mr-3">💬</span>
                                    My Conversations
                                    <span class="ml-auto bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">
                                        {{ $conversations->count() }}
                                    </span>
                                </h3>
                            </div>
                            <div class="p-6 space-y-4">
                                @foreach($conversations as $conversation)
                                    @php
                                        $lastMessage = $conversation->messages->first();
                                        $isUnread = $lastMessage && $lastMessage->sender_id !== auth()->id() && !$lastMessage->is_read;
                                        $isArchived = $conversation->isArchived();
                                    @endphp
                                    <div class="group relative bg-gradient-to-r {{ $isUnread ? 'from-blue-50 to-purple-50 border-blue-200' : 'from-gray-50 to-gray-50 border-gray-200' }} rounded-xl p-4 border hover:shadow-lg transition-all duration-200 cursor-pointer {{ $isArchived ? 'opacity-60' : '' }}">
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0">
                                                <div class="w-12 h-12 {{ $isUnread ? 'bg-gradient-to-r from-blue-500 to-purple-500' : 'bg-gray-400' }} rounded-full flex items-center justify-center">
                                                    <span class="text-white text-lg">
                                                        {{ $isUnread ? '💌' : '💬' }}
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-2 mb-2">
                                                    <h4 class="text-lg font-semibold text-gray-900">
                                                        {{ $conversation->title ?? 'Conversation' }}
                                                    </h4>
                                                    @if($isUnread)
                                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium animate-pulse">
                                                            ✨ New
                                                        </span>
                                                    @endif
                                                    @if($isArchived)
                                                        <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">
                                                            📦 Archived
                                                        </span>
                                                    @endif
                                                </div>
                                                
                                                @if($lastMessage)
                                                    <p class="text-gray-700 mb-3 line-clamp-2">
                                                        <span class="font-medium">{{ $lastMessage->sender->name }}:</span> 
                                                        {{ Str::limit($lastMessage->content, 100) }}
                                                    </p>
                                                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                        <span class="flex items-center">
                                                            👥 {{ count($conversation->participants) }} participants
                                                        </span>
                                                        <span class="flex items-center">
                                                            ⏰ {{ $lastMessage->created_at->diffForHumans() }}
                                                        </span>
                                                        @if($lastMessage->priority !== 'normal')
                                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $lastMessage->priority === 'urgent' ? 'bg-red-100 text-red-800' : ($lastMessage->priority === 'high' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600') }}">
                                                                {{ $lastMessage->priority === 'urgent' ? '🚨' : ($lastMessage->priority === 'high' ? '⚡' : '📝') }}
                                                                {{ ucfirst($lastMessage->priority) }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Quick Actions -->
                                            <div class="flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                                <div class="relative" x-data="{ open: false }">
                                                    <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-white transition-colors">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                        </svg>
                                                    </button>
                                                    
                                                    <div x-show="open" @click.outside="open = false" x-transition 
                                                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-10">
                                                        <a href="{{ route('student.messages.conversations.show', $conversation) }}" 
                                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                            👁️ View Conversation
                                                        </a>
                                                        @if($isUnread)
                                                            <form method="POST" action="{{ route('student.messages.conversations.read', $conversation) }}" class="block">
                                                                @csrf
                                                                <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                                    ✅ Mark as Read
                                                                </button>
                                                            </form>
                                                        @endif
                                                        @if($isArchived)
                                                            <form method="POST" action="{{ route('student.messages.conversations.unarchive', $conversation) }}" class="block">
                                                                @csrf
                                                                <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                                    📥 Unarchive
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form method="POST" action="{{ route('student.messages.conversations.archive', $conversation) }}" class="block">
                                                                @csrf
                                                                <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                                    📦 Archive
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Pagination -->
                            @if($conversations->hasPages())
                                <div class="px-6 py-4 border-t border-gray-200">
                                    {{ $conversations->links() }}
                                </div>
                            @endif
                        </div>
                    @endif
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="text-xl mr-2">⚡</span>
                            Quick Actions
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('student.messages.conversations.create') }}" 
                           class="flex items-center justify-center w-full px-4 py-3 bg-gradient-to-r from-purple-500 to-indigo-500 hover:from-purple-600 hover:to-indigo-600 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                            ✍️ New Conversation
                        </a>
                        <a href="{{ route('student.messages.index', ['filter' => 'unread']) }}" 
                           class="flex items-center justify-between w-full px-4 py-3 bg-blue-50 text-blue-700 rounded-xl hover:bg-blue-100 transition-colors">
                            <span>🔔 Unread Messages</span>
                            @if($unreadCount > 0)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('student.messages.index', ['filter' => 'archived']) }}" 
                           class="flex items-center w-full px-4 py-3 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition-colors">
                            📦 Archived Messages
                        </a>
                    </div>
                </div>

                <!-- Available Contacts -->
                @if($availableUsers->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-pink-50 to-rose-50 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <span class="text-xl mr-2">👥</span>
                                Available Contacts
                            </h3>
                        </div>
                        <div class="p-6 space-y-3 max-h-80 overflow-y-auto">
                            @foreach($availableUsers->take(8) as $user)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-pink-400 to-rose-400 rounded-full flex items-center justify-center">
                                            <span class="text-white text-sm font-semibold">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('student.messages.conversations.create', ['user' => $user->id]) }}" 
                                       class="p-2 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-lg hover:from-purple-600 hover:to-indigo-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                            @if($availableUsers->count() > 8)
                                <div class="text-center pt-3">
                                    <a href="{{ route('student.messages.conversations.create') }}" 
                                       class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                                        View All ({{ $availableUsers->count() }} total) →
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Message Statistics -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-orange-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="text-xl mr-2">📊</span>
                            My Stats
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl">
                                <div class="text-3xl font-bold text-purple-600 mb-1">{{ $conversations->total() }}</div>
                                <div class="text-xs text-purple-700 font-medium">💬 Conversations</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-red-50 to-red-100 rounded-xl">
                                <div class="text-3xl font-bold text-red-600 mb-1">{{ $unreadCount }}</div>
                                <div class="text-xs text-red-700 font-medium">🔔 Unread</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                                <div class="text-3xl font-bold text-blue-600 mb-1">{{ $communications->count() }}</div>
                                <div class="text-xs text-blue-700 font-medium">📢 Announcements</div>
                            </div>
                            <div class="text-center p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-xl">
                                <div class="text-3xl font-bold text-green-600 mb-1">{{ $availableUsers->count() }}</div>
                                <div class="text-xs text-green-700 font-medium">👥 Contacts</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Compose Button for Mobile -->
<div class="fixed bottom-6 right-6 lg:hidden z-50">
    <a href="{{ route('student.messages.conversations.create') }}" 
       class="flex items-center justify-center w-14 h-14 bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-full shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-200">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
    </a>
</div>

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit search form on input change
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.closest('form').submit();
            }, 500);
        });
    }

    // Auto-submit filter forms
    const filterSelects = document.querySelectorAll('select[name="filter"], select[name="sort_by"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });

    // Confirm archive actions
    const archiveButtons = document.querySelectorAll('button[type="submit"]');
    archiveButtons.forEach(button => {
        if (button.textContent.includes('Archive')) {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to archive this conversation?')) {
                    e.preventDefault();
                }
            });
        }
    });

    // Real-time search
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length > 2) {
                fetch(`{{ route('student.messages.search') }}?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Search results:', data.results);
                    })
                    .catch(error => console.error('Search error:', error));
            }
        });
    }

    // Conversation click handler
    document.querySelectorAll('.group.relative').forEach(card => {
        card.addEventListener('click', function(e) {
            // Don't trigger if clicking on actions
            if (!e.target.closest('[x-data]') && !e.target.closest('form') && !e.target.closest('button')) {
                const conversationLink = this.querySelector('a[href*="conversations"]');
                if (conversationLink) {
                    window.location.href = conversationLink.href;
                }
            }
        });
    });
});
</script>
@endpush
@endsection 