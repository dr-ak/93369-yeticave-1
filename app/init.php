<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

define("APP_PATH", __DIR__);

$required_configs = [
    APP_PATH . '/config/db.php',
    APP_PATH . '/config/constants.php',
    APP_PATH . '/config/routes.php',
];

foreach ($required_configs as $config_file) {
    if (!file_exists($config_file)) {
        die("Critical error: Configuration file {$config_file} not found");
    }
    require_once $config_file;
}

function require_dir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }

    foreach (glob(rtrim($dir, '/') . '/*.php') ?: [] as $file) {
        require_once $file;
    }
}

require_dir(APP_PATH . '/helpers');
require_dir(APP_PATH . '/models');
