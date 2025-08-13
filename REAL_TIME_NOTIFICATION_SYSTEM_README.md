# Real-Time Notification System for SMS (School Management System)

## Overview

This comprehensive real-time notification system provides automated notifications through multiple channels including email, SMS, and push notifications. The system is designed to keep students, parents, teachers, and administrators informed about important school activities, fee payments, academic results, and communication.

## Features

### ✨ Core Features

- **Multi-Channel Notifications**: Email, SMS, and Push notifications
- **Real-Time Updates**: Live notification feed with instant updates
- **Automated Notifications**: Fee payment reminders, grade notifications, academic event alerts
- **User Preferences**: Granular control over notification types and delivery methods
- **Notification History**: Complete audit trail of all notifications
- **Priority System**: Urgent, high, medium, and low priority levels
- **Quiet Hours**: Configurable do-not-disturb periods
- **Digest Notifications**: Daily/weekly summary emails
- **Read/Unread Tracking**: Complete notification status management

### 📱 Notification Types

1. **Fee Payment Notifications**
   - Payment due reminders
   - Overdue payment alerts
   - Payment received confirmations
   - Payment deadline approaching

2. **Academic Notifications**
   - New grades posted
   - Results published
   - Report cards ready
   - Grade updates

3. **Event & Calendar Notifications**
   - Academic event reminders
   - Examination schedules
   - Event cancellations
   - Schedule changes

4. **Communication Notifications**
   - New messages
   - Announcements
   - Urgent communications
   - Group messages

## System Architecture

### 📁 File Structure

```
app/
├── Console/Commands/
│   └── SendScheduledNotifications.php      # Scheduled notification processor
├── Http/Controllers/
│   ├── NotificationController.php          # Main notification management
│   └── NotificationSettingsController.php  # User preference management
├── Models/
│   ├── CalendarNotification.php           # Calendar-based notifications
│   ├── NotificationSetting.php            # User preferences
│   └── User.php                           # Enhanced with notification support
├── Notifications/
│   ├── BaseNotification.php              # Base notification class
│   ├── FeePaymentNotification.php        # Fee payment alerts
│   ├── GradeNotification.php             # Academic grade notifications
│   ├── MessageNotification.php           # Communication notifications
│   ├── AcademicEventNotification.php     # Event and exam notifications
│   └── Channels/
│       ├── SmsChannel.php                # SMS delivery channel
│       └── PushChannel.php               # Push notification channel
├── Services/
│   ├── EnhancedNotificationService.php   # Main notification service
│   └── NotificationService.php           # Legacy service (enhanced)
```

### 🗄️ Database Schema

```sql
-- Enhanced notifications table (Laravel's built-in)
CREATE TABLE notifications (
    id CHAR(36) PRIMARY KEY,
    type VARCHAR(255) NOT NULL,
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id BIGINT UNSIGNED NOT NULL,
    data TEXT NOT NULL,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    priority VARCHAR(20) DEFAULT 'medium',
    channels JSON NULL,
    delivery_status JSON NULL,
    scheduled_at TIMESTAMP NULL,
    group_id VARCHAR(255) NULL,
    metadata JSON NULL
);

-- Enhanced notification settings
CREATE TABLE notification_settings (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    -- Email preferences
    email_messages BOOLEAN DEFAULT TRUE,
    email_announcements BOOLEAN DEFAULT TRUE,
    email_urgent_only BOOLEAN DEFAULT FALSE,
    email_grades BOOLEAN DEFAULT TRUE,
    email_fees BOOLEAN DEFAULT TRUE,
    email_events BOOLEAN DEFAULT TRUE,
    email_digest BOOLEAN DEFAULT FALSE,
    -- SMS preferences
    sms_messages BOOLEAN DEFAULT FALSE,
    sms_announcements BOOLEAN DEFAULT FALSE,
    sms_urgent_only BOOLEAN DEFAULT TRUE,
    sms_grades BOOLEAN DEFAULT FALSE,
    sms_fees BOOLEAN DEFAULT TRUE,
    sms_events BOOLEAN DEFAULT FALSE,
    -- Push notification preferences
    push_notifications BOOLEAN DEFAULT TRUE,
    push_grades BOOLEAN DEFAULT TRUE,
    push_fees BOOLEAN DEFAULT TRUE,
    push_events BOOLEAN DEFAULT TRUE,
    push_messages BOOLEAN DEFAULT TRUE,
    -- Advanced settings
    quiet_hours JSON NULL,
    blocked_users JSON NULL,
    digest_frequency ENUM('daily', 'weekly', 'never') DEFAULT 'never',
    digest_time TIME DEFAULT '08:00',
    digest_day ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') DEFAULT 'monday',
    auto_delete_read BOOLEAN DEFAULT FALSE,
    auto_delete_after_days INTEGER DEFAULT 30,
    sound_enabled BOOLEAN DEFAULT TRUE,
    notification_sound VARCHAR(255) DEFAULT 'default',
    priority_overrides JSON NULL,
    category_settings JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Enhanced users table
ALTER TABLE users ADD COLUMN (
    phone VARCHAR(255) NULL,
    mobile_phone VARCHAR(255) NULL,
    fcm_token VARCHAR(255) NULL,
    push_token VARCHAR(255) NULL,
    timezone VARCHAR(255) DEFAULT 'UTC',
    last_notification_read_at TIMESTAMP NULL
);
```

