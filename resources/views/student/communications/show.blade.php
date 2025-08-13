@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header with Back Button -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('student.communications.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 mr-4">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                    <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $communication->title }}</h1>
                    <div class="flex items-center text-gray-500 text-sm">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mr-2
                            @if($communication->priority === 'high') bg-red-100 text-red-800
                            @elseif($communication->priority === 'medium') bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800
                            @endif">
                                {{ ucfirst($communication->priority) }}
                            </span>
                        <i class="fas fa-clock mr-1"></i>
                            {{ $communication->created_at->format('M j, Y g:i A') }}
                        </div>
                    </div>
                </div>
            <div class="flex gap-2">
                    @if($communication->sender_id === auth()->id())
                    <a href="{{ route('student.communications.edit', $communication) }}" class="inline-flex items-center px-3 py-2 border border-indigo-300 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                    @endif
                </div>
            </div>

            <!-- Main Content Card -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                    <!-- Sender Info -->
                <div class="flex items-center mb-6 pb-4 border-b border-gray-200">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $communication->sender->name }}</h3>
                        <div class="text-gray-500 text-sm">
                            <i class="fas fa-envelope mr-1"></i>{{ $communication->sender->email }}
                                <span class="mx-2">•</span>
                            <i class="fas fa-tag mr-1"></i>{{ ucfirst($communication->type) }}
                            </div>
                        </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 border">{{ $communication->target_audience }}</span>
                        </div>
                    </div>

                    <!-- Message Content -->
                <div class="mb-6">
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-4 border-l-4 border-indigo-500">
                        <div class="prose max-w-none text-gray-700">
                            {!! nl2br(e($communication->message)) !!}
                        </div>
                        </div>
                    </div>

                    <!-- Attachments -->
                    @if(!empty($communication->attachments))
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-paperclip mr-2 text-indigo-500"></i>Attachments ({{ count($communication->attachments) }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($communication->attachments as $attachment)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-file text-white text-sm"></i>
                                                </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="truncate font-medium text-gray-900">{{ $attachment['original_name'] ?? basename($attachment['file_path'] ?? '') }}</div>
                                            <div class="text-gray-500 text-sm">{{ number_format(($attachment['file_size'] ?? 0) / 1024, 1) }} KB</div>
                                                </div>
                                                <a href="{{ url('files/' . ($attachment['file_path'] ?? '')) }}" 
                                           class="inline-flex items-center px-2 py-1 border border-indigo-300 rounded text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" target="_blank">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Communication Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Target Classes</label>
                        <div class="text-gray-900">
                                    @if(!empty($communication->target_classes))
                                        @foreach($communication->target_classes as $classId)
                                            @php $class = \App\Models\SchoolClass::find($classId) @endphp
                                            @if($class)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1">{{ $class->name }}</span>
                                            @endif
                                        @endforeach
                                    @else
                                <span class="text-gray-500">All Classes</span>
                                    @endif
                                </div>
                            </div>
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Expires</label>
                        <div class="text-gray-900">
                                    @if($communication->expires_at)
                                        {{ $communication->expires_at->format('M j, Y g:i A') }}
                                    @else
                                <span class="text-gray-500">No expiration</span>
                                    @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acknowledgment Section -->
            @if($communication->requires_acknowledgment)
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 rounded-t-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-0">
                        <i class="fas fa-check-circle mr-2 text-green-500"></i>Acknowledgment Required
                    </h3>
                    </div>
                <div class="p-6">
                        @if($userAcknowledgment && $userAcknowledgment->acknowledged_at)
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-2xl text-green-500 mr-4"></i>
                                    <div>
                                    <h4 class="text-lg font-semibold text-green-800 mb-1">Acknowledged!</h4>
                                    <p class="text-green-700 text-sm mb-1">You acknowledged this communication on {{ $userAcknowledgment->acknowledged_at->format('F j, Y \a\t g:i A') }}</p>
                                        @if($userAcknowledgment->response)
                                        <p class="text-green-600 text-sm">Your response: "{{ $userAcknowledgment->response }}"</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <form action="{{ route('student.communications.acknowledge', $communication) }}" method="POST">
                                @csrf
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-3">
                                    <label for="response" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-comment mr-1"></i>Optional Response
                                        </label>
                                    <textarea name="response" id="response" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" rows="3" 
                                                  placeholder="Add any comments or feedback about this communication..."></textarea>
                                    </div>
                                <div class="flex items-end">
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <i class="fas fa-check-circle mr-2"></i>Acknowledge
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Recipients List (for sender) -->
            @if($communication->sender_id === auth()->id() && $communication->acknowledgments->count() > 0)
            <div class="bg-white rounded-lg shadow mt-6">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 rounded-t-lg">
                    <h3 class="text-lg font-semibold text-gray-900 mb-0">
                        <i class="fas fa-users mr-2"></i>Recipients & Acknowledgments
                    </h3>
                    </div>
                <div class="overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recipient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acknowledged At</th>
                                    </tr>
                                </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($communication->acknowledgments as $acknowledgment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-white text-xs"></i>
                                                    </div>
                                                    <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $acknowledgment->user->name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $acknowledgment->user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ $acknowledgment->user->roles->first()->name ?? 'N/A' }}</span>
                                            </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                                @if($acknowledgment->acknowledged_at)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Acknowledged</span>
                                                @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                                @endif
                                            </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                                @if($acknowledgment->acknowledged_at)
                                                <div class="text-sm text-green-600">
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                        {{ $acknowledgment->acknowledged_at->format('M j, Y g:i A') }}
                                                    </div>
                                                @else
                                                <span class="text-sm text-gray-500">Not acknowledged</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection 