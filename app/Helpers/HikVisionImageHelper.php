<?php

namespace App\Helpers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Type\Integer;

class HikVisionImageHelper
{
    public function downloadCapturedCroFullPicPathToLocal(string $url, string $prefix = 'capturedCroFullPicUrl')
    {
        try {
            Log::info('Starting image download process', [
                'url' => $url,
                'prefix' => $prefix,
            ]);
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                Log::warning('Invalid or empty URL provided', ['url' => $url]);
                return null;
            }
            $dateFolder = now()->format('Y-m'); // Format: YYYY-MM
            $storagePath = "cro_full/{$dateFolder}";
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = $prefix . '_' . Str::uuid() . '.' . $extension;
            Log::info('Generated storage path and filename', [
                'storage_path' => $storagePath,
                'file_name' => $fileName
            ]);
            $response = Http::withOptions([
                'verify' => false,   
            ])->timeout(10)->get($url);
            if (!$response->successful()) {
                Log::warning("Failed to download image", [
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }
            Storage::disk('public')->put("{$storagePath}/{$fileName}", $response->body());
            $finalPath = "{$storagePath}/{$fileName}";
            Log::info('Image downloaded and stored successfully', [
                'path' => $finalPath
            ]);
            return $finalPath;
        } catch (Exception $e) {
            Log::error('Image download failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    public function downloadFullImagePathToLocal(string $url, string $prefix = 'vehicle')
    {
        try {
            Log::info('Starting image download process', [
                'url' => $url,
                'prefix' => $prefix,
            ]);
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                Log::warning('Invalid or empty URL provided', ['url' => $url]);
                return null;
            }
            $dateFolder = now()->format('Y-m'); // Format: YYYY-MM
            $storagePath = "vehicle/{$dateFolder}";
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = $prefix . '_' . Str::uuid() . '.' . $extension;
            Log::info('Generated storage path and filename', [
                'storage_path' => $storagePath,
                'file_name' => $fileName
            ]);
            $response = Http::withOptions([
                'verify' => false,   
            ])->timeout(10)->get($url);
            if (!$response->successful()) {
                Log::warning("Failed to download image", [
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }
            Storage::disk('public')->put("{$storagePath}/{$fileName}", $response->body());
            $finalPath = "{$storagePath}/{$fileName}";
            Log::info('Image downloaded and stored successfully', [
                'path' => $finalPath
            ]);
            return $finalPath;
        } catch (Exception $e) {
            Log::error('Image download failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    public function downloadNumPlateImagePathToLocal(string $url, string $prefix = 'Num_Plate')
    {
        try {
            Log::info('Starting image download process', [
                'url' => $url,
                'prefix' => $prefix,
            ]);
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                Log::warning('Invalid or empty URL provided', ['url' => $url]);
                return null;
            }
            $dateFolder = now()->format('Y-m'); // Format: YYYY-MM
            $storagePath = "vehicle/{$dateFolder}";
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = $prefix . '_' . Str::uuid() . '.' . $extension;
            Log::info('Generated storage path and filename', [
                'storage_path' => $storagePath,
                'file_name' => $fileName
            ]);
            $response = Http::withOptions([
                'verify' => false,   
            ])->timeout(10)->get($url);
            if (!$response->successful()) {
                Log::warning("Failed to download image", [
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }
            Storage::disk('public')->put("{$storagePath}/{$fileName}", $response->body());
            $finalPath = "{$storagePath}/{$fileName}";
            Log::info('Image downloaded and stored successfully', [
                'path' => $finalPath
            ]);
            return $finalPath;
        } catch (Exception $e) {
            Log::error('Image download failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    public function downloadSnappedPicImagePathToLocalForCro(string $url, string $prefix = 'cro_snapped')
    {
        try {
            Log::info('Starting image download process', [
                'url' => $url,
                'prefix' => $prefix,
            ]);
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                Log::warning('Invalid or empty URL provided', ['url' => $url]);
                return null;
            }
            $dateFolder = now()->format('Y-m'); // Format: YYYY-MM
            $storagePath = "cro_snapped/{$dateFolder}";
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = $prefix . '_' . Str::uuid() . '.' . $extension;
            Log::info('Generated storage path and filename', [
                'storage_path' => $storagePath,
                'file_name' => $fileName
            ]);
            $response = Http::withOptions([
                'verify' => false,   
            ])->timeout(10)->get($url);
            if (!$response->successful()) {
                Log::warning("Failed to download image", [
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }
            Storage::disk('public')->put("{$storagePath}/{$fileName}", $response->body());
            $finalPath = "{$storagePath}/{$fileName}";
            Log::info('Image downloaded and stored successfully', [
                'path' => $finalPath
            ]);
            return $finalPath;
        } catch (Exception $e) {
            Log::error('Image download failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    public function downloadReferencePicImagePathToLocalForCro(string $url, string $prefix = 'cro_reference')
    {
        try {
            Log::info('Starting image download process', [
                'url' => $url,
                'prefix' => $prefix,
            ]);
            if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                Log::warning('Invalid or empty URL provided', ['url' => $url]);
                return null;
            }
            $dateFolder = now()->format('Y-m'); // Format: YYYY-MM
            $storagePath = "cro_reference/{$dateFolder}";
            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = $prefix . '_' . Str::uuid() . '.' . $extension;
            Log::info('Generated storage path and filename', [
                'storage_path' => $storagePath,
                'file_name' => $fileName
            ]);
            $response = Http::withOptions([
                'verify' => false,   
            ])->timeout(10)->get($url);
            if (!$response->successful()) {
                Log::warning("Failed to download image", [
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }
            Storage::disk('public')->put("{$storagePath}/{$fileName}", $response->body());
            $finalPath = "{$storagePath}/{$fileName}";
            Log::info('Image downloaded and stored successfully', [
                'path' => $finalPath
            ]);
            return $finalPath;
        } catch (Exception $e) {
            Log::error('Image download failed', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
    public static function parseJsonString($data)
    {
        try {
            Log::info('Hik_Event_Feed.parseJsonString()');
            $data = json_decode($data, JSON_PRETTY_PRINT);
            Log::info($data);
            return $data;
        } catch (\Throwable $th) {
            return null;
        }
    }
    public static function parseHighestSimilarity($data)
    {
        // convert decimal value into percentage
        $highestSimilarityHuman = 0.0;
        foreach ($data as $index => $item) {
            if ($highestSimilarityHuman < $item['similarity']) {
                $highestSimilarityHuman = $item['similarity'];
            }
        }
        return $highestSimilarityHuman;
    }
    public function stripBaseUrl($url)
    {
        if (!$url)
            return null;
        $parsed = parse_url($url);
        $path = $parsed['path'] ?? '';
        if (isset($parsed['query'])) {
            $path .= '?' . $parsed['query'];
        }
        if (isset($parsed['fragment'])) {
            $path .= '#' . $parsed['fragment'];
        }
        return '/' . ltrim($path, '/');
    }
}