## 🚀 Installation & Setup

### 1. Run Migrations

```bash
php artisan migrate
```

### 2. Environment Configuration

Add the following to your `.env` file:

```env
# SMS Configuration
SMS_API_URL=https://your-sms-provider.com/api/send
SMS_API_KEY=your-sms-api-key
SMS_FROM_NAME="School SMS System"
SMS_COUNTRY_CODE=1

# Firebase Push Notifications
FIREBASE_SERVER_KEY=your-firebase-server-key
FIREBASE_PROJECT_ID=your-project-id
FIREBASE_URL=https://fcm.googleapis.com/fcm/send

# Pusher (for real-time updates)
PUSHER_APP_ID=your-pusher-app-id
PUSHER_APP_KEY=your-pusher-key
PUSHER_APP_SECRET=your-pusher-secret
PUSHER_APP_CLUSTER=mt1

# Queue Configuration (recommended)
QUEUE_CONNECTION=database
```

### 3. Setup Queue Workers

For production environments, configure queue workers:

```bash
# Install supervisor or use Laravel Horizon
php artisan queue:work --queue=default
```

### 4. Setup Task Scheduler

Add to your server's crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 📋 Usage Examples

### Sending Notifications Programmatically

```php
use App\Services\EnhancedNotificationService;
use App\Notifications\FeePaymentNotification;

// Send fee payment notification
$notificationService = app(EnhancedNotificationService::class);
$notificationService->sendFeePaymentNotifications($feePayment, $student, 'due');

// Send grade notification
$notificationService->sendGradeNotifications($grade, 'new_grade');

// Send message notification
$notificationService->sendMessageNotifications($message, 'new_message');

// Send academic event notification
$notificationService->sendAcademicEventNotifications($event, 'event_reminder');
```

### Using Individual Notification Classes

```php
use App\Notifications\GradeNotification;

// Send to a specific user
$user->notify(new GradeNotification($grade, $student, $subject, 'new_grade'));

// Send to multiple users
Notification::send($users, new GradeNotification($grade, $student, $subject, 'results_published'));
```

### Managing User Preferences

```php
use App\Models\NotificationSetting;

// Get user's notification settings
$settings = NotificationSetting::getForUser($userId);

// Update preferences
$settings->update([
    'email_grades' => true,
    'sms_fees' => true,
    'push_notifications' => false,
    'quiet_hours' => [
        'start' => '22:00',
        'end' => '07:00'
    ]
]);

// Block a user
$settings->blockUser($userIdToBlock);
```

## 🔧 Configuration Options

### Notification Channels

The system supports three main channels:

1. **Database**: Always enabled for notification history
2. **Email**: Rich HTML notifications with action buttons
3. **SMS**: Concise text messages optimized for mobile
4. **Push**: Real-time browser and mobile notifications

### Priority Levels

- **Urgent**: Red indicators, bypasses quiet hours, immediate delivery
- **High**: Orange indicators, prioritized delivery
- **Medium**: Blue indicators, standard delivery
- **Low**: Green indicators, batched delivery

### User Preferences

Users can control:

- **Per-channel preferences**: Enable/disable email, SMS, push
- **Per-category preferences**: Control grades, fees, events, messages
- **Quiet hours**: No notifications during specified times
- **Digest notifications**: Daily/weekly summaries
- **Auto-deletion**: Automatic cleanup of old notifications
- **Sound preferences**: Enable/disable notification sounds
- **Blocked users**: Prevent notifications from specific users

## 🤖 Automated Notifications

### Scheduled Tasks

The system includes several automated processes:

1. **Calendar Notifications**: Every 15 minutes
   ```bash
   php artisan notifications:send-scheduled calendar
   ```

