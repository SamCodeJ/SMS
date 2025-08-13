<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    /**
     * Serve files from storage with authentication check
     */
    public function serve(Request $request, $path)
    {
        // Ensure the user is authenticated
        if (!Auth::check()) {
            abort(403, 'Unauthorized access');
        }

        $filePath = storage_path('app/public/' . $path);
        
        // Check if file exists
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }
        
        // Get file info
        $mimeType = mime_content_type($filePath);
        $fileName = basename($filePath);
        $fileSize = filesize($filePath);
        
        // Set proper headers
        $headers = [
            'Content-Type' => $mimeType,
            'Content-Length' => $fileSize,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Cache-Control' => 'public, max-age=3600',
        ];
        
        // Return the file
        return response()->file($filePath, $headers);
    }
} 