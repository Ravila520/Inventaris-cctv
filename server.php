<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

$publicFile = __DIR__.'/public'.$uri;

// If the file exists in the public directory and is a file
if ($uri !== '/' && is_file($publicFile)) {
    // If the server's document root is NOT public (e.g. php -S run from root directory without -t public),
    // returning false makes PHP look in document root (project root), which fails or serves stale root files.
    // In that case, we directly stream the static asset from public/.
    if (realpath($_SERVER['DOCUMENT_ROOT'] ?? '') !== realpath(__DIR__.'/public')) {
        $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
        $mimes = [
            'css'   => 'text/css',
            'js'    => 'application/javascript',
            'json'  => 'application/json',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'svg'   => 'image/svg+xml',
            'ico'   => 'image/x-icon',
            'webp'  => 'image/webp',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf'   => 'font/ttf',
            'pdf'   => 'application/pdf',
        ];
        $contentType = $mimes[$ext] ?? mime_content_type($publicFile) ?: 'application/octet-stream';
        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($publicFile));
        readfile($publicFile);
        exit;
    }
    return false;
}

require_once __DIR__.'/public/index.php';
