<?php

declare(strict_types=1);

// Ensure writable temporary directories exist on read-only serverless filesystems (e.g., Vercel /tmp)
foreach (['/tmp/views', '/tmp/cache'] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Forward all incoming serverless requests to Laravel's standard public front controller
require __DIR__ . '/../public/index.php';
