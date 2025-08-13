<?php

namespace App\Http\Controllers;

use App\Models\MessageAttachment;
use App\Models\Conversation;
use App\Services\MessageEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\JsonResponse;

class MessageAttachmentController extends Controller
{
    protected $encryptionService;

    public function __construct(MessageEncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    /**
     * Download an attachment.
     */
    public function download(MessageAttachment $attachment)
    {
        $user = Auth::user();
        $message = $attachment->message;
        $conversation = $message->conversation;

        // Check if user has permission to download this attachment
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to download this attachment.');
        }

        // Check if file exists
        if (!$attachment->fileExists()) {
            abort(404, 'File not found.');
        }

        try {
            // Get file content (decrypt if encrypted)
            $content = $attachment->getFileContent();
            
            // Increment download count
            $attachment->incrementDownloadCount();
            
            // Return file download response
            return Response::make($content, 200, [
                'Content-Type' => $attachment->mime_type,
                'Content-Disposition' => 'attachment; filename="' . $attachment->original_filename . '"',
                'Content-Length' => $attachment->file_size,
            ]);
        } catch (\Exception $e) {
            abort(500, 'Failed to download file: ' . $e->getMessage());
        }
    }

    /**
     * Preview an attachment (for images and PDFs).
     */
    public function preview(MessageAttachment $attachment)
    {
        $user = Auth::user();
        $message = $attachment->message;
        $conversation = $message->conversation;

        // Check if user has permission to preview this attachment
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to preview this attachment.');
        }

        // Check if file can be previewed
        if (!$attachment->canPreview()) {
            abort(400, 'This file type cannot be previewed.');
        }

        // Check if file exists
        if (!$attachment->fileExists()) {
            abort(404, 'File not found.');
        }

        try {
            // Get file content (decrypt if encrypted)
            $content = $attachment->getFileContent();
            
            // Return file for preview
            return Response::make($content, 200, [
                'Content-Type' => $attachment->mime_type,
                'Content-Disposition' => 'inline; filename="' . $attachment->original_filename . '"',
                'Content-Length' => $attachment->file_size,
            ]);
        } catch (\Exception $e) {
            abort(500, 'Failed to preview file: ' . $e->getMessage());
        }
    }

    /**
     * Upload attachments for a message.
     */
    public function upload(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'files.*' => 'required|file|max:10240', // 10MB max per file
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);
        
        // Check if user is a participant
        if (!$conversation->hasParticipant($user->id)) {
            return response()->json(['error' => 'You do not have permission to upload files to this conversation.'], 403);
        }

        $uploadedFiles = [];
        $errors = [];

        foreach ($request->file('files') as $file) {
            try {
                // Check file type
                $mimeType = $file->getMimeType();
                if (!$this->isAllowedFileType($mimeType)) {
                    $errors[] = "File type not allowed: {$file->getClientOriginalName()}";
                    continue;
                }

                // Generate file hash for duplicate detection
                $fileContent = file_get_contents($file->getRealPath());
                $fileHash = hash('sha256', $fileContent);

                // Check if file already exists (duplicate detection)
                $existingAttachment = MessageAttachment::withHash($fileHash)->first();
                if ($existingAttachment) {
                    $uploadedFiles[] = [
                        'id' => $existingAttachment->id,
                        'original_filename' => $existingAttachment->original_filename,
                        'file_size' => $existingAttachment->file_size,
                        'mime_type' => $existingAttachment->mime_type,
                        'is_duplicate' => true,
                    ];
                    continue;
                }

                // Encrypt file if conversation is encrypted
                $isEncrypted = $conversation->is_encrypted;
                $encryptionKey = null;
                $storedContent = $fileContent;

                if ($isEncrypted) {
                    $encryptionResult = $this->encryptionService->encryptFile($file->getRealPath());
                    $storedContent = base64_decode($encryptionResult['encrypted_content']);
                    $encryptionKey = $encryptionResult['encryption_key'];
                }

                // Store file
                $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = 'message-attachments/' . date('Y/m') . '/' . $fileName;
                
                Storage::put($filePath, $storedContent);

                // Create attachment record (will be associated with message when message is created)
                $attachment = MessageAttachment::create([
                    'message_id' => null, // Will be set when message is created
                    'original_filename' => $file->getClientOriginalName(),
                    'stored_filename' => $fileName,
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'mime_type' => $mimeType,
                    'file_hash' => $fileHash,
                    'is_encrypted' => $isEncrypted,
                    'encryption_key' => $encryptionKey,
                    'content_hash' => hash('sha256', $fileContent),
                ]);

                $uploadedFiles[] = [
                    'id' => $attachment->id,
                    'original_filename' => $attachment->original_filename,
                    'file_size' => $attachment->file_size,
                    'mime_type' => $attachment->mime_type,
                    'human_file_size' => $attachment->human_file_size,
                    'file_icon' => $attachment->file_icon,
                    'is_duplicate' => false,
                ];

            } catch (\Exception $e) {
                $errors[] = "Failed to upload {$file->getClientOriginalName()}: " . $e->getMessage();
            }
        }

        return response()->json([
            'uploaded_files' => $uploadedFiles,
            'errors' => $errors,
        ]);
    }

    /**
     * Delete an attachment.
     */
    public function destroy(MessageAttachment $attachment)
    {
        $user = Auth::user();
        $message = $attachment->message;
        $conversation = $message->conversation;

        // Check if user has permission to delete this attachment
        if (!$conversation->hasParticipant($user->id)) {
            abort(403, 'You do not have permission to delete this attachment.');
        }

        // Only message sender can delete attachments
        if ($message->sender_id !== $user->id) {
            abort(403, 'Only the message sender can delete attachments.');
        }

        // Check if message can still be edited (time limit)
        if (!$message->canBeEdited()) {
            abort(403, 'Message can no longer be edited.');
        }

        try {
            $attachment->delete();
            return response()->json(['message' => 'Attachment deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete attachment: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get attachment info.
     */
    public function info(MessageAttachment $attachment): JsonResponse
    {
        $user = Auth::user();
        $message = $attachment->message;
        $conversation = $message->conversation;

        // Check if user has permission to view this attachment
        if (!$conversation->hasParticipant($user->id)) {
            return response()->json(['error' => 'You do not have permission to view this attachment.'], 403);
        }

        return response()->json([
            'id' => $attachment->id,
            'original_filename' => $attachment->original_filename,
            'file_size' => $attachment->file_size,
            'human_file_size' => $attachment->human_file_size,
            'mime_type' => $attachment->mime_type,
            'file_extension' => $attachment->file_extension,
            'file_icon' => $attachment->file_icon,
            'download_count' => $attachment->download_count,
            'created_at' => $attachment->created_at->toISOString(),
            'can_preview' => $attachment->canPreview(),
            'download_url' => $attachment->download_url,
            'preview_url' => $attachment->preview_url,
        ]);
    }

    /**
     * Check if file type is allowed.
     */
    protected function isAllowedFileType(string $mimeType): bool
    {
        $allowedTypes = [
            // Images
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            
            // Documents
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            'text/csv',
            
            // Archives
            'application/zip',
            'application/x-zip-compressed',
            'application/x-rar-compressed',
            'application/x-7z-compressed',
            
            // Audio
            'audio/mpeg',
            'audio/wav',
            'audio/ogg',
            
            // Video
            'video/mp4',
            'video/webm',
            'video/ogg',
        ];

        return in_array($mimeType, $allowedTypes);
    }
} 