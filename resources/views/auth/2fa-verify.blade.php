@extends('layouts.guest')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt text-primary"></i>
                        Two-Factor Authentication
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <p class="text-muted">
                            Enter the 6-digit code from your authenticator app to continue.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('2fa.verify.submit') }}">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="code" class="form-label">Authentication Code</label>
                            <input type="text" 
                                   id="code" 
                                   name="code" 
                                   class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
                                   placeholder="000000"
                                   maxlength="6" 
                                   pattern="[0-9]{6}"
                                   autocomplete="one-time-code"
                                   autofocus
                                   required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check"></i>
                                Verify Code
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <hr>
                        <p class="text-muted mb-2">Lost your authenticator device?</p>
                        <a href="{{ route('2fa.recovery') }}" class="btn btn-link">
                            Use a recovery code instead
                        </a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-outline-secondary">
                            <i class="fas fa-sign-out-alt"></i>
                            Sign Out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
                <div class="card-footer text-center text-muted">
                    <small>
                        <i class="fas fa-info-circle"></i>
                        This code expires in 30 seconds
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-format code input
document.getElementById('code').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 6) value = value.substring(0, 6);
    e.target.value = value;
    
    // Auto-submit when 6 digits are entered
    if (value.length === 6) {
        this.form.submit();
    }
});

// Focus on the input when page loads
document.getElementById('code').focus();

// Add visual countdown timer (optional enhancement)
let timeLeft = 30;
function updateTimer() {
    const timerElement = document.querySelector('.card-footer small');
    if (timeLeft > 0) {
        timerElement.innerHTML = `<i class="fas fa-clock"></i> Code expires in ${timeLeft} seconds`;
        timeLeft--;
        setTimeout(updateTimer, 1000);
    } else {
        timerElement.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i> Code expired - please get a new code';
        timerElement.classList.add('text-warning');
    }
}

// Start timer
updateTimer();
</script>
@endpush 