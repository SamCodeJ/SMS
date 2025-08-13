@if($notifications->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">No notifications found</h5>
        <p class="text-muted">You're all caught up! Check back later for new notifications.</p>
        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#testNotificationModal">
            <i class="fas fa-plus me-1"></i>Send Test Notification
        </a>
    </div>
@else
    <!-- Select All Header -->
    <div class="d-flex align-items-center p-3 border-bottom bg-light">
        <input type="checkbox" class="form-check-input me-3" id="selectAllNotifications">
        <label for="selectAllNotifications" class="form-check-label fw-bold">
            Select All ({{ $notifications->total() }} total)
        </label>
    </div>

    <!-- Notifications List -->
    @foreach($notifications as $notification)
        @php
            $data = $notification->data;
            $isUnread = is_null($notification->read_at);
            $priority = $data['priority'] ?? 'medium';
            $icon = $data['icon'] ?? 'bell';
            $title = $data['title'] ?? 'Notification';
            $message = $data['message'] ?? '';
            $actionUrl = $data['action_url'] ?? null;
            $createdAt = $notification->created_at;
        @endphp
        
        <div class="notification-item {{ $isUnread ? 'unread' : '' }} priority-{{ $priority }} border-bottom p-3" 
             data-notification-id="{{ $notification->id }}">
            <div class="d-flex align-items-start">
                <!-- Selection Checkbox -->
                <input type="checkbox" class="form-check-input notification-checkbox me-3 mt-2" 
                       value="{{ $notification->id }}">
                
                <!-- Notification Icon -->
                <div class="notification-icon icon-{{ $icon }} me-3 flex-shrink-0">
                    <i class="fas fa-{{ $icon }}"></i>
                </div>
                
                <!-- Notification Content -->
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <h6 class="mb-0 fw-bold {{ $isUnread ? 'text-primary' : 'text-muted' }}">
                            {{ $title }}
                            @if($isUnread)
                                <span class="badge bg-primary rounded-pill ms-2">New</span>
                            @endif
                            @if($priority === 'urgent')
                                <span class="badge bg-danger rounded-pill ms-2">Urgent</span>
                            @elseif($priority === 'high')
                                <span class="badge bg-warning rounded-pill ms-2">High</span>
                            @endif
                        </h6>
                        
                        <!-- Notification Actions -->
                        <div class="notification-actions ms-3 flex-shrink-0">
                            <div class="btn-group btn-group-sm">
                                @if($isUnread)
                                    <button class="btn btn-outline-success btn-sm mark-single-read" 
                                            data-notification-id="{{ $notification->id }}"
                                            title="Mark as read">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                                
                                @if($actionUrl)
                                    <a href="{{ $actionUrl }}" class="btn btn-outline-primary btn-sm" title="View">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                @endif
                                
                                <button class="btn btn-outline-danger btn-sm delete-single" 
                                        data-notification-id="{{ $notification->id }}"
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notification Message -->
                    <p class="mb-2 text-dark">{{ Str::limit($message, 200) }}</p>
                    
                    <!-- Notification Meta -->
                    <div class="d-flex justify-content-between align-items-center text-muted small">
                        <span>
                            <i class="fas fa-clock me-1"></i>
                            {{ $createdAt->diffForHumans() }}
                        </span>
                        
                        <div class="d-flex align-items-center gap-3">
                            <!-- Notification Type -->
                            <span class="badge bg-secondary">
                                {{ ucwords(str_replace(['Notification', 'App\\Notifications\\'], '', $notification->type)) }}
                            </span>
                            
                            <!-- Priority Indicator -->
                            <span class="priority-indicator priority-{{ $priority }}">
                                @switch($priority)
                                    @case('urgent')
                                        <i class="fas fa-exclamation-circle text-danger"></i>
                                        @break
                                    @case('high')
                                        <i class="fas fa-exclamation-triangle text-warning"></i>
                                        @break
                                    @case('medium')
                                        <i class="fas fa-circle text-info"></i>
                                        @break
                                    @case('low')
                                        <i class="fas fa-circle text-success"></i>
                                        @break
                                @endswitch
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="p-3 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Showing {{ $notifications->firstItem() }} to {{ $notifications->lastItem() }} 
                    of {{ $notifications->total() }} notifications
                </div>
                
                {{ $notifications->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    @endif
@endif

<script>
// Handle individual notification actions
document.addEventListener('click', function(e) {
    // Mark single notification as read
    if (e.target.closest('.mark-single-read')) {
        e.preventDefault();
        const notificationId = e.target.closest('.mark-single-read').dataset.notificationId;
        markSingleAsRead(notificationId);
    }
    
    // Delete single notification
    if (e.target.closest('.delete-single')) {
        e.preventDefault();
        const notificationId = e.target.closest('.delete-single').dataset.notificationId;
        if (confirm('Are you sure you want to delete this notification?')) {
            deleteSingleNotification(notificationId);
        }
    }
});

function markSingleAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove unread styling
            const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                
                // Remove "New" badge
                const newBadge = notificationItem.querySelector('.badge.bg-primary');
                if (newBadge && newBadge.textContent === 'New') {
                    newBadge.remove();
                }
                
                // Remove mark as read button
                const markReadBtn = notificationItem.querySelector('.mark-single-read');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
            }
            
            // Update unread count
            updateUnreadCount();
            showAlert('Notification marked as read', 'success');
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
        showAlert('Error marking notification as read', 'danger');
    });
}

function deleteSingleNotification(notificationId) {
    fetch('/notifications/delete', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ notification_ids: [notificationId] })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove notification from DOM
            const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.style.opacity = '0';
                notificationItem.style.transform = 'translateX(-100%)';
                setTimeout(() => {
                    notificationItem.remove();
                    
                    // Check if no notifications left
                    const remainingNotifications = document.querySelectorAll('.notification-item');
                    if (remainingNotifications.length === 0) {
                        location.reload(); // Reload to show empty state
                    }
                }, 300);
            }
            
            showAlert('Notification deleted', 'success');
        }
    })
    .catch(error => {
        console.error('Error deleting notification:', error);
        showAlert('Error deleting notification', 'danger');
    });
}
</script> 