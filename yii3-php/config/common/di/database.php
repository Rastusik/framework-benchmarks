<?php

declare(strict_types=1);

use Yiisoft\Cache\File\FileCache;
use Yiisoft\Db\Cache\SchemaCache;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Mysql\Connection;
use Yiisoft\Db\Mysql\Driver;

return [
    ConnectionInterface::class => [
        'class' => Connection::class,
        '__construct()' => [
            'driver' => new Driver(
                'mysql:host=' . getenv('DB_HOST') . ';port=3306;dbname=benchmark;charset=utf8mb4',
                'benchmark',
                'benchmark',
                [PDO::ATTR_PERSISTENT => true, PDO::ATTR_STRINGIFY_FETCHES => false],
            ),
            // Classic mode boots the application for every request: without a cache every request would read the
            // tables' columns and keys from information_schema before its own statements.
            'schemaCache' => new SchemaCache(new FileCache(dirname(__DIR__, 3) . '/runtime/cache/schema')),
        ],
    ],
];
