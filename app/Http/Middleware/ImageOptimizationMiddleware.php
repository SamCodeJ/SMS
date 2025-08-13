<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageOptimizationMiddleware
{
    protected ImageManager $imageManager;
    
    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Handle an incoming request and optimize uploaded images.
     */
    public function handle(Request $request, Closure $next)
    {
        // Process the request first
        $response = $next($request);
        
        // Only process file uploads
        if ($request->hasFile('files') || $this->hasImageFiles($request)) {
            $this->optimizeUploadedImages($request);
        }
        
        return $response;
    }

    /**
     * Check if request contains image files.
     */
    protected function hasImageFiles(Request $request): bool
    {
        foreach ($request->allFiles() as $file) {
            if (is_array($file)) {
                foreach ($file as $singleFile) {
                    if ($this->isImage($singleFile)) {
                        return true;
                    }
                }
            } elseif ($this->isImage($file)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Optimize all uploaded images.
     */
    protected function optimizeUploadedImages(Request $request): void
    {
        foreach ($request->allFiles() as $key => $file) {
            if (is_array($file)) {
                foreach ($file as $index => $singleFile) {
                    if ($this->isImage($singleFile)) {
                        $this->processImage($singleFile, "{$key}.{$index}");
                    }
                }
            } elseif ($this->isImage($file)) {
                $this->processImage($file, $key);
            }
        }
    }

    /**
     * Process and optimize a single image.
     */
    protected function processImage($file, string $identifier): void
    {
        try {
            $originalPath = $file->getPathname();
            $originalSize = filesize($originalPath);
            $mimeType = $file->getMimeType();
            
            // Load the image
            $image = $this->imageManager->read($originalPath);
            
            // Apply optimizations based on configuration
            $this->applyImageOptimizations($image, $mimeType);
            
            // Save optimized version
            $optimizedPath = $originalPath . '.optimized';
            $image->save($optimizedPath, $this->getOptimizationQuality($mimeType));
            
            // Create WebP version if enabled
            if (config('image.webp_conversion', true)) {
                $webpPath = $originalPath . '.webp';
                $image->toWebp($this->getWebPQuality())->save($webpPath);
                
                Log::info('WebP version created', [
                    'original' => $originalPath,
                    'webp' => $webpPath,
                    'identifier' => $identifier
                ]);
            }
            
            // Replace original with optimized version if smaller
            $optimizedSize = filesize($optimizedPath);
            if ($optimizedSize < $originalSize) {
                rename($optimizedPath, $originalPath);
                
                Log::info('Image optimized', [
                    'identifier' => $identifier,
                    'original_size' => $originalSize,
                    'optimized_size' => $optimizedSize,
                    'savings' => round((($originalSize - $optimizedSize) / $originalSize) * 100, 2) . '%'
                ]);
            } else {
                unlink($optimizedPath);
            }
            
        } catch (\Exception $e) {
            Log::error('Image optimization failed', [
                'identifier' => $identifier,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Apply image optimizations based on type and size.
     */
    protected function applyImageOptimizations($image, string $mimeType): void
    {
        $maxWidth = config('image.max_width', 1920);
        $maxHeight = config('image.max_height', 1080);
        
        // Resize if image is too large
        if ($image->width() > $maxWidth || $image->height() > $maxHeight) {
            $image->scaleDown($maxWidth, $maxHeight);
        }
        
        // Apply format-specific optimizations
        switch ($mimeType) {
            case 'image/jpeg':
                // Remove EXIF data for privacy and size reduction
                $image->removeExif();
                break;
                
            case 'image/png':
                // PNG-specific optimizations can be added here
                break;
                
            case 'image/gif':
                // GIF-specific handling if needed
                break;
        }
    }

    /**
     * Get optimization quality based on image type.
     */
    protected function getOptimizationQuality(string $mimeType): int
    {
        return match($mimeType) {
            'image/jpeg' => config('image.jpeg_quality', 85),
            'image/png' => config('image.png_quality', 90),
            'image/webp' => config('image.webp_quality', 80),
            default => 85
        };
    }

    /**
     * Get WebP conversion quality.
     */
    protected function getWebPQuality(): int
    {
        return config('image.webp_quality', 80);
    }

    /**
     * Check if uploaded file is an image.
     */
    protected function isImage($file): bool
    {
        if (!$file || !$file->isValid()) {
            return false;
        }
        
        $mimeType = $file->getMimeType();
        $allowedTypes = [
            'image/jpeg',
            'image/jpg', 
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml'
        ];
        
        return in_array($mimeType, $allowedTypes);
    }
} 