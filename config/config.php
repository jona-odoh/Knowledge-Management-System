<?php
// Default dev config (same as sample). You can edit or overwrite with your own.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'km_organizational_learning',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4'
    ],
    'app' => [
        'base_url' => '/km_organizational_learning', // e.g., http://localhost/km_organizational_learning_php
        'uploads_dir' => __DIR__ . '/../uploads',
        'max_upload_bytes' => 10 * 1024 * 1024 // 10MB
    ]
];
