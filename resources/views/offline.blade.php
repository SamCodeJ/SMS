@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <i class="fas fa-wifi-slash fa-4x text-muted mb-4"></i>
                    <h1 class="h3 mb-3">You're Offline</h1>
                    <p class="text-muted mb-4">
                        It seems you've lost your internet connection. Some features may be limited until you're back online.
                    </p>
                    <div class="d-grid gap-3">
                        <button class="btn btn-primary" onclick="window.location.reload()">
                            <i class="fas fa-sync-alt me-2"></i>Try Again
                        </button>
                        <a href="/" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Go to Homepage
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <h4 class="h5 mb-3">Available Offline Features:</h4>
                <div class="list-group">
                    <a href="/dashboard" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="/timetables" class="list-group-item list-group-item-action">
                        <i class="fas fa-calendar me-2"></i>Timetable
                    </a>
                    <a href="/grades" class="list-group-item list-group-item-action">
                        <i class="fas fa-star me-2"></i>Recent Grades
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Check connection status
window.addEventListener('online', function() {
    document.querySelector('.btn-primary').classList.remove('disabled');
    document.querySelector('.text-muted').textContent = 'You\'re back online! Click below to refresh the page.';
});

window.addEventListener('offline', function() {
    document.querySelector('.btn-primary').classList.add('disabled');
    document.querySelector('.text-muted').textContent = 'It seems you\'ve lost your internet connection. Some features may be limited until you\'re back online.';
});
</script>
@endpush
@endsection 