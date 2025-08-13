<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    protected $apiUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('services.sms.api_url');
        $this->apiKey = config('services.sms.api_key');
    }

    /**
     * Send the given notification.
     */
    public function send($notifiable, Notification $notification)
    {
        if (!$this->apiKey || !$this->apiUrl) {
            Log::warning('SMS API credentials not configured');
            return;
        }

        $phoneNumber = $notifiable->phone ?? $notifiable->mobile_phone;
        
        if (!$phoneNumber) {
            Log::warning("No phone number found for user {$notifiable->id}");
            return;
        }

        $message = $notification->toSms($notifiable);
        
        try {
            $response = Http::timeout(30)->post($this->apiUrl, [
                'api_key' => $this->apiKey,
                'to' => $this->formatPhoneNumber($phoneNumber),
                'message' => $message,
                'from' => config('services.sms.from_name', 'SMS System'),
            ]);

            if ($response->successful()) {
                Log::info("SMS sent successfully to {$phoneNumber} for notification {$notification->id}");
                
                // Update notification delivery status
                $this->updateDeliveryStatus($notifiable, $notification, 'sms', 'sent');
            } else {
                Log::error("Failed to send SMS: " . $response->body());
                $this->updateDeliveryStatus($notifiable, $notification, 'sms', 'failed', $response->body());
            }
        } catch (\Exception $e) {
            Log::error("SMS sending exception: " . $e->getMessage());
            $this->updateDeliveryStatus($notifiable, $notification, 'sms', 'failed', $e->getMessage());
        }
    }

    /**
     * Format phone number for SMS sending.
     */
    protected function formatPhoneNumber($phoneNumber)
    {
        // Remove any non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if not present (assuming default country)
        if (!str_starts_with($phoneNumber, config('services.sms.country_code', '1'))) {
            $phoneNumber = config('services.sms.country_code', '1') . $phoneNumber;
        }
        
        return $phoneNumber;
    }

    /**
     * Update delivery status in the notification record.
     */
    protected function updateDeliveryStatus($notifiable, $notification, $channel, $status, $error = null)
    {
        if (method_exists($notification, 'updateDeliveryStatus')) {
            $notification->updateDeliveryStatus($channel, $status, $error);
        } else {
            // Fallback: update the notification record directly
            $notifiable->notifications()
                ->where('id', $notification->id)
                ->update([
                    'delivery_status' => array_merge(
                        $notifiable->notifications()->where('id', $notification->id)->value('delivery_status') ?? [],
                        [$channel => ['status' => $status, 'error' => $error, 'sent_at' => now()]]
                    )
                ]);
        }
    }
} 