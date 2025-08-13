@extends('layouts.app')

@section('title', 'Two-Factor Authentication Setup')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt"></i>
                        Two-Factor Authentication Setup
                    </h4>
                </div>
                <div class="card-body">
                    @if($requires_2fa)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Required:</strong> Your role requires two-factor authentication to be enabled for enhanced security.
                        </div>
                    @endif

                    @if($is_enabled)
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            Two-factor authentication is currently <strong>enabled</strong> for your account.
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-key"></i>
                                            Recovery Codes
                                        </h6>
                                        <p class="card-text small text-muted">
                                            View and manage your backup recovery codes.
                                        </p>
                                        <a href="{{ route('2fa.recovery-codes') }}" class="btn btn-outline-primary btn-sm">
                                            View Recovery Codes
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-cog"></i>
                                            Settings
                                        </h6>
                                        <p class="card-text small text-muted">
                                            Manage your 2FA settings and preferences.
                                        </p>
                                        @if(!$requires_2fa)
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#disable2FAModal">
                                                Disable 2FA
                                            </button>
                                        @else
                                            <small class="text-muted">2FA cannot be disabled for your role.</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Two-factor authentication adds an extra layer of security to your account. 
                            You'll need an authenticator app like Google Authenticator, Authy, or Microsoft Authenticator.
                        </div>

                        <div id="setup-steps">
                            <!-- Step 1: Enable 2FA -->
                            <div id="step-1" class="setup-step">
                                <h5>Step 1: Enable Two-Factor Authentication</h5>
                                <p>Click the button below to generate your unique QR code and recovery codes.</p>
                                <button id="enable-2fa-btn" class="btn btn-primary">
                                    <i class="fas fa-qrcode"></i>
                                    Enable Two-Factor Authentication
                                </button>
                            </div>

                            <!-- Step 2: Scan QR Code (hidden initially) -->
                            <div id="step-2" class="setup-step" style="display: none;">
                                <h5>Step 2: Scan QR Code</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p>Scan this QR code with your authenticator app:</p>
                                        <div class="text-center">
                                            <img id="qr-code" src="" alt="2FA QR Code" class="img-fluid border">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <p>Or manually enter this secret key:</p>
                                        <div class="form-group">
                                            <label for="secret-key">Secret Key:</label>
                                            <div class="input-group">
                                                <input type="text" id="secret-key" class="form-control" readonly>
                                                <button class="btn btn-outline-secondary" type="button" onclick="copySecret()">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary" onclick="showStep3()">
                                    I've added it to my app
                                </button>
                            </div>

                            <!-- Step 3: Verify Setup (hidden initially) -->
                            <div id="step-3" class="setup-step" style="display: none;">
                                <h5>Step 3: Verify Setup</h5>
                                <p>Enter the 6-digit code from your authenticator app to verify the setup:</p>
                                <form id="verify-setup-form">
                                    <div class="form-group">
                                        <label for="verification-code">Authentication Code:</label>
                                        <input type="text" id="verification-code" class="form-control" 
                                               placeholder="000000" maxlength="6" pattern="[0-9]{6}" required>
                                        <small class="form-text text-muted">
                                            Enter the 6-digit code from your authenticator app.
                                        </small>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check"></i>
                                        Verify and Complete Setup
                                    </button>
                                </form>
                            </div>

                            <!-- Step 4: Save Recovery Codes (hidden initially) -->
                            <div id="step-4" class="setup-step" style="display: none;">
                                <h5>Setup Complete!</h5>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i>
                                    Two-factor authentication has been successfully enabled for your account.
                                </div>
                                
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle"></i> Important: Save Your Recovery Codes</h6>
                                    <p>Please save these recovery codes in a secure location. You can use them to access your account if you lose your authenticator device.</p>
                                    <div id="recovery-codes-display" class="bg-light p-3 rounded">
                                        <!-- Recovery codes will be populated here -->
                                    </div>
                                    <button class="btn btn-outline-primary mt-2" onclick="downloadRecoveryCodes()">
                                        <i class="fas fa-download"></i>
                                        Download Recovery Codes
                                    </button>
                                </div>
                                
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    Continue to Dashboard
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Disable 2FA Modal -->
@if($is_enabled && !$requires_2fa)
<div class="modal fade" id="disable2FAModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Disable Two-Factor Authentication</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('2fa.disable') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Warning:</strong> Disabling two-factor authentication will make your account less secure.
                    </div>
                    <div class="form-group">
                        <label for="current_password">Current Password:</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Disable 2FA</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
let recoveryCodesData = null;

document.getElementById('enable-2fa-btn').addEventListener('click', function() {
    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enabling...';
    btn.disabled = true;

    fetch('{{ route('2fa.enable') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('qr-code').src = data.data.qr_code_url;
            document.getElementById('secret-key').value = data.data.secret;
            recoveryCodesData = data.data.recovery_codes;
            
            document.getElementById('step-1').style.display = 'none';
            document.getElementById('step-2').style.display = 'block';
        } else {
            alert('Error: ' + data.message);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while enabling 2FA.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

document.getElementById('verify-setup-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const code = document.getElementById('verification-code').value;
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    btn.disabled = true;

    fetch('{{ route('2fa.verify-setup') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ code: code })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show recovery codes
            displayRecoveryCodes();
            document.getElementById('step-3').style.display = 'none';
            document.getElementById('step-4').style.display = 'block';
        } else {
            alert('Error: ' + data.message);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while verifying the code.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

function showStep3() {
    document.getElementById('step-2').style.display = 'none';
    document.getElementById('step-3').style.display = 'block';
    document.getElementById('verification-code').focus();
}

function copySecret() {
    const secretKey = document.getElementById('secret-key');
    secretKey.select();
    document.execCommand('copy');
    
    const btn = event.target.closest('button');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(() => {
        btn.innerHTML = originalHTML;
    }, 1000);
}

function displayRecoveryCodes() {
    const container = document.getElementById('recovery-codes-display');
    const codes = recoveryCodesData;
    
    let html = '<div class="row">';
    codes.forEach((code, index) => {
        html += `<div class="col-md-6 mb-2"><code>${code}</code></div>`;
    });
    html += '</div>';
    
    container.innerHTML = html;
}

function downloadRecoveryCodes() {
    const codes = recoveryCodesData.join('\n');
    const blob = new Blob([`School Management System - Two-Factor Authentication Recovery Codes\n\nGenerated: ${new Date().toISOString()}\n\n${codes}\n\nKeep these codes safe! You can use them to access your account if you lose your authenticator device.`], 
        { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '2fa-recovery-codes.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Auto-format verification code input
document.getElementById('verification-code').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 6) value = value.substring(0, 6);
    e.target.value = value;
});
</script>
@endpush 