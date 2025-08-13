@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-bell me-2"></i>Notifications</h2>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" id="markAllReadBtn">
                        <i class="fas fa-check-double me-1"></i>Mark All Read
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-download me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('notifications.export', ['format' => 'json']) }}">JSON</a></li>
                            <li><a class="dropdown-item" href="{{ route('notifications.export', ['format' => 'csv']) }}">CSV</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('notification-settings.show') }}" class="btn btn-outline-info">
                        <i class="fas fa-cog me-1"></i>Settings
                    </a>
                </div>
            </div>

            <!-- Notification Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center bg-primary text-white">
                        <div class="card-body">
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                            <small>Total Notifications</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-warning text-white">
                        <div class="card-body">
                            <h3 class="mb-0">{{ $stats['unread'] }}</h3>
                            <small>Unread</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-info text-white">
                        <div class="card-body">
                            <h3 class="mb-0">{{ $stats['today'] }}</h3>
                            <small>Today</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-success text-white">
                        <div class="card-body">
                            <h3 class="mb-0">{{ $stats['this_week'] }}</h3>
                            <small>This Week</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form id="filterForm" class="row g-3">
                        <div class="col-md-3">
                            <label for="filterStatus" class="form-label">Status</label>
                            <select class="form-select" id="filterStatus" name="filter">
                                <option value="all">All</option>
                                <option value="unread">Unread</option>
                                <option value="read">Read</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filterType" class="form-label">Type</label>
                            <select class="form-select" id="filterType" name="type">
                                <option value="all">All Types</option>
                                @foreach($notificationTypes as $type)
                                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filterPriority" class="form-label">Priority</label>
                            <select class="form-select" id="filterPriority" name="priority">
                                <option value="all">All Priorities</option>
                                <option value="urgent">Urgent</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                                <i class="fas fa-times me-1"></i>Clear
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bulk Actions -->
            <div class="card mb-4" id="bulkActionsCard" style="display: none;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <span id="selectedCount">0 notifications selected</span>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-success" id="bulkMarkRead">
                                <i class="fas fa-check me-1"></i>Mark Read
                            </button>
                            <button class="btn btn-sm btn-danger" id="bulkDelete">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications List -->
            <div class="card">
                <div class="card-body p-0">
                    <div id="notificationsContainer">
                        @include('notifications.partials.list', ['notifications' => $notifications])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Test Notification Modal -->
