<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ {{ $subject }} - {{ config('app.name', 'School Management System') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #e9ecef;
        }
        .message-body {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .sender-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .action-button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #6c757d;
        }
        .priority-high {
            border-left-color: #ffc107;
        }
        .priority-urgent {
            border-left-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏫 School Announcement</h1>
        <p>{{ config('app.name', 'School Management System') }}</p>
    </div>

    <div class="content">
        <h2>{{ $communication->title }}</h2>
        
        <div class="sender-info">
            <strong>📧 From:</strong> {{ $sender->name }}<br>
            <strong>📅 Sent:</strong> {{ $communication->created_at->format('F j, Y \a\t g:i A') }}
            @if($communication->priority && $communication->priority !== 'normal')
                <br><strong>⚠️ Priority:</strong> 
                <span style="color: {{ $communication->priority === 'urgent' ? '#dc3545' : ($communication->priority === 'high' ? '#ffc107' : '#28a745') }};">
                    {{ ucfirst($communication->priority) }}
                </span>
            @endif
        </div>

        <div class="message-body {{ $communication->priority === 'high' ? 'priority-high' : ($communication->priority === 'urgent' ? 'priority-urgent' : '') }}">
            {!! nl2br(e($communication->content)) !!}
        </div>

        @if($communication->attachments && count($communication->attachments) > 0)
            <div style="margin: 20px 0;">
                <strong>📎 Attachments:</strong>
                <ul>
                    @foreach($communication->attachments as $attachment)
                        <li>{{ $attachment }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="text-align: center; margin: 30px 0;">
            @php
                // Determine the correct communications route based on recipient's role
                $communicationsUrl = '#';
                if($recipient->hasRole('super_admin') || $recipient->hasRole('admin')) {
                    $communicationsUrl = route('admin.communications.index');
                } elseif($recipient->hasAnyRole(['teacher', 'class_teacher', 'subject_teacher'])) {
                    $communicationsUrl = route('teacher.communications.index');
                } elseif($recipient->hasRole('parent')) {
                    $communicationsUrl = route('parent.communications.index');
                } elseif($recipient->hasRole('student')) {
                    $communicationsUrl = route('student.communications.index');
                } else {
                    // Fallback to main dashboard
                    $communicationsUrl = route('dashboard');
                }
            @endphp
            <a href="{{ $communicationsUrl }}" class="action-button">
                View in School Portal
            </a>
        </div>

        @if($communication->requires_acknowledgment)
            <div style="background: #fff3cd; padding: 15px; border-radius: 8px; border: 1px solid #ffeaa7;">
                <strong>✋ Acknowledgment Required</strong><br>
                Please log into the school portal to confirm you have read this announcement.
            </div>
        @endif
    </div>

    <div class="footer">
        <p>This is an automated message from {{ config('app.name', 'School Management System') }}.</p>
        <p>Please do not reply to this email. If you have questions, contact the school directly.</p>
        <p>
            <small>
                Notification preferences can be updated in your 
                <a href="{{ route('notification-settings.show') }}" style="color: #667eea;">account settings</a>.
            </small>
        </p>
    </div>
</body>
</html> 