@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-cyan-50 via-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        My Messages 📬
                    </h1>
                    <p class="text-lg text-gray-600">Stay updated with school announcements and communicate with your teachers</p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('student.messages.conversations.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-600 to-cyan-700 hover:from-cyan-700 hover:to-cyan-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Message Teacher
                    </a>
                    
                    <a href="{{ route('student.conversations.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1M7 8h2M7 8l4-4 4 4m0 0v11a1 1 0 01-1 1H6a1 1 0 01-1-1V8"></path>
                        </svg>
                        My Chats
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-cyan-100 text-sm font-medium uppercase tracking-wide">All Messages</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <span class="text-2xl">📬</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-cyan-500 rounded-full mr-2"></div>
                        Total communications
                    </div>
                </div>
            </div>

            <!-- New Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-green-500 to-green-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium uppercase tracking-wide">New Messages</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->where('read_at', null)->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <span class="text-2xl">✨</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                        Unread messages
                    </div>
                </div>
            </div>

            <!-- Important Messages -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-sm font-medium uppercase tracking-wide">Important</p>
                            <p class="text-white text-3xl font-bold">{{ isset($communications) ? $communications->whereIn('priority', ['high', 'urgent'])->count() : 0 }}</p>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-full p-3">
                            <span class="text-2xl">⚡</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                        Priority messages
                    </div>
                </div>
            </div>

            <!-- Need Response -->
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
                            <span class="text-2xl">📝</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                        Action required
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Timeline -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <span class="text-xl mr-2">📋</span>
                        Message Timeline
                    </h3>
                    <span class="text-sm text-gray-500">{{ isset($communications) ? $communications->count() : 0 }} messages</span>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flow-root">
                    <ul class="-mb-8">
                        @forelse($communications ?? [] as $index => $communication)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                        <span class="absolute top-5 left-5 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                    @endif
                                    
                                    <div class="relative flex items-start space-x-3">
                                        <!-- Message Icon -->
                                        <div class="relative">
                                            @php
                                                $typeColors = [
                                                    'announcement' => 'bg-blue-500',
                                                    'notice' => 'bg-yellow-500',
                                                    'reminder' => 'bg-green-500',
                                                    'event' => 'bg-purple-500',
                                                    'urgent' => 'bg-red-500'
                                                ];
                                                $typeEmojis = [
                                                    'announcement' => '📢',
                                                    'notice' => '📋',
                                                    'reminder' => '⏰',
                                                    'event' => '🎉',
                                                    'urgent' => '🚨'
                                                ];
                                                $type = $communication->type ?? 'announcement';
                                            @endphp
                                            
                                            <div class="h-10 w-10 rounded-full {{ $typeColors[$type] ?? 'bg-blue-500' }} flex items-center justify-center ring-8 ring-white">
                                                <span class="text-lg">{{ $typeEmojis[$type] ?? '💬' }}</span>
                                            </div>
                                            
                                            @if(!$communication->read_at)
                                                <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-red-400 ring-2 ring-white animate-pulse"></span>
                                            @endif
                                        </div>
                                        
                                        <!-- Message Content -->
                                        <div class="min-w-0 flex-1">
                                            <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-2xl p-6 hover:shadow-lg transition-all duration-200">
                                                <div class="flex items-start justify-between">
                                                    <div class="flex-1 min-w-0 mr-4">
                                                        <div class="flex items-center space-x-3 mb-2">
                                                            <h4 class="text-lg font-semibold text-gray-900">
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
                                                        </div>
                                                        
                                                        <p class="text-gray-600 mb-3 leading-relaxed">
                                                            {{ Str::limit($communication->content ?? 'No content available', 200) }}
                                                        </p>
                                                        
                                                        <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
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
                                                        </div>
                                                        
                                                        <!-- Acknowledgment Status -->
                                                        @if($communication->requires_acknowledgment ?? false)
                                                            @if($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0)
                                                                <div class="flex items-center bg-green-100 text-green-800 px-3 py-2 rounded-lg text-sm font-medium w-fit">
                                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                    ✅ You've acknowledged this message
                                                                </div>
                                                            @else
                                                                <div class="flex items-center bg-amber-100 text-amber-800 px-3 py-2 rounded-lg text-sm font-medium w-fit">
                                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                    📝 Please acknowledge this message
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Actions -->
                                                    <div class="flex items-center space-x-2">
                                                        <a href="{{ route('student.communications.show', $communication->id ?? 1) }}" 
                                                           class="p-2 text-cyan-600 hover:bg-cyan-100 rounded-lg transition-all duration-200"
                                                           title="View Details">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                            </svg>
                                                        </a>
                                                        
                                                        @if($communication->requires_acknowledgment ?? false)
                                                            @if(!($communication->acknowledgments && $communication->acknowledgments->where('user_id', auth()->id())->count() > 0))
                                                                <form method="POST" action="{{ route('student.communications.acknowledge', $communication->id ?? 1) }}" class="inline">
                                                                    @csrf
                                                                    <button type="submit" 
                                                                            class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-all duration-200"
                                                                            title="Acknowledge Message">
                                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                        </svg>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        @endif
                                                        
                                                        <!-- Reply to teacher -->
                                                        @if($communication->sender && $communication->sender->hasRole('teacher'))
                                                            <a href="{{ route('student.conversations.start-with', $communication->sender->id) }}" 
                                                               class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition-all duration-200"
                                                               title="Message Teacher">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                                                </svg>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-12">
                                <div class="text-6xl mb-4">📭</div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">No messages yet!</h3>
                                <p class="text-gray-600 mb-6">Your teachers and school will send important announcements here.</p>
                                <a href="{{ route('student.messages.conversations.create') }}" 
                                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-600 to-cyan-700 text-white rounded-xl hover:from-cyan-700 hover:to-cyan-800 transition-all duration-200">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Send Your First Message
                                </a>
                            </li>
                        @endforelse
                    </ul>
                </div>
                
                @if(isset($communications) && method_exists($communications, 'hasPages') && $communications->hasPages())
                    <div class="mt-8 pt-4 border-t border-gray-200">
                        {{ $communications->links() }}
                    </div>
                @endif
            </div>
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
    
    /* Custom animations */
    @keyframes bounce-gentle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    
    .animate-bounce-gentle {
        animation: bounce-gentle 2s infinite;
    }
</style>
@endpush
@endsection 