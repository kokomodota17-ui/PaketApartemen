<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$storageBase = '/tmp/storage';
$directories = [
    $storageBase.'/app/private',
    $storageBase.'/app/public',
    $storageBase.'/fonts',
    $storageBase.'/framework/cache/data',
    $storageBase.'/framework/cache/laravel-excel',
    $storageBase.'/framework/sessions',
    $storageBase.'/framework/views',
    $storageBase.'/logs',
];

foreach ($directories as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath($storageBase);

$app->handleRequest(Request::capture());