2. **Fee Payment Reminders**: Daily at 9 AM
   ```bash
   php artisan notifications:send-scheduled fees
   ```

3. **Daily Digests**: Daily at 8 AM
   ```bash
   php artisan notifications:send-scheduled digest
   ```

### Automated Triggers

Notifications are automatically sent for:

- **Fee payments due in 3 days**
- **Overdue fee payments**
- **New grades posted**
- **Academic events approaching**
- **Examination reminders**
- **Report cards ready**
- **New messages received**
- **Announcements published**

## 🎨 Frontend Integration

### Notification Dashboard

Access the notification dashboard at `/notifications`:

- View all notifications with filtering
- Mark as read/unread
- Bulk operations
- Export notification history
- Real-time updates

### Navigation Integration

Add to your navigation blade:

```blade
<li class="nav-item dropdown">
    <a class="nav-link" href="#" data-bs-toggle="dropdown">
        <i class="fas fa-bell"></i>
        <span class="notification-badge badge bg-danger" id="unreadCount">0</span>
    </a>
    <div class="dropdown-menu" id="notificationDropdown">
        <!-- Notifications loaded via AJAX -->
    </div>
</li>
```

### Real-Time Updates

Include in your layout:

```javascript
// Poll for new notifications every 30 seconds
setInterval(function() {
    fetch('/notifications/unread-count')
        .then(response => response.json())
        .then(data => {
            document.getElementById('unreadCount').textContent = data.count;
        });
}, 30000);
```

## 🔐 Security Features

- **User isolation**: Users only see their own notifications
- **Permission-based access**: Role-based notification management
- **CSRF protection**: All forms include CSRF tokens
- **Rate limiting**: Prevents notification spam
- **Input validation**: All user inputs are validated
- **SQL injection protection**: Using Laravel's query builder

## 📊 Analytics & Monitoring

### Notification Statistics

View analytics at `/notifications/analytics/data`:

- Daily notification volume
- Notification types breakdown
- Priority distribution
- Read/unread ratios
- Delivery success rates

### Monitoring Tools

- **Logs**: All notification activities logged
- **Queue monitoring**: Track failed jobs
- **Performance metrics**: Delivery times and success rates
- **User engagement**: Read rates and interaction stats

## 🧪 Testing

### Manual Testing

Use the test notification feature:

```php
// Send test notifications
POST /notifications/test
{
    "type": "message|grade|fee|event"
}
```

### Automated Testing

```bash
# Run notification-related tests
php artisan test --filter=Notification
```

## 🚨 Troubleshooting

### Common Issues

1. **Notifications not sending**
   - Check queue workers are running
   - Verify API credentials in `.env`
   - Check logs for errors

2. **SMS not working**
   - Verify SMS API configuration
   - Check phone number format
   - Ensure sufficient API credits

3. **Push notifications not received**
   - Verify Firebase configuration
   - Check FCM tokens are valid
   - Ensure browser permissions granted

4. **Email notifications in spam**
   - Configure SPF/DKIM records
   - Use authenticated SMTP
   - Monitor sender reputation

### Debug Commands

```bash
# Test queue processing
php artisan queue:work --verbose

# Check scheduled tasks
php artisan schedule:list

# Send test notifications
php artisan notifications:send-scheduled --type=all

# Clear notification cache
php artisan cache:clear
```

## 🔮 Future Enhancements

### Planned Features

1. **WebSocket Integration**: Real-time notifications without polling
2. **Mobile App Integration**: Native push notifications
3. **Advanced Analytics**: User behavior tracking
4. **A/B Testing**: Notification content optimization
5. **Multi-language Support**: Localized notifications
6. **Template System**: Customizable notification templates
7. **Integration APIs**: Third-party service webhooks
8. **Advanced Routing**: Smart notification delivery

### Performance Optimizations

1. **Notification Batching**: Group related notifications
2. **CDN Integration**: Faster asset delivery
3. **Database Sharding**: Scale notification storage
4. **Caching Layer**: Redis-based notification cache
5. **Message Queuing**: Advanced queue management

## 📞 Support

For technical support and feature requests:

1. Check the troubleshooting section
2. Review the Laravel notification documentation
3. Check application logs
4. Contact the development team

## 📄 License

This notification system is part of the SMS (School Management System) and follows the same license terms as the main application.

---

**Version**: 1.0.0  
**Last Updated**: December 2024  
**Compatibility**: Laravel 11.x, PHP 8.2+ 