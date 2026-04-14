<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;

$apiRoot = __DIR__;

require $apiRoot . '/vendor/autoload.php';

$configFile = $apiRoot . '/config.php';
if (!is_readable($configFile)) {
    $configFile = $apiRoot . '/config.example.php';
}
$db = require $configFile;

$capsule = new Capsule();
$capsule->addConnection([
    'driver' => $db['driver'],
    'host' => $db['host'],
    'port' => $db['port'],
    'database' => $db['database'],
    'username' => $db['username'],
    'password' => $db['password'],
    'charset' => $db['charset'],
    'collation' => $db['collation'],
    'prefix' => $db['prefix'] ?? '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
