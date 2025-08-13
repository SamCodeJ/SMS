@extends('layouts.guest')

@section('title', 'Two-Factor Authentication Recovery')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-key text-warning"></i>
                        Account Recovery
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <p class="text-muted">
                            Enter one of your recovery codes to access your account.
                        </p>
                        <small class="text-muted">
                            Each recovery code can only be used once.
                        </small>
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
                            <label for="code" class="form-label">Recovery Code</label>
                            <input type="text" 
                                   id="code" 
                                   name="code" 
                                   class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
                                   placeholder="XXXX-XXXX"
                                   maxlength="9"
                                   style="text-transform: uppercase;"
                                   autocomplete="one-time-code"
                                   autofocus
                                   required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Format: XXXX-XXXX (e.g., AB12-CD34)
                            </small>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-unlock"></i>
                                Use Recovery Code
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <hr>
                        <p class="text-muted mb-2">Have your authenticator device?</p>
                        <a href="{{ route('2fa.verify') }}" class="btn btn-link">
                            <i class="fas fa-mobile-alt"></i>
                            Use authenticator code instead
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
                <div class="card-footer bg-warning bg-opacity-10">
                    <div class="text-center">
                        <small class="text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Important:</strong> Recovery codes can only be used once. 
                            Generate new codes after regaining access to your account.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-format recovery code input
document.getElementById('code').addEventListener('input', function(e) {
    let value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    
    // Add hyphen after 4 characters
    if (value.length > 4) {
        value = value.substring(0, 4) + '-' + value.substring(4, 8);
    }
    
    e.target.value = value;
    
    // Auto-submit when format is complete (8 characters + 1 hyphen)
    if (value.length === 9 && value.includes('-')) {
        this.form.submit();
    }
});

// Focus on the input when page loads
document.getElementById('code').focus();

// Handle paste events to auto-format
document.getElementById('code').addEventListener('paste', function(e) {
    setTimeout(() => {
        let value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        if (value.length > 4) {
            value = value.substring(0, 4) + '-' + value.substring(4, 8);
        }
        e.target.value = value;
    }, 10);
});
</script>
@endpush 