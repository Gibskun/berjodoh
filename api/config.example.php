<?php

declare(strict_types=1);

// Email OTP (lupa password): salin mail.config.example.php → mail.config.php di folder api/.

return [
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'berjodoh',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
];
