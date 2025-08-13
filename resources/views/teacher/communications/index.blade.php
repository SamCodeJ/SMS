@extends('layouts.teacher')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 via-blue-50 to-teal-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        My Communications
                    </h1>
                    <p class="text-lg text-gray-600">Connect with students, parents, and colleagues</p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('teacher.communications.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        New Message
                    </a>
                    
                    <a href="{{ route('teacher.communications.class-messages.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Class Message
                    </a>
                    
                    <a href="{{ route('teacher.conversations.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1M7 8h2M7 8l4-4 4 4m0 0v11a1 1 0 01-1 1H6a1 1 0 01-1-1V8"></path>
                        </svg>
                        Conversations
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Sent Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-emerald-100 text-sm font-medium uppercase tracking-wide">Total Sent</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->where('sender_id', auth()->id())->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></div>
                        Messages you've sent
                    </div>
                </div>
            </div>

            <!-- Received Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Received</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->where('sender_id', '!=', auth()->id())->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 009.586 13H7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                        Messages from others
                    </div>
                </div>
            </div>

            <!-- Pending Acknowledgments -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-100 text-sm font-medium uppercase tracking-wide">Pending Response</p>
                            <p class="text-white text-3xl font-bold">
                                {{ isset($communications) ? $communications->where('requires_acknowledgment', true)->filter(function($comm) { 
                                    return !($comm->acknowledgments && $comm->acknowledgments->where('user_id', auth()->id())->count() > 0); 
                                })->count() : 0 }}
                            </p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-amber-500 rounded-full mr-2"></div>
                        Awaiting your response
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    Filter Messages
                </h3>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('teacher.communications.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Message Type</label>
                            <select name="type" id="type" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
                                <option value="all">All Types</option>
                                <option value="announcement" {{ request('type') == 'announcement' ? 'selected' : '' }}>📢 Announcement</option>
                                <option value="notice" {{ request('type') == 'notice' ? 'selected' : '' }}>📋 Notice</option>
                                <option value="reminder" {{ request('type') == 'reminder' ? 'selected' : '' }}>⏰ Reminder</option>
                                <option value="event" {{ request('type') == 'event' ? 'selected' : '' }}>🎉 Event</option>
                            </select>
                        </div>

                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority Level</label>
                            <select name="priority" id="priority" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
                                <option value="all">All Priorities</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                                <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>🟡 Normal</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>🟠 High</option>
                                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                            </select>
                        </div>

                        <div>
                            <label for="sender_type" class="block text-sm font-medium text-gray-700 mb-2">Message Direction</label>
                            <select name="sender_type" id="sender_type" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
                                <option value="all">All Messages</option>
                                <option value="sent" {{ request('sender_type') == 'sent' ? 'selected' : '' }}>📤 Sent by Me</option>
                                <option value="received" {{ request('sender_type') == 'received' ? 'selected' : '' }}>📥 Received</option>
                                <option value="class" {{ request('sender_type') == 'class' ? 'selected' : '' }}>🏫 Class Messages</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <a href="{{ route('teacher.communications.index') }}" 
                           class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200">
                            Clear Filters
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl hover:from-emerald-700 hover:to-emerald-800 transition-all duration-200">
                            Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Messages List -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Messages</h3>
                    <span class="text-sm text-gray-500">{{ isset($communications) ? $communications->count() : 0 }} messages</span>
                </div>
            </div>
            
            <div class="divide-y divide-gray-100">
                @forelse($communications ?? [] as $communication)
                    <div class="p-6 hover:bg-gradient-to-r hover:from-gray-50 hover:to-emerald-50 transition-all duration-200">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0 mr-4">
                                <div class="flex items-center space-x-3 mb-2">
                                    <!-- Sent/Received Indicator -->
                                    @if(($communication->sender_id ?? 0) == auth()->id())
                                        <div class="flex items-center bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-xs font-medium">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                            Sent
                                        </div>
                                    @else
                                        <div class="flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 009.586 13H7"></path>
                                            </svg>
                                            Received
                                        </div>
                                    @endif
                                    
                                    <h4 class="text-lg font-semibold text-gray-900 truncate">
                                        {{ $communication->title ?? 'Untitled Message' }}
                                    </h4>
                                    
                                    <!-- Priority Badge -->
                                    @php
                                        $priorityColors = [
                                            'low' => 'bg-green-100 text-green-800',
                                            'normal' => 'bg-yellow-100 text-yellow-800', 
                                            'high' => 'bg-orange-100 text-orange-800',
                                            'urgent' => 'bg-red-100 text-red-800'
                                        ];
                                        $priority = $communication->priority ?? 'normal';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $priorityColors[$priority] }}">
                                        {{ ucfirst($priority) }}
                                    </span>
                                </div>
                                
                                <p class="text-gray-600 text-sm line-clamp-2 mb-3">
                                    {{ Str::limit($communication->content ?? 'No content available', 150) }}
                                </p>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $communication->sender->name ?? 'Unknown' }}
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $communication->created_at ? $communication->created_at->diffForHumans() : 'Unknown' }}
                                    </span>
                                    @if(($communication->requires_acknowledgment ?? false) && ($communication->sender_id ?? 0) != auth()->id())
                                        @if($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0)
                                            <span class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Acknowledged
                                            </span>
                                        @else
                                            <span class="flex items-center text-amber-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Needs Response
                                            </span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('teacher.communications.show', $communication->id ?? 1) }}" 
                                   class="p-2 text-emerald-600 hover:bg-emerald-100 rounded-lg transition-all duration-200"
                                   title="View Details">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                
                                @if(($communication->sender_id ?? 0) == auth()->id())
                                    <a href="{{ route('teacher.communications.edit', $communication->id ?? 1) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition-all duration-200"
                                       title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                @endif
                                
                                @if(($communication->requires_acknowledgment ?? false) && ($communication->sender_id ?? 0) != auth()->id())
                                    @if(!($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0))
                                        <form method="POST" action="{{ route('teacher.communications.acknowledge', $communication->id ?? 1) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-all duration-200"
                                                    title="Acknowledge">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No messages found</h3>
                        <p class="text-gray-600 mb-6">Start communicating with your students and colleagues.</p>
                        <a href="{{ route('teacher.communications.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-xl hover:from-emerald-700 hover:to-emerald-800 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Send First Message
                        </a>
                    </div>
                @endforelse
            </div>
            
            @if(isset($communications) && method_exists($communications, 'hasPages') && $communications->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $communications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endpush
@endsection 