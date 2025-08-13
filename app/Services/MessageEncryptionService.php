<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MessageEncryptionService
{
    /**
     * Encrypt message content.
     */
    public function encryptMessage(string $content): array
    {
        try {
            $encryptedContent = Crypt::encryptString($content);
            $contentHash = hash('sha256', $content);
            
            return [
                'encrypted_content' => $encryptedContent,
                'content_hash' => $contentHash,
                'encryption_method' => 'laravel_crypt',
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to encrypt message: ' . $e->getMessage());
        }
    }

    /**
     * Decrypt message content.
     */
    public function decryptMessage(string $encryptedContent): string
    {
        try {
            return Crypt::decryptString($encryptedContent);
        } catch (\Exception $e) {
            throw new \Exception('Failed to decrypt message: ' . $e->getMessage());
        }
    }

    /**
     * Verify message integrity.
     */
    public function verifyMessageIntegrity(string $content, string $contentHash): bool
    {
        return hash('sha256', $content) === $contentHash;
    }

    /**
     * Generate secure file encryption key.
     */
    public function generateFileEncryptionKey(): string
    {
        return base64_encode(random_bytes(32));
    }

    /**
     * Encrypt file content.
     */
    public function encryptFile(string $filePath, string $encryptionKey = null): array
    {
        if (!file_exists($filePath)) {
            throw new \Exception('File not found');
        }

        $content = file_get_contents($filePath);
        $key = $encryptionKey ?: $this->generateFileEncryptionKey();
        
        try {
            // Use AES-256-CBC encryption for files
            $iv = random_bytes(16);
            $encryptedContent = openssl_encrypt($content, 'AES-256-CBC', base64_decode($key), 0, $iv);
            
            if ($encryptedContent === false) {
                throw new \Exception('File encryption failed');
            }

            $encryptedData = base64_encode($iv . $encryptedContent);
            $contentHash = hash('sha256', $content);
            
            return [
                'encrypted_content' => $encryptedData,
                'encryption_key' => $key,
                'content_hash' => $contentHash,
                'encryption_method' => 'aes-256-cbc',
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to encrypt file: ' . $e->getMessage());
        }
    }

    /**
     * Decrypt file content.
     */
    public function decryptFile(string $encryptedData, string $encryptionKey): string
    {
        try {
            $data = base64_decode($encryptedData);
            $iv = substr($data, 0, 16);
            $encrypted = substr($data, 16);
            
            $decryptedContent = openssl_decrypt($encrypted, 'AES-256-CBC', base64_decode($encryptionKey), 0, $iv);
            
            if ($decryptedContent === false) {
                throw new \Exception('File decryption failed');
            }

            return $decryptedContent;
        } catch (\Exception $e) {
            throw new \Exception('Failed to decrypt file: ' . $e->getMessage());
        }
    }

    /**
     * Sanitize message content to prevent XSS and other attacks.
     */
    public function sanitizeContent(string $content): string
    {
        // Remove potentially dangerous HTML tags
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><blockquote><a>';
        $sanitized = strip_tags($content, $allowedTags);
        
        // Clean up attributes on allowed tags
        $sanitized = preg_replace_callback(
            '/<a\s+[^>]*href\s*=\s*["\']([^"\']*)["\'][^>]*>(.*?)<\/a>/i',
            function ($matches) {
                $url = filter_var($matches[1], FILTER_SANITIZE_URL);
                $text = htmlspecialchars($matches[2], ENT_QUOTES, 'UTF-8');
                return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $text . '</a>';
            },
            $sanitized
        );

        return $sanitized;
    }

    /**
     * Check if content contains potentially sensitive information.
     */
    public function containsSensitiveInfo(string $content): array
    {
        $patterns = [
            'email' => '/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/',
            'phone' => '/\b(?:\+?1[-.\s]?)?\(?[0-9]{3}\)?[-.\s]?[0-9]{3}[-.\s]?[0-9]{4}\b/',
            'ssn' => '/\b\d{3}-?\d{2}-?\d{4}\b/',
            'credit_card' => '/\b(?:\d{4}[-\s]?){3}\d{4}\b/',
            'password' => '/\b(?:password|pass|pwd)[\s:=]+\S+/i',
        ];

        $findings = [];
        foreach ($patterns as $type => $pattern) {
            if (preg_match($pattern, $content)) {
                $findings[] = $type;
            }
        }

        return $findings;
    }

    /**
     * Generate message fingerprint for duplicate detection.
     */
    public function generateMessageFingerprint(string $content, int $senderId, array $recipients): string
    {
        sort($recipients);
        $data = $content . $senderId . implode(',', $recipients);
        
        return hash('sha256', $data);
    }

    /**
     * Validate message before encryption.
     */
    public function validateMessage(array $messageData): array
    {
        $errors = [];

        // Check content length
        if (empty($messageData['content'])) {
            $errors[] = 'Message content cannot be empty';
        } elseif (strlen($messageData['content']) > 10000) {
            $errors[] = 'Message content is too long (max 10,000 characters)';
        }

        // Check for sensitive information
        if (!empty($messageData['content'])) {
            $sensitiveInfo = $this->containsSensitiveInfo($messageData['content']);
            if (!empty($sensitiveInfo)) {
                $errors[] = 'Message contains potentially sensitive information: ' . implode(', ', $sensitiveInfo);
            }
        }

        // Validate recipients
        if (empty($messageData['recipients'])) {
            $errors[] = 'Message must have at least one recipient';
        } elseif (count($messageData['recipients']) > 100) {
            $errors[] = 'Message cannot have more than 100 recipients';
        }

        return $errors;
    }
}
