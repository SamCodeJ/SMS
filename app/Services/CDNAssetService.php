<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Exception;

class CDNAssetService
{
    protected string $provider;
    protected array $config;
    
    public function __construct()
    {
        $this->provider = config('image.cdn.provider', 'cloudflare');
        $this->config = config('image.cdn', []);
    }

    /**
     * Upload asset to CDN.
     */
    public function uploadAsset(string $filePath, array $options = []): array
    {
        if (!$this->isEnabled()) {
            return ['success' => false, 'message' => 'CDN is disabled'];
        }

        try {
            $result = match($this->provider) {
                'cloudflare' => $this->uploadToCloudflare($filePath, $options),
                'cloudfront' => $this->uploadToCloudfront($filePath, $options),
                'custom' => $this->uploadToCustomCDN($filePath, $options),
                default => throw new Exception("Unsupported CDN provider: {$this->provider}")
            };

            if ($result['success']) {
                $this->logSuccessfulUpload($filePath, $result);
                
                // Cache the CDN URL for quick access
                $cacheKey = "cdn_url:" . md5($filePath);
                Cache::put($cacheKey, $result['url'], now()->addHours(24));
            }

            return $result;

        } catch (Exception $e) {
            Log::error('CDN upload failed', [
                'file' => $filePath,
                'provider' => $this->provider,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'url' => null
            ];
        }
    }

    /**
     * Upload multiple assets to CDN.
     */
    public function uploadMultipleAssets(array $filePaths, array $options = []): array
    {
        $results = [];
        $successCount = 0;

        foreach ($filePaths as $filePath) {
            $result = $this->uploadAsset($filePath, $options);
            $results[$filePath] = $result;
            
            if ($result['success']) {
                $successCount++;
            }
        }

        return [
            'total' => count($filePaths),
            'successful' => $successCount,
            'failed' => count($filePaths) - $successCount,
            'results' => $results
        ];
    }

    /**
     * Get CDN URL for an asset.
     */
    public function getCDNUrl(string $filePath): ?string
    {
        // Check cache first
        $cacheKey = "cdn_url:" . md5($filePath);
        $cachedUrl = Cache::get($cacheKey);
        
        if ($cachedUrl) {
            return $cachedUrl;
        }

        // If not cached, try to upload and get URL
        $result = $this->uploadAsset($filePath);
        
        return $result['success'] ? $result['url'] : null;
    }

    /**
     * Purge asset from CDN cache.
     */
    public function purgeAsset(string $filePath): array
    {
        if (!$this->isEnabled()) {
            return ['success' => false, 'message' => 'CDN is disabled'];
        }

        try {
            $result = match($this->provider) {
                'cloudflare' => $this->purgeFromCloudflare($filePath),
                'cloudfront' => $this->purgeFromCloudfront($filePath),
                'custom' => $this->purgeFromCustomCDN($filePath),
                default => throw new Exception("Unsupported CDN provider: {$this->provider}")
            };

            if ($result['success']) {
                // Remove from local cache
                $cacheKey = "cdn_url:" . md5($filePath);
                Cache::forget($cacheKey);
            }

            return $result;

        } catch (Exception $e) {
            Log::error('CDN purge failed', [
                'file' => $filePath,
                'provider' => $this->provider,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Upload to Cloudflare.
     */
    protected function uploadToCloudflare(string $filePath, array $options = []): array
    {
        $fileContent = Storage::get($filePath);
        $fileName = basename($filePath);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->config['api_key'],
            'Content-Type' => 'multipart/form-data'
        ])->attach('file', $fileContent, $fileName)
          ->post("https://api.cloudflare.com/client/v4/zones/{$this->config['zone_id']}/media", [
              'metadata' => json_encode([
                  'name' => $fileName,
                  'alt' => $options['alt'] ?? $fileName,
                  'tags' => $options['tags'] ?? []
              ])
          ]);

        if ($response->successful()) {
            $data = $response->json();
            return [
                'success' => true,
                'url' => $data['result']['variants'][0] ?? null,
                'id' => $data['result']['id'] ?? null
            ];
        }

        return [
            'success' => false,
            'message' => 'Cloudflare upload failed: ' . $response->body()
        ];
    }

    /**
     * Upload to CloudFront (via S3).
     */
    protected function uploadToCloudfront(string $filePath, array $options = []): array
    {
        // CloudFront uses S3 as origin, so we upload to S3
        $s3Path = 'cdn/' . basename($filePath);
        
        if (Storage::disk('s3')->put($s3Path, Storage::get($filePath))) {
            $baseUrl = rtrim($this->config['base_url'], '/');
            $cdnUrl = $baseUrl . '/' . $s3Path;
            
            return [
                'success' => true,
                'url' => $cdnUrl,
                'path' => $s3Path
            ];
        }

        return [
            'success' => false,
            'message' => 'S3 upload failed'
        ];
    }

    /**
     * Upload to custom CDN.
     */
    protected function uploadToCustomCDN(string $filePath, array $options = []): array
    {
        // Implement custom CDN upload logic based on your provider
        $fileContent = Storage::get($filePath);
        $fileName = basename($filePath);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->config['api_key'],
        ])->attach('file', $fileContent, $fileName)
          ->post($this->config['upload_endpoint'], $options);

        if ($response->successful()) {
            $data = $response->json();
            return [
                'success' => true,
                'url' => $data['url'] ?? null,
                'id' => $data['id'] ?? null
            ];
        }

        return [
            'success' => false,
            'message' => 'Custom CDN upload failed: ' . $response->body()
        ];
    }

    /**
     * Purge from Cloudflare.
     */
    protected function purgeFromCloudflare(string $filePath): array
    {
        $url = $this->getCDNUrl($filePath);
        
        if (!$url) {
            return ['success' => false, 'message' => 'URL not found'];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->config['api_key'],
            'Content-Type' => 'application/json'
        ])->post("https://api.cloudflare.com/client/v4/zones/{$this->config['zone_id']}/purge_cache", [
            'files' => [$url]
        ]);

        return [
            'success' => $response->successful(),
            'message' => $response->successful() ? 'Purged successfully' : $response->body()
        ];
    }

    /**
     * Purge from CloudFront.
     */
    protected function purgeFromCloudfront(string $filePath): array
    {
        // CloudFront purging requires AWS SDK
        // This is a simplified version - implement with AWS SDK in production
        return [
            'success' => true,
            'message' => 'CloudFront purging requires AWS SDK implementation'
        ];
    }

    /**
     * Purge from custom CDN.
     */
    protected function purgeFromCustomCDN(string $filePath): array
    {
        $url = $this->getCDNUrl($filePath);
        
        if (!$url) {
            return ['success' => false, 'message' => 'URL not found'];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->config['api_key'],
        ])->delete($this->config['purge_endpoint'], [
            'url' => $url
        ]);

        return [
            'success' => $response->successful(),
            'message' => $response->successful() ? 'Purged successfully' : $response->body()
        ];
    }

    /**
     * Check if CDN is enabled.
     */
    public function isEnabled(): bool
    {
        return $this->config['enabled'] ?? false;
    }

    /**
     * Get CDN statistics.
     */
    public function getStatistics(): array
    {
        $cachePrefix = 'cdn_stats:';
        
        return [
            'uploads_today' => Cache::get($cachePrefix . 'uploads_' . date('Y-m-d'), 0),
            'uploads_total' => Cache::get($cachePrefix . 'uploads_total', 0),
            'bandwidth_saved' => Cache::get($cachePrefix . 'bandwidth_saved', 0),
            'cache_hit_ratio' => Cache::get($cachePrefix . 'cache_hit_ratio', 0),
        ];
    }

    /**
     * Log successful upload.
     */
    protected function logSuccessfulUpload(string $filePath, array $result): void
    {
        Log::info('CDN upload successful', [
            'file' => $filePath,
            'provider' => $this->provider,
            'url' => $result['url'] ?? null
        ]);

        // Update statistics
        $cachePrefix = 'cdn_stats:';
        $today = date('Y-m-d');
        
        Cache::increment($cachePrefix . 'uploads_' . $today);
        Cache::increment($cachePrefix . 'uploads_total');
    }

    /**
     * Generate responsive image URLs.
     */
    public function getResponsiveUrls(string $filePath): array
    {
        $baseUrl = $this->getCDNUrl($filePath);
        
        if (!$baseUrl) {
            return [];
        }

        $sizes = config('image.responsive.sizes', []);
        $urls = [];

        foreach ($sizes as $sizeName => $dimensions) {
            // Different CDN providers have different URL transformation patterns
            $urls[$sizeName] = $this->buildResponsiveUrl($baseUrl, $dimensions);
        }

        return $urls;
    }

    /**
     * Build responsive image URL based on CDN provider.
     */
    protected function buildResponsiveUrl(string $baseUrl, array $dimensions): string
    {
        return match($this->provider) {
            'cloudflare' => $this->buildCloudflareResponsiveUrl($baseUrl, $dimensions),
            'cloudfront' => $this->buildCloudfrontResponsiveUrl($baseUrl, $dimensions),
            'custom' => $this->buildCustomResponsiveUrl($baseUrl, $dimensions),
            default => $baseUrl
        };
    }

    /**
     * Build Cloudflare responsive URL.
     */
    protected function buildCloudflareResponsiveUrl(string $baseUrl, array $dimensions): string
    {
        $width = $dimensions['width'];
        $height = $dimensions['height'];
        
        return str_replace('/cdn-cgi/image/', "/cdn-cgi/image/width={$width},height={$height}/", $baseUrl);
    }

    /**
     * Build CloudFront responsive URL.
     */
    protected function buildCloudfrontResponsiveUrl(string $baseUrl, array $dimensions): string
    {
        // Implement CloudFront image transformation if using Lambda@Edge
        return $baseUrl . "?w={$dimensions['width']}&h={$dimensions['height']}";
    }

    /**
     * Build custom CDN responsive URL.
     */
    protected function buildCustomResponsiveUrl(string $baseUrl, array $dimensions): string
    {
        // Implement based on your custom CDN's transformation API
        return $baseUrl . "?resize={$dimensions['width']}x{$dimensions['height']}";
    }
} 