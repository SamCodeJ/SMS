<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Optimization Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for automatic image optimization including compression,
    | resizing, format conversion, and CDN integration.
    |
    */

    'optimization' => [
        'enabled' => env('IMAGE_OPTIMIZATION_ENABLED', true),
        'quality_jpeg' => env('IMAGE_JPEG_QUALITY', 85),
        'quality_png' => env('IMAGE_PNG_QUALITY', 90),
        'quality_webp' => env('IMAGE_WEBP_QUALITY', 80),
        'max_width' => env('IMAGE_MAX_WIDTH', 1920),
        'max_height' => env('IMAGE_MAX_HEIGHT', 1080),
        'max_file_size' => env('IMAGE_MAX_FILE_SIZE', 5120), // KB
    ],

    /*
    |--------------------------------------------------------------------------
    | WebP Conversion
    |--------------------------------------------------------------------------
    |
    | Automatic WebP conversion settings for better compression and
    | performance while maintaining fallback support.
    |
    */

    'webp' => [
        'enabled' => env('IMAGE_WEBP_ENABLED', true),
        'quality' => env('IMAGE_WEBP_QUALITY', 80),
        'create_fallback' => env('IMAGE_WEBP_FALLBACK', true),
        'serve_webp_when_supported' => env('IMAGE_SERVE_WEBP', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | CDN Integration
    |--------------------------------------------------------------------------
    |
    | Content Delivery Network settings for serving optimized images
    | from global edge locations.
    |
    */

    'cdn' => [
        'enabled' => env('CDN_ENABLED', false),
        'provider' => env('CDN_PROVIDER', 'cloudflare'), // cloudflare, cloudfront, custom
        'base_url' => env('CDN_BASE_URL'),
        'api_key' => env('CDN_API_KEY'),
        'zone_id' => env('CDN_ZONE_ID'),
        
        // Auto-upload settings
        'auto_upload' => env('CDN_AUTO_UPLOAD', true),
        'upload_original' => env('CDN_UPLOAD_ORIGINAL', true),
        'upload_optimized' => env('CDN_UPLOAD_OPTIMIZED', true),
        'upload_webp' => env('CDN_UPLOAD_WEBP', true),
        
        // Cache settings
        'cache_control' => env('CDN_CACHE_CONTROL', 'public, max-age=31536000'), // 1 year
        'purge_on_update' => env('CDN_PURGE_ON_UPDATE', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Processing
    |--------------------------------------------------------------------------
    |
    | Settings for image processing including supported formats,
    | transformations, and processing limits.
    |
    */

    'processing' => [
        'driver' => env('IMAGE_DRIVER', 'gd'), // gd, imagick
        'memory_limit' => env('IMAGE_MEMORY_LIMIT', '256M'),
        'timeout' => env('IMAGE_PROCESSING_TIMEOUT', 30),
        
        'supported_formats' => [
            'jpeg' => ['image/jpeg', 'image/jpg'],
            'png' => ['image/png'],
            'gif' => ['image/gif'],
            'webp' => ['image/webp'],
            'svg' => ['image/svg+xml'],
        ],
        
        'transformations' => [
            'auto_orient' => env('IMAGE_AUTO_ORIENT', true),
            'strip_metadata' => env('IMAGE_STRIP_METADATA', true),
            'progressive_jpeg' => env('IMAGE_PROGRESSIVE_JPEG', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Responsive Images
    |--------------------------------------------------------------------------
    |
    | Generate multiple sizes for responsive image delivery.
    |
    */

    'responsive' => [
        'enabled' => env('IMAGE_RESPONSIVE_ENABLED', true),
        'sizes' => [
            'thumbnail' => ['width' => 150, 'height' => 150],
            'small' => ['width' => 300, 'height' => 300],
            'medium' => ['width' => 600, 'height' => 600],
            'large' => ['width' => 1200, 'height' => 1200],
        ],
        'generate_on_upload' => env('IMAGE_GENERATE_SIZES_ON_UPLOAD', true),
        'lazy_generation' => env('IMAGE_LAZY_GENERATION', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    |
    | Image storage settings including paths, naming conventions,
    | and cleanup policies.
    |
    */

    'storage' => [
        'disk' => env('IMAGE_STORAGE_DISK', 'public'),
        'path' => env('IMAGE_STORAGE_PATH', 'images'),
        'original_path' => env('IMAGE_ORIGINAL_PATH', 'images/original'),
        'optimized_path' => env('IMAGE_OPTIMIZED_PATH', 'images/optimized'),
        'webp_path' => env('IMAGE_WEBP_PATH', 'images/webp'),
        'responsive_path' => env('IMAGE_RESPONSIVE_PATH', 'images/responsive'),
        
        'naming' => [
            'strategy' => env('IMAGE_NAMING_STRATEGY', 'uuid'), // uuid, timestamp, original
            'preserve_extension' => env('IMAGE_PRESERVE_EXTENSION', true),
            'hash_original_name' => env('IMAGE_HASH_ORIGINAL_NAME', true),
        ],
        
        'cleanup' => [
            'delete_original_after_optimization' => env('IMAGE_DELETE_ORIGINAL', false),
            'cleanup_failed_uploads' => env('IMAGE_CLEANUP_FAILED', true),
            'cleanup_temp_files' => env('IMAGE_CLEANUP_TEMP', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Monitoring
    |--------------------------------------------------------------------------
    |
    | Monitor image optimization performance and collect metrics.
    |
    */

    'monitoring' => [
        'enabled' => env('IMAGE_MONITORING_ENABLED', true),
        'log_optimizations' => env('IMAGE_LOG_OPTIMIZATIONS', true),
        'track_savings' => env('IMAGE_TRACK_SAVINGS', true),
        'alert_on_failure' => env('IMAGE_ALERT_ON_FAILURE', true),
        'performance_threshold' => env('IMAGE_PERFORMANCE_THRESHOLD', 30), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    |
    | Image upload and processing security configurations.
    |
    */

    'security' => [
        'scan_uploads' => env('IMAGE_SCAN_UPLOADS', true),
        'allowed_mime_types' => [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
        ],
        'max_dimensions' => [
            'width' => env('IMAGE_MAX_UPLOAD_WIDTH', 4000),
            'height' => env('IMAGE_MAX_UPLOAD_HEIGHT', 4000),
        ],
        'strip_exif' => env('IMAGE_STRIP_EXIF', true),
        'validate_image_content' => env('IMAGE_VALIDATE_CONTENT', true),
    ],
]; 