<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MessageAttachment extends Model
{
    protected $fillable = [
        'message_id',
        'original_filename',
        'stored_filename',
        'file_path',
        'file_size',
        'mime_type',
        'file_hash',
        'is_encrypted',
        'encryption_key',
        'download_count',
        'content_hash',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];

    /**
     * Get the message this attachment belongs to.
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /**
     * Get human-readable file size.
     */
    public function getHumanFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes >= 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get file extension.
     */
    public function getFileExtensionAttribute(): string
    {
        return pathinfo($this->original_filename, PATHINFO_EXTENSION);
    }

    /**
     * Check if file is an image.
     */
    public function isImage(): bool
    {
        return Str::startsWith($this->mime_type, 'image/');
    }

    /**
     * Check if file is a document.
     */
    public function isDocument(): bool
    {
        $documentTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'text/csv',
        ];

        return in_array($this->mime_type, $documentTypes);
    }

    /**
     * Check if file can be previewed.
     */
    public function canPreview(): bool
    {
        return $this->isImage() || $this->mime_type === 'application/pdf';
    }

    /**
     * Get file icon class.
     */
    public function getFileIconAttribute(): string
    {
        if ($this->isImage()) {
            return 'fas fa-image';
        }

        return match($this->mime_type) {
            'application/pdf' => 'fas fa-file-pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'fas fa-file-word',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'fas fa-file-excel',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'fas fa-file-powerpoint',
            'text/plain' => 'fas fa-file-alt',
            'text/csv' => 'fas fa-file-csv',
            'application/zip',
            'application/x-zip-compressed' => 'fas fa-file-archive',
            default => 'fas fa-file',
        };
    }

    /**
     * Get download URL.
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('messages.attachments.download', $this->id);
    }

    /**
     * Get preview URL if available.
     */
    public function getPreviewUrlAttribute(): ?string
    {
        if (!$this->canPreview()) {
            return null;
        }

        return route('messages.attachments.preview', $this->id);
    }

    /**
     * Increment download count.
     */
    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
    }

    /**
     * Get file content (decrypt if encrypted).
     */
    public function getFileContent(): string
    {
        if (!Storage::exists($this->file_path)) {
            throw new \Exception('File not found');
        }

        $content = Storage::get($this->file_path);

        if ($this->is_encrypted && $this->encryption_key) {
            try {
                // Decrypt using AES-256-CBC
                $data = base64_decode($content);
                $iv = substr($data, 0, 16);
                $encrypted = substr($data, 16);
                
                $decrypted = openssl_decrypt($encrypted, 'AES-256-CBC', base64_decode($this->encryption_key), 0, $iv);
                
                if ($decrypted === false) {
                    throw new \Exception('Failed to decrypt file');
                }

                return $decrypted;
            } catch (\Exception $e) {
                throw new \Exception('Failed to decrypt file: ' . $e->getMessage());
            }
        }

        return $content;
    }

    /**
     * Check if file exists.
     */
    public function fileExists(): bool
    {
        return Storage::exists($this->file_path);
    }

    /**
     * Delete the file from storage.
     */
    public function deleteFile(): bool
    {
        if ($this->fileExists()) {
            return Storage::delete($this->file_path);
        }

        return true;
    }

    /**
     * Scope for files with specific hash (for duplicate detection).
     */
    public function scopeWithHash($query, string $hash)
    {
        return $query->where('file_hash', $hash);
    }

    /**
     * Scope for encrypted files.
     */
    public function scopeEncrypted($query)
    {
        return $query->where('is_encrypted', true);
    }

    /**
     * Scope for images.
     */
    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    /**
     * Scope for documents.
     */
    public function scopeDocuments($query)
    {
        return $query->whereIn('mime_type', [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/plain',
            'text/csv',
        ]);
    }

    /**
     * Boot the model.
     */
    protected static function booted(): void
    {
        static::creating(function ($attachment) {
            // Generate stored filename if not provided
            if (!$attachment->stored_filename) {
                $extension = pathinfo($attachment->original_filename, PATHINFO_EXTENSION);
                $attachment->stored_filename = Str::uuid() . '.' . $extension;
            }
        });

        static::deleting(function ($attachment) {
                         // Delete file from storage when attachment is deleted
             $attachment->deleteFile();
         });
     }
} 