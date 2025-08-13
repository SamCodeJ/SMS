<?php

namespace App\Notifications;

use App\Models\Message;
use App\Models\Communication;
use App\Models\Conversation;

class MessageNotification extends BaseNotification
{
    private $message;
    private $communication;
    private $conversation;
    private $type; // 'new_message', 'announcement', 'urgent_message'

    public function __construct($data, string $type = 'new_message')
    {
        $this->type = $type;
        
        if ($data instanceof Message) {
            $this->message = $data;
            $this->conversation = $data->conversation;
        } elseif ($data instanceof Communication) {
            $this->communication = $data;
        }
        
        // Set priority based on type and data
        $this->priority = match($type) {
            'urgent_message' => 'urgent',
            'announcement' => $this->communication?->priority ?? 'medium',
            'new_message' => $this->message?->priority ?? 'medium',
            default => 'medium'
        };
    }

    protected function getTitle()
    {
        return match($this->type) {
            'new_message' => 'New Message',
            'announcement' => 'New Announcement',
            'urgent_message' => 'Urgent Message',
            default => 'New Message'
        };
    }

    protected function getMessage()
    {
        if ($this->message) {
            $senderName = $this->message->sender->name;
            $preview = $this->message->excerpt ?? substr($this->message->message, 0, 100) . '...';
            
            return match($this->type) {
                'urgent_message' => "Urgent message from {$senderName}: {$preview}",
                'new_message' => "New message from {$senderName}: {$preview}",
                default => "Message from {$senderName}: {$preview}"
            };
        }
        
        if ($this->communication) {
            $title = $this->communication->title;
            $preview = substr($this->communication->message, 0, 100) . '...';
            
            return "New announcement: {$title}. {$preview}";
        }
        
        return "You have a new message.";
    }

    protected function getSubject()
    {
        if ($this->message) {
            $senderName = $this->message->sender->name;
            $conversationTitle = $this->conversation->title ?? 'Direct Message';
            
            return match($this->type) {
                'urgent_message' => "Urgent: Message from {$senderName}",
                'new_message' => "New message from {$senderName} - {$conversationTitle}",
                default => "Message from {$senderName}"
            };
        }
        
        if ($this->communication) {
            return "Announcement: {$this->communication->title}";
        }
        
        return "New Message";
    }

    protected function getSmsMessage()
    {
        if ($this->message) {
            $senderName = $this->message->sender->name;
            $preview = substr($this->message->message, 0, 80) . '...';
            
            return match($this->type) {
                'urgent_message' => "URGENT from {$senderName}: {$preview}",
                'new_message' => "From {$senderName}: {$preview}",
                default => "Message from {$senderName}: {$preview}"
            };
        }
        
        if ($this->communication) {
            $title = $this->communication->title;
            $preview = substr($this->communication->message, 0, 80) . '...';
            
            return "Announcement: {$title}. {$preview}";
        }
        
        return "You have a new message.";
    }

    protected function getNotificationType()
    {
        return match($this->type) {
            'announcement' => 'announcement',
            'urgent_message' => 'message',
            'new_message' => 'message',
            default => 'message'
        };
    }

    protected function getActionUrl()
    {
        if ($this->message) {
            return route('conversations.show', $this->conversation->id);
        }
        
        if ($this->communication) {
            return route('communications.show', $this->communication->id);
        }
        
        return route('conversations.index');
    }

    protected function getActionText()
    {
        return match($this->type) {
            'announcement' => 'Read Announcement',
            'urgent_message' => 'Read Message',
            'new_message' => 'Reply',
            default => 'View Message'
        };
    }

    protected function getIcon()
    {
        return match($this->type) {
            'announcement' => 'bullhorn',
            'urgent_message' => 'exclamation-triangle',
            'new_message' => 'envelope',
            default => 'comment'
        };
    }
} 