<?php

namespace App\Helpers;

class Artemis
{
    /**
     * Generate signed headers for Artemis API
     *
     * @param string $method HTTP Method (POST, GET)
     * @param string $path API path (e.g., /artemis/api/video/v1/cameras/previewURLs)
     * @param string $appKey AppKey provided by Artemis
     * @param string $appSecret AppSecret provided by Artemis
     * @param array $body Request body
     * @return array Signed headers
     */
    public static function sign(string $method, string $path, string $appKey, string $appSecret, array $body = []): array
    {
        $bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES); // Ensure exact JSON format

        $headers = [
            'Accept' => '*/*',
            'Content-Type' => 'application/json; charset=UTF-8',
            'X-Ca-Key' => $appKey,
            'X-Ca-Timestamp' => (string) ((int) (microtime(true) * 1000)),
            'X-Ca-Nonce' => uniqid(),
            'Content-MD5' => base64_encode(md5($bodyJson, true)), // Required for body
        ];

        // Canonical headers in lowercase & alphabetically sorted
        $canonicalHeaders = self::canonicalHeaders($headers);

        // Build string to sign
        $stringToSign =
            strtoupper($method) . "\n" .
            $headers['Accept'] . "\n" .
            $headers['Content-MD5'] . "\n" .
            $headers['Content-Type'] . "\n" .
            "\n" . // Date empty
            $canonicalHeaders .
            $path;

        $signature = base64_encode(hash_hmac('sha256', $stringToSign, $appSecret, true));

        // Include signature headers
        $headers['X-Ca-Signature'] = $signature;
        $headers['X-Ca-Signature-Headers'] = 'content-md5,x-ca-key,x-ca-nonce,x-ca-timestamp';

        return $headers;
    }

    private static function canonicalHeaders(array $headers): string
    {
        $signedKeys = ['Content-MD5', 'X-Ca-Key', 'X-Ca-Nonce', 'X-Ca-Timestamp'];
        sort($signedKeys); // Alphabetical order required

        $canonical = '';
        foreach ($signedKeys as $key) {
            if (isset($headers[$key])) {
                $canonical .= strtolower($key) . ':' . trim($headers[$key]) . "\n";
            }
        }

        return $canonical;
    }
}