<div class="modal fade" id="testNotificationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Test Notifications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Send a test notification to verify your settings are working correctly.</p>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" data-test-type="message">
                        <i class="fas fa-envelope me-2"></i>Test Message Notification
                    </button>
                    <button class="btn btn-outline-success" data-test-type="grade">
                        <i class="fas fa-star me-2"></i>Test Grade Notification
                    </button>
                    <button class="btn btn-outline-warning" data-test-type="fee">
                        <i class="fas fa-dollar-sign me-2"></i>Test Fee Notification
                    </button>
                    <button class="btn btn-outline-info" data-test-type="event">
                        <i class="fas fa-calendar me-2"></i>Test Event Notification
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.notification-item {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.notification-item.unread {
    background-color: #f8f9fa;
    border-left-color: #007bff;
}

.notification-item:hover {
    background-color: #e9ecef;
}

.notification-item.selected {
    background-color: #e7f3ff;
    border-left-color: #007bff;
}

.priority-urgent {
    border-left-color: #dc3545 !important;
}

.priority-high {
    border-left-color: #fd7e14 !important;
}

.priority-medium {
    border-left-color: #ffc107 !important;
}

.priority-low {
    border-left-color: #28a745 !important;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: white;
}

.icon-bell { background-color: #007bff; }
.icon-envelope { background-color: #28a745; }
.icon-star { background-color: #ffc107; }
.icon-dollar-sign { background-color: #dc3545; }
.icon-calendar { background-color: #6f42c1; }
.icon-exclamation-triangle { background-color: #fd7e14; }

.notification-actions {
    opacity: 0;
    transition: opacity 0.2s ease;
}

.notification-item:hover .notification-actions {
    opacity: 1;
}

@media (max-width: 768px) {
    .notification-actions {
        opacity: 1;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedNotifications = new Set();
    let polling = false;

    // Initialize real-time updates
    startPolling();

    // Filter form handling
    document.getElementById('filterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        loadNotifications();
    });

    // Clear filters
    document.getElementById('clearFilters').addEventListener('click', function() {
        document.getElementById('filterForm').reset();
        loadNotifications();
    });

    // Mark all as read
    document.getElementById('markAllReadBtn').addEventListener('click', function() {
        markAsRead([]);
    });

    // Bulk actions
    document.getElementById('bulkMarkRead').addEventListener('click', function() {
        markAsRead(Array.from(selectedNotifications));
    });

    document.getElementById('bulkDelete').addEventListener('click', function() {
        if (confirm('Are you sure you want to delete the selected notifications?')) {
            deleteNotifications(Array.from(selectedNotifications));
        }
    });

    // Notification selection
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('notification-checkbox')) {
            const notificationId = e.target.value;
            if (e.target.checked) {
                selectedNotifications.add(notificationId);
            } else {
                selectedNotifications.delete(notificationId);
            }
            updateBulkActions();
        }
    });

    // Select all checkbox
    document.addEventListener('change', function(e) {
        if (e.target.id === 'selectAllNotifications') {
            const checkboxes = document.querySelectorAll('.notification-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
                const notificationId = checkbox.value;
                if (e.target.checked) {
                    selectedNotifications.add(notificationId);
                } else {
                    selectedNotifications.delete(notificationId);
                }
            });
            updateBulkActions();
        }
    });

    // Test notifications
    document.querySelectorAll('[data-test-type]').forEach(button => {
        button.addEventListener('click', function() {
            const type = this.dataset.testType;
            sendTestNotification(type);
        });
    });

    // Functions
    function loadNotifications() {
        const formData = new FormData(document.getElementById('filterForm'));
        const params = new URLSearchParams(formData);
        
        fetch(`{{ route('notifications.index') }}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('notificationsContainer').innerHTML = data.notifications_html;
            updateStats(data.stats);
            selectedNotifications.clear();
            updateBulkActions();
        })
        .catch(error => console.error('Error loading notifications:', error));
    }

    function markAsRead(notificationIds) {
        fetch('{{ route("notifications.mark-read") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ notification_ids: notificationIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                loadNotifications();
                updateUnreadCount();
            }
        })
        .catch(error => console.error('Error marking as read:', error));
    }

    function deleteNotifications(notificationIds) {
        fetch('{{ route("notifications.delete") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ notification_ids: notificationIds })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                loadNotifications();
                updateUnreadCount();
            }
        })
        .catch(error => console.error('Error deleting notifications:', error));
    }

    function sendTestNotification(type) {
        fetch('{{ route("notifications.test") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ type: type })
        })
        .then(response => response.json())
        .then(data => {
            showAlert(data.message, data.success ? 'success' : 'danger');
            if (data.success) {
                setTimeout(() => {
                    loadNotifications();
                    updateUnreadCount();
                }, 2000);
            }
        })
        .catch(error => console.error('Error sending test notification:', error));
    }

    function updateBulkActions() {
        const count = selectedNotifications.size;
        const bulkCard = document.getElementById('bulkActionsCard');
        const countSpan = document.getElementById('selectedCount');
        
        if (count > 0) {
            bulkCard.style.display = 'block';
            countSpan.textContent = `${count} notification${count === 1 ? '' : 's'} selected`;
        } else {
            bulkCard.style.display = 'none';
        }
    }

    function updateStats(stats) {
        // Update stat cards if needed
        // This would update the statistics displayed at the top
    }

    function updateUnreadCount() {
        fetch('{{ route("notifications.unread-count") }}')
            .then(response => response.json())
            .then(data => {
                // Update unread count in navigation if exists
                const unreadBadge = document.querySelector('.notification-badge');
                if (unreadBadge) {
                    unreadBadge.textContent = data.count;
                    unreadBadge.style.display = data.count > 0 ? 'inline' : 'none';
                }
            })
            .catch(error => console.error('Error updating unread count:', error));
    }

    function startPolling() {
        if (polling) return;
        polling = true;
        
        setInterval(function() {
            updateUnreadCount();
        }, 30000); // Poll every 30 seconds
    }

    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.insertBefore(alertDiv, document.body.firstChild);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
});
</script>
@endpush 