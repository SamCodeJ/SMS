@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-orange-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        Family Communications
                    </h1>
                    <p class="text-lg text-gray-600">Stay connected with your child's teachers and school</p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('parent.communications.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Message Teacher
                    </a>
                    
                    <a href="{{ route('parent.conversations.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1M7 8h2M7 8l4-4 4 4m0 0v11a1 1 0 01-1 1H6a1 1 0 01-1-1V8"></path>
                        </svg>
                        Conversations
                    </a>
                </div>
            </div>
        </div>

        <!-- Children Filter -->
        @if(auth()->user()->children && auth()->user()->children->count() > 1)
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                        Filter by Child
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <a href="{{ route('parent.communications.index') }}" 
                           class="flex items-center p-4 rounded-xl border {{ !request('child_id') ? 'border-rose-200 bg-rose-50' : 'border-gray-200 hover:bg-gray-50' }} transition-all duration-200">
                            <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-rose-600 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                All
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">All Children</p>
                                <p class="text-sm text-gray-500">View all messages</p>
                            </div>
                        </a>
                        
                        @foreach(auth()->user()->children as $child)
                            <a href="{{ route('parent.communications.index', ['child_id' => $child->id]) }}" 
                               class="flex items-center p-4 rounded-xl border {{ request('child_id') == $child->id ? 'border-rose-200 bg-rose-50' : 'border-gray-200 hover:bg-gray-50' }} transition-all duration-200">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                    {{ substr($child->user->name ?? 'C', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $child->user->name ?? 'Child' }}</p>
                                    <p class="text-sm text-gray-500">{{ $child->schoolClass->name ?? 'No class' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-rose-500 to-rose-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-rose-100 text-sm font-medium uppercase tracking-wide">Total Messages</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-rose-500 rounded-full mr-2"></div>
                        All communications
                    </div>
                </div>
            </div>

            <!-- Unread Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-amber-500 to-amber-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-amber-100 text-sm font-medium uppercase tracking-wide">Unread</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->where('read_at', null)->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 3h16a2 2 0 012 2v6a2 2 0 01-2 2h-2v-2a4 4 0 00-8 0v2H4a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-amber-500 rounded-full mr-2"></div>
                        Need your attention
                    </div>
                </div>
            </div>

            <!-- Pending Responses -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">Need Response</p>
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
                        <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                        Awaiting acknowledgment
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages List -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">School Messages</h3>
                    <span class="text-sm text-gray-500">{{ isset($communications) ? $communications->count() : 0 }} messages</span>
                </div>
            </div>
            
            <div class="divide-y divide-gray-100">
                @forelse($communications ?? [] as $communication)
                    <div class="p-6 hover:bg-gradient-to-r hover:from-gray-50 hover:to-rose-50 transition-all duration-200 {{ !$communication->read_at ? 'bg-blue-50/30' : '' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0 mr-4">
                                <div class="flex items-center space-x-3 mb-2">
                                    <!-- Unread Indicator -->
                                    @if(!$communication->read_at)
                                        <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                                    @endif
                                    
                                    <h4 class="text-lg font-semibold text-gray-900 truncate">
                                        {{ $communication->title ?? 'School Message' }}
                                    </h4>
                                    
                                    <!-- Priority Badge -->
                                    @php
                                        $priorityColors = [
                                            'low' => 'bg-green-100 text-green-800',
                                            'normal' => 'bg-blue-100 text-blue-800', 
                                            'high' => 'bg-orange-100 text-orange-800',
                                            'urgent' => 'bg-red-100 text-red-800'
                                        ];
                                        $priority = $communication->priority ?? 'normal';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $priorityColors[$priority] }}">
                                        {{ ucfirst($priority) }}
                                    </span>
                                    
                                    <!-- Type Badge -->
                                    @php
                                        $typeEmojis = [
                                            'announcement' => '📢',
                                            'notice' => '📋',
                                            'reminder' => '⏰',
                                            'event' => '🎉',
                                            'urgent' => '🚨'
                                        ];
                                        $type = $communication->type ?? 'announcement';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $typeEmojis[$type] ?? '💬' }} {{ ucfirst($type) }}
                                    </span>
                                </div>
                                
                                <p class="text-gray-600 text-sm line-clamp-2 mb-3">
                                    {{ Str::limit($communication->content ?? 'No content available', 150) }}
                                </p>
                                
                                <!-- Child-specific tag if applicable -->
                                @if($communication->target_student_id && $communication->targetStudent)
                                    <div class="flex items-center bg-blue-50 text-blue-800 px-3 py-1 rounded-full text-xs font-medium mb-3 w-fit">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        About {{ $communication->targetStudent->user->name ?? 'your child' }}
                                    </div>
                                @endif
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        From {{ $communication->sender->name ?? 'School' }}
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $communication->created_at ? $communication->created_at->diffForHumans() : 'Unknown' }}
                                    </span>
                                    @if($communication->requires_acknowledgment ?? false)
                                        @if($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0)
                                            <span class="flex items-center text-green-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Acknowledged
                                            </span>
                                        @else
                                            <span class="flex items-center text-amber-600 font-medium">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Response Required
                                            </span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Actions -->
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('parent.communications.show', $communication->id ?? 1) }}" 
                                   class="p-2 text-rose-600 hover:bg-rose-100 rounded-lg transition-all duration-200"
                                   title="View Details">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                
                                @if($communication->requires_acknowledgment ?? false)
                                    @if(!($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0))
                                        <form method="POST" action="{{ route('parent.communications.acknowledge', $communication->id ?? 1) }}" class="inline">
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
                                
                                <!-- Reply to teacher -->
                                @if($communication->sender && $communication->sender->hasRole('teacher'))
                                    <a href="{{ route('parent.conversations.start-with', $communication->sender->id) }}" 
                                       class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition-all duration-200"
                                       title="Reply to Teacher">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No messages yet</h3>
                        <p class="text-gray-600 mb-6">You'll see school announcements and messages from your child's teachers here.</p>
                        <a href="{{ route('parent.communications.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-rose-600 to-rose-700 text-white rounded-xl hover:from-rose-700 hover:to-rose-800 transition-all duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Contact Teacher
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