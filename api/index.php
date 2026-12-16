<?php

declare(strict_types=1);

// Ensure writable cache directories exist in Vercel's /tmp before Laravel boots
foreach ([
    '/tmp/laravel/bootstrap',
    '/tmp/laravel/storage/app',
    '/tmp/laravel/storage/framework/cache/data',
    '/tmp/laravel/storage/framework/sessions',
    '/tmp/laravel/storage/framework/views',
    '/tmp/laravel/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$_ENV['VERCEL'] = $_ENV['VERCEL'] ?? '1';
$_SERVER['VERCEL'] = $_SERVER['VERCEL'] ?? '1';

require __DIR__ . '/../public/index.php';
