@extends('layouts.app')

@section('title', 'Recovery Codes')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-key"></i>
                        Recovery Codes
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('new_codes'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Success!</strong> New recovery codes have been generated.
                        </div>
                    @endif

                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Important Information</h6>
                        <ul class="mb-0">
                            <li>Each recovery code can only be used <strong>once</strong></li>
                            <li>Keep these codes in a <strong>secure location</strong></li>
                            <li>Use them to access your account if you lose your authenticator device</li>
                        </ul>
                    </div>

                    @if(count($recovery_codes) > 0)
                        <h6>Your Recovery Codes:</h6>
                        <div class="bg-light p-4 rounded border">
                            <div class="row">
                                @foreach($recovery_codes as $index => $code)
                                    <div class="col-md-6 mb-2">
                                        <code class="fs-6">{{ $loop->iteration }}. {{ $code }}</code>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button class="btn btn-outline-primary me-2" onclick="copyAllCodes()">
                                <i class="fas fa-copy"></i>
                                Copy All Codes
                            </button>
                            <button class="btn btn-outline-secondary" onclick="downloadCodes()">
                                <i class="fas fa-download"></i>
                                Download
                            </button>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            You have no unused recovery codes.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Copy all codes to clipboard
function copyAllCodes() {
    const codes = @json($recovery_codes);
    const codesText = codes.map((code, index) => `${index + 1}. ${code}`).join('\n');
    
    navigator.clipboard.writeText(codesText).then(function() {
        showToast('Recovery codes copied to clipboard');
    }).catch(function() {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = codesText;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Recovery codes copied to clipboard');
    });
}

// Download codes as text file
function downloadCodes() {
    const codes = @json($recovery_codes);
    const codesText = `School Management System - Two-Factor Authentication Recovery Codes\n\nGenerated: ${new Date().toISOString()}\n\nRecovery Codes:\n${codes.map((code, index) => `${index + 1}. ${code}`).join('\n')}\n\nIMPORTANT:\n- Each code can only be used once\n- Keep these codes in a secure location\n- Generate new codes after using any of these\n- Use these codes to access your account if you lose your authenticator device`;
    
    const blob = new Blob([codesText], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '2fa-recovery-codes.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Show toast notification
function showToast(message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Initialize and show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove element after toast is hidden
    toast.addEventListener('hidden.bs.toast', () => {
        document.body.removeChild(toast);
    });
}

// Show new codes if they were just generated
@if(session('new_codes'))
    const newCodes = @json(session('new_codes'));
    console.log('New recovery codes generated:', newCodes);
@endif
</script>
@endpush 