@extends('layouts.guest')

@section('title', 'Two-Factor Authentication - Teacher Portal')

@push('styles')
<style>
    .verification-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }
    
    .verification-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        animation: float 20s ease-in-out infinite;
    }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .code-input {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 3px;
        border-radius: 12px;
        margin: 0 4px;
    }
    
    .code-input input {
        background: white;
        border: none;
        border-radius: 9px;
        width: 50px;
        height: 60px;
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        color: #374151;
        transition: all 0.3s ease;
    }
    
    .code-input input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: scale(1.05);
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }
    
    .logo-animation {
        animation: logoFloat 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes logoFloat {
        0%, 100% { transform: translateY(0px) scale(1); }
        50% { transform: translateY(-10px) scale(1.05); }
    }
    
    .security-badge {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.4);
    }
    
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
</style>
@endpush

@section('content')
<div class="verification-container flex items-center justify-center">
    <div class="relative z-10 w-full max-w-lg mx-4">
        <!-- Logo and Header -->
        <div class="text-center mb-8">
            <div class="logo-animation inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 rounded-2xl backdrop-blur-sm mb-6 shadow-2xl">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">Two-Factor Authentication</h1>
            <p class="text-white text-opacity-90 text-lg">Enhanced security verification</p>
        </div>

        <!-- 2FA Form Card -->
        <div class="glass-card rounded-2xl p-8 shadow-2xl">
            <!-- Security Badge -->
            <div class="flex justify-center mb-8">
                <div class="security-badge inline-flex items-center px-4 py-2 rounded-full text-white text-sm font-semibold">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Secure Login Process
                </div>
            </div>

            <!-- Instructions -->
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Enter Verification Code</h2>
                <p class="text-gray-600 leading-relaxed">
                    Please enter the 6-digit verification code from your authenticator app to complete the secure login process.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L2.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div class="text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('teacher.2fa.verify') }}" id="verificationForm">
                @csrf
                
                <!-- 2FA Code Input -->
                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-4 text-center">
                        6-Digit Verification Code
                    </label>
                    
                    <div class="flex justify-center items-center space-x-2">
                        <div class="code-input">
                            <input type="text" 
                                   name="code_1" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off"
                                   autofocus>
                        </div>
                        <div class="code-input">
                            <input type="text" 
                                   name="code_2" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off">
                        </div>
                        <div class="code-input">
                            <input type="text" 
                                   name="code_3" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off">
                        </div>
                        <div class="w-4"></div> <!-- Spacer -->
                        <div class="code-input">
                            <input type="text" 
                                   name="code_4" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off">
                        </div>
                        <div class="code-input">
                            <input type="text" 
                                   name="code_5" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off">
                        </div>
                        <div class="code-input">
                            <input type="text" 
                                   name="code_6" 
                                   maxlength="1" 
                                   class="code-digit" 
                                   autocomplete="off">
                        </div>
                    </div>
                    
                    <!-- Hidden field for the complete code -->
                    <input type="hidden" name="code" id="complete_code">
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="btn-gradient w-full py-4 px-6 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105"
                        id="verifyButton"
                        disabled>
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Verify & Complete Login
                    </span>
                </button>
            </form>

            <!-- Additional Options -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="text-center space-y-4">
                    <div class="flex items-center justify-center space-x-4">
                        <a href="{{ route('teacher.recovery') }}" 
                           class="flex items-center text-sm text-gray-600 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m0 0a2 2 0 012 2 2 2 0 01-2 2m-2-2h.01M9 9h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Use Recovery Code
                        </a>
                        
                        <span class="text-gray-300">|</span>
                        
                        <a href="{{ route('teacher.help') }}" 
                           class="flex items-center text-sm text-gray-600 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Need Help?
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Information -->
        <div class="mt-6 p-4 bg-white bg-opacity-10 backdrop-blur-sm rounded-lg border border-white border-opacity-20">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-white mt-0.5 mr-3 flex-shrink-0 pulse-animation" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="text-sm font-semibold text-white mb-1">Security Information</h3>
                    <p class="text-xs text-white text-opacity-90 leading-relaxed">
                        Two-Factor Authentication adds an extra layer of security to your teacher account. 
                        If you don't have access to your authenticator app, use a recovery code instead.
                    </p>
                </div>
            </div>
        </div>

        <!-- Back to Login -->
        <div class="text-center mt-6">
            <a href="{{ route('teacher.login') }}" 
               class="text-white text-opacity-70 hover:text-white text-sm transition-colors flex items-center justify-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Login
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeInputs = document.querySelectorAll('.code-digit');
    const completeCodeInput = document.getElementById('complete_code');
    const verifyButton = document.getElementById('verifyButton');
    const form = document.getElementById('verificationForm');

    // Auto-focus first input
    if (codeInputs[0]) {
        codeInputs[0].focus();
    }

    // Handle input navigation and validation
    codeInputs.forEach((input, index) => {
        input.addEventListener('input', function(e) {
            const value = e.target.value;
            
            // Only allow digits
            if (!/^\d$/.test(value) && value !== '') {
                e.target.value = '';
                return;
            }

            // Move to next input if value is entered
            if (value && index < codeInputs.length - 1) {
                codeInputs[index + 1].focus();
            }

            // Update complete code and button state
            updateCompleteCode();
        });

        input.addEventListener('keydown', function(e) {
            // Handle backspace
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                codeInputs[index - 1].focus();
                codeInputs[index - 1].value = '';
                updateCompleteCode();
            }

            // Handle arrow keys
            if (e.key === 'ArrowLeft' && index > 0) {
                codeInputs[index - 1].focus();
            }
            if (e.key === 'ArrowRight' && index < codeInputs.length - 1) {
                codeInputs[index + 1].focus();
            }

            // Submit on Enter when all fields are filled
            if (e.key === 'Enter') {
                e.preventDefault();
                if (isCodeComplete()) {
                    form.submit();
                }
            }
        });

        // Handle paste
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').replace(/\D/g, '');
            
            if (pastedData.length === 6) {
                codeInputs.forEach((inp, idx) => {
                    inp.value = pastedData[idx] || '';
                });
                updateCompleteCode();
                codeInputs[5].focus();
            }
        });

        // Visual feedback on focus
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.1)';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    function updateCompleteCode() {
        const code = Array.from(codeInputs).map(input => input.value).join('');
        completeCodeInput.value = code;
        
        // Enable/disable verify button
        if (isCodeComplete()) {
            verifyButton.disabled = false;
            verifyButton.classList.remove('opacity-50');
            verifyButton.classList.add('cursor-pointer');
        } else {
            verifyButton.disabled = true;
            verifyButton.classList.add('opacity-50');
            verifyButton.classList.remove('cursor-pointer');
        }
    }

    function isCodeComplete() {
        return Array.from(codeInputs).every(input => input.value !== '');
    }

    // Auto-submit when code is complete
    function checkAutoSubmit() {
        if (isCodeComplete()) {
            setTimeout(() => {
                form.submit();
            }, 500); // Small delay for better UX
        }
    }

    // Enhanced form submission
    form.addEventListener('submit', function(e) {
        if (!isCodeComplete()) {
            e.preventDefault();
            showNotification('Please enter the complete 6-digit code.', 'error');
            return;
        }

        // Add loading state
        const originalContent = verifyButton.innerHTML;
        verifyButton.innerHTML = `
            <span class="flex items-center justify-center">
                <svg class="animate-spin w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Verifying...
            </span>
        `;
        verifyButton.disabled = true;
    });

    // Countdown timer for auto-logout (10 minutes)
    let timeLeft = 600; // 10 minutes in seconds
    function updateTimer() {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        if (timeLeft <= 0) {
            window.location.href = "{{ route('teacher.login') }}";
            return;
        }
        
        if (timeLeft <= 60) {
            showNotification(`Session expires in ${seconds} seconds`, 'warning');
        }
        
        timeLeft--;
        setTimeout(updateTimer, 1000);
    }
    updateTimer();

    // Utility function for notifications
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
            type === 'error' ? 'bg-red-500 text-white' : 
            type === 'warning' ? 'bg-yellow-500 text-white' : 'bg-blue-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L2.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Fade in
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateY(0)';
        }, 100);
        
        // Remove after 5 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-20px)';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl + V to focus on first empty field
        if (e.ctrlKey && e.key === 'v') {
            const firstEmpty = Array.from(codeInputs).find(input => !input.value);
            if (firstEmpty) {
                firstEmpty.focus();
            }
        }
    });

    // Initial setup
    updateCompleteCode();
    
    // Add smooth page transitions
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease-in-out';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);
});
</script>
@endsection 