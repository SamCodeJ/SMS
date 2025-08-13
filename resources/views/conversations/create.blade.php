@extends('layouts.teacher')

@section('content')
<div class="space-y-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        ✨ Start New Conversation
                    </h1>
                    <p class="text-lg text-gray-600">Connect with your teachers, classmates, and friends!</p>
                </div>
                <a href="{{ route('student.messages.index') }}" 
                   class="inline-flex items-center px-4 py-2 text-purple-600 hover:text-purple-700 bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Messages
                </a>
            </div>
        </div>

        <!-- Main Form -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 bg-gradient-to-r from-purple-500 to-indigo-600">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <span class="text-3xl mr-3">💬</span>
                    Create Your Conversation
                </h2>
                <p class="text-purple-100 mt-2">Fill in the details below to start chatting!</p>
            </div>
            
            <form action="{{ route('conversations.store') }}" method="POST" class="p-8 space-y-8">
                @csrf
                
                <!-- Conversation Type Section -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-200">
                    <label for="type" class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                        <span class="text-2xl mr-3">🎯</span>
                        What type of conversation do you want to start?
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="relative">
                            <input type="radio" name="type" id="direct" value="direct" class="sr-only" checked>
                            <label for="direct" class="conversation-type-card">
                                <div class="text-3xl mb-3">👤</div>
                                <h3 class="font-semibold text-gray-900 mb-2">Direct Message</h3>
                                <p class="text-sm text-gray-600">One-on-one conversation with someone specific</p>
                            </label>
                        </div>
                        
                        <div class="relative">
                            <input type="radio" name="type" id="group" value="group" class="sr-only">
                            <label for="group" class="conversation-type-card">
                                <div class="text-3xl mb-3">👥</div>
                                <h3 class="font-semibold text-gray-900 mb-2">Group Chat</h3>
                                <p class="text-sm text-gray-600">Chat with multiple people at once</p>
                            </label>
                        </div>
                        
                        @if(auth()->user()->hasAnyRole(['parent', 'class_teacher', 'subject_teacher']))
                            <div class="relative">
                                <input type="radio" name="type" id="parent_teacher" value="parent_teacher" class="sr-only">
                                <label for="parent_teacher" class="conversation-type-card">
                                    <div class="text-3xl mb-3">🏫</div>
                                    <h3 class="font-semibold text-gray-900 mb-2">Parent-Teacher Conference</h3>
                                    <p class="text-sm text-gray-600">Formal discussion about academic progress</p>
                                </label>
                            </div>
                        @endif
                        
                        @if(auth()->user()->hasAnyRole(['class_teacher', 'subject_teacher', 'student']))
                            <div class="relative">
                                <input type="radio" name="type" id="class_discussion" value="class_discussion" class="sr-only">
                                <label for="class_discussion" class="conversation-type-card">
                                    <div class="text-3xl mb-3">📚</div>
                                    <h3 class="font-semibold text-gray-900 mb-2">Class Discussion</h3>
                                    <p class="text-sm text-gray-600">Academic discussion with classmates</p>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Title Field (for group conversations) -->
                <div id="title-field" class="hidden bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-200">
                    <label for="title" class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                        <span class="text-2xl mr-3">🏷️</span>
                        Give your conversation a catchy title
                    </label>
                    <input type="text" name="title" id="title" 
                           class="w-full px-4 py-3 border border-yellow-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent text-lg placeholder-gray-400 transition-all duration-200"
                           placeholder="e.g., Study Group for Math Test, Project Team Discussion..."
                           maxlength="255">
                    <p class="text-sm text-yellow-700 mt-2">💡 Make it descriptive so everyone knows what it's about!</p>
                </div>

                <!-- Participants Section -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
                    <label for="participants" class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                        <span class="text-2xl mr-3">👥</span>
                        Who do you want to chat with?
                    </label>
                    
                    <!-- Search and Filter -->
                    <div class="mb-4">
                        <input type="text" id="participant-search" 
                               class="w-full px-4 py-3 border border-green-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent text-lg placeholder-gray-400"
                               placeholder="🔍 Search for people by name or email...">
                    </div>
                    
                    <!-- Selected Participants Display -->
                    <div id="selected-participants" class="mb-4 flex flex-wrap gap-2"></div>
                    
                    <!-- Available Participants -->
                    <div class="max-h-64 overflow-y-auto border border-green-200 rounded-xl bg-white">
                        <div id="participants-list" class="space-y-2 p-4">
                            @if($recipient)
                                <div class="participant-item" data-user-id="{{ $recipient->id }}" data-user-name="{{ $recipient->name }}" data-user-email="{{ $recipient->email }}">
                                    <label class="flex items-center p-3 rounded-lg hover:bg-green-50 cursor-pointer transition-colors">
                                        <input type="checkbox" name="participants[]" value="{{ $recipient->id }}" class="participant-checkbox mr-3 text-green-600 rounded focus:ring-green-500" checked>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">{{ $recipient->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $recipient->email }}</div>
                                        </div>
                                        <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-emerald-400 rounded-full flex items-center justify-center">
                                            <span class="text-white font-semibold">{{ substr($recipient->name, 0, 1) }}</span>
                                        </div>
                                    </label>
                                </div>
                            @endif
                            @foreach($availableUsers as $user)
                                @if(!$recipient || $recipient->id !== $user->id)
                                    <div class="participant-item" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}" data-user-email="{{ $user->email }}">
                                        <label class="flex items-center p-3 rounded-lg hover:bg-green-50 cursor-pointer transition-colors">
                                            <input type="checkbox" name="participants[]" value="{{ $user->id }}" class="participant-checkbox mr-3 text-green-600 rounded focus:ring-green-500">
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                            </div>
                                            <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full flex items-center justify-center">
                                                <span class="text-white font-semibold">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                        </label>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <p class="text-sm text-green-700 mt-3">💡 Select multiple people for group conversations!</p>
                </div>

                <!-- Message Section -->
                <div class="bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl p-6 border border-pink-200">
                    <label for="message" class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                        <span class="text-2xl mr-3">💌</span>
                        Write your first message
                    </label>
                    <textarea name="message" id="message" rows="6"
                              class="w-full px-4 py-3 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent text-lg placeholder-gray-400 resize-none transition-all duration-200"
                              placeholder="Hey! I wanted to start a conversation about... 😊"
                              maxlength="10000" required></textarea>
                    <div class="flex justify-between items-center mt-3">
                        <p class="text-sm text-pink-700">✨ Be friendly and clear about what you want to discuss!</p>
                        <div class="text-sm text-gray-500">
                            <span id="char-count" class="font-semibold">0</span><span class="text-gray-400">/10,000 characters</span>
                        </div>
                    </div>
                </div>

                <!-- Priority and Settings -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Priority -->
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl p-6 border border-indigo-200">
                        <label for="priority" class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                            <span class="text-2xl mr-3">⚡</span>
                            How urgent is this?
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-indigo-50 cursor-pointer transition-colors">
                                <input type="radio" name="priority" value="low" class="mr-3 text-indigo-600 focus:ring-indigo-500">
                                <div class="flex items-center">
                                    <span class="text-xl mr-2">🐌</span>
                                    <div>
                                        <div class="font-medium text-gray-900">Low Priority</div>
                                        <div class="text-sm text-gray-500">No rush, just casual chat</div>
                                    </div>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-indigo-50 cursor-pointer transition-colors">
                                <input type="radio" name="priority" value="normal" class="mr-3 text-indigo-600 focus:ring-indigo-500" checked>
                                <div class="flex items-center">
                                    <span class="text-xl mr-2">📝</span>
                                    <div>
                                        <div class="font-medium text-gray-900">Normal Priority</div>
                                        <div class="text-sm text-gray-500">Regular conversation</div>
                                    </div>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-indigo-50 cursor-pointer transition-colors">
                                <input type="radio" name="priority" value="high" class="mr-3 text-indigo-600 focus:ring-indigo-500">
                                <div class="flex items-center">
                                    <span class="text-xl mr-2">⚡</span>
                                    <div>
                                        <div class="font-medium text-gray-900">High Priority</div>
                                        <div class="text-sm text-gray-500">Important, please respond soon</div>
                                    </div>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border border-red-200 rounded-lg hover:bg-red-50 cursor-pointer transition-colors">
                                <input type="radio" name="priority" value="urgent" class="mr-3 text-red-600 focus:ring-red-500">
                                <div class="flex items-center">
                                    <span class="text-xl mr-2">🚨</span>
                                    <div>
                                        <div class="font-medium text-gray-900">Urgent</div>
                                        <div class="text-sm text-gray-500">Need immediate attention!</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="bg-gradient-to-r from-purple-50 to-violet-50 rounded-xl p-6 border border-purple-200">
                        <h3 class="flex items-center text-lg font-semibold text-gray-900 mb-4">
                            <span class="text-2xl mr-3">🔐</span>
                            Security Options
                        </h3>
                        <div class="space-y-4">
                            <label class="flex items-start p-4 border border-purple-200 rounded-lg hover:bg-purple-50 cursor-pointer transition-colors">
                                <input type="checkbox" name="is_encrypted" id="is_encrypted" class="mt-1 mr-3 text-purple-600 rounded focus:ring-purple-500">
                                <div>
                                    <div class="font-medium text-gray-900 flex items-center">
                                        <span class="mr-2">🛡️</span>
                                        Encrypt this conversation
                                    </div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        Your messages will be encrypted for extra security and privacy
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('student.messages.index') }}" 
                       class="flex-1 inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 bg-white rounded-xl shadow-md hover:shadow-lg hover:bg-gray-50 transition-all duration-200 font-semibold">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span id="submit-text">Start Conversation 🚀</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
.conversation-type-card {
    @apply block w-full p-6 border-2 border-gray-200 rounded-xl text-center cursor-pointer transition-all duration-200 hover:border-purple-300 hover:shadow-md;
}

.conversation-type-card input:checked + & {
    @apply border-purple-500 bg-purple-50 shadow-lg transform scale-105;
}

.participant-item {
    transition: all 0.2s ease;
}

.participant-item:hover {
    transform: translateX(4px);
}

.selected-participant {
    @apply inline-flex items-center px-3 py-2 bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-800 rounded-lg text-sm font-medium;
}

.selected-participant button {
    @apply ml-2 p-1 text-purple-600 hover:text-purple-800 rounded-full hover:bg-purple-200 transition-colors;
}

#char-count.warning {
    @apply text-orange-600 font-bold;
}

#char-count.danger {
    @apply text-red-600 font-bold animate-pulse;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const titleField = document.getElementById('title-field');
    const titleInput = document.getElementById('title');
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('char-count');
    const submitButton = document.querySelector('button[type="submit"]');
    const submitText = document.getElementById('submit-text');
    const participantSearch = document.getElementById('participant-search');
    const participantsList = document.getElementById('participants-list');
    const selectedParticipantsDiv = document.getElementById('selected-participants');

    // Conversation type handling
    typeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'group' || this.value === 'class_discussion') {
                titleField.classList.remove('hidden');
                titleInput.required = true;
            } else {
                titleField.classList.add('hidden');
                titleInput.required = false;
                titleInput.value = '';
            }
            
            updateSubmitButton();
        });
    });

    // Character counter
    messageTextarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length;
        
        charCount.className = 'font-semibold';
        if (length > 9000) {
            charCount.classList.add('danger');
        } else if (length > 8000) {
            charCount.classList.add('warning');
        }
        
        updateSubmitButton();
    });

    // Participant search
    participantSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const participants = participantsList.querySelectorAll('.participant-item');
        
        participants.forEach(item => {
            const name = item.dataset.userName.toLowerCase();
            const email = item.dataset.userEmail.toLowerCase();
            
            if (name.includes(searchTerm) || email.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Selected participants management
    function updateSelectedParticipants() {
        const selectedCheckboxes = document.querySelectorAll('.participant-checkbox:checked');
        selectedParticipantsDiv.innerHTML = '';
        
        selectedCheckboxes.forEach(checkbox => {
            const item = checkbox.closest('.participant-item');
            const userName = item.dataset.userName;
            const userId = item.dataset.userId;
            
            const tag = document.createElement('div');
            tag.className = 'selected-participant';
            tag.innerHTML = `
                <span>👤 ${userName}</span>
                <button type="button" onclick="removeParticipant('${userId}')" class="remove-participant">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            `;
            selectedParticipantsDiv.appendChild(tag);
        });
        
        updateSubmitButton();
    }

    // Remove participant function
    window.removeParticipant = function(userId) {
        const checkbox = document.querySelector(`input[value="${userId}"]`);
        if (checkbox) {
            checkbox.checked = false;
            updateSelectedParticipants();
        }
    };

    // Listen for participant changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('participant-checkbox')) {
            updateSelectedParticipants();
        }
    });

    // Update submit button state
    function updateSubmitButton() {
        const selectedType = document.querySelector('input[name="type"]:checked')?.value;
        const selectedParticipants = document.querySelectorAll('.participant-checkbox:checked').length;
        const messageLength = messageTextarea.value.trim().length;
        const titleRequired = (selectedType === 'group' || selectedType === 'class_discussion') && !titleInput.value.trim();
        
        let isValid = true;
        let buttonText = 'Start Conversation 🚀';
        
        if (messageLength === 0) {
            isValid = false;
            buttonText = 'Please write a message first 📝';
        } else if (selectedParticipants === 0) {
            isValid = false;
            buttonText = 'Please select participants 👥';
        } else if (selectedType === 'direct' && selectedParticipants > 1) {
            isValid = false;
            buttonText = 'Direct message = 1 person only! 👤';
        } else if (titleRequired) {
            isValid = false;
            buttonText = 'Please add a title 🏷️';
        }
        
        submitButton.disabled = !isValid;
        submitText.textContent = buttonText;
        
        if (isValid) {
            submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            submitButton.classList.add('hover:-translate-y-0.5');
        } else {
            submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            submitButton.classList.remove('hover:-translate-y-0.5');
        }
    }

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const selectedType = document.querySelector('input[name="type"]:checked')?.value;
        const selectedParticipants = document.querySelectorAll('.participant-checkbox:checked').length;
        const messageLength = messageTextarea.value.trim().length;
        
        if (selectedType === 'direct' && selectedParticipants !== 1) {
            e.preventDefault();
            alert('🚫 Please select exactly one participant for a direct message!');
            return;
        }
        
        if (selectedType !== 'direct' && selectedParticipants === 0) {
            e.preventDefault();
            alert('🚫 Please select at least one participant!');
            return;
        }
        
        if (messageLength === 0) {
            e.preventDefault();
            alert('🚫 Please enter a message to start the conversation!');
            return;
        }
        
        // Show loading state
        submitButton.innerHTML = `
            <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Creating conversation... ✨
        `;
        submitButton.disabled = true;
    });

    // Initialize
    updateSelectedParticipants();
    updateSubmitButton();
});
</script>
@endpush
@endsection 