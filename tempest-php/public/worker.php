<?php

declare(strict_types=1);

use Tempest\Core\ExceptionHandler;
use Tempest\Router\WorkerModeApplication;

use function Tempest\Container\get;

ignore_user_abort(true);
require_once __DIR__ . '/../vendor/autoload.php';
$app = WorkerModeApplication::boot(root: __DIR__ . '/..');
$handler = static function () use ($app): void {
    try {
        $app->run();
    } catch (Throwable $throwable) {
        // A 404 (or any other failure) reaches the client as Tempest renders it, and the worker lives on: outside
        // worker mode PHP's exception handler does this.
        get(ExceptionHandler::class)->handle($throwable);
    }
};
$maxRequests = (int) ($_SERVER['MAX_REQUESTS'] ?? 0);
for ($n = 0; $maxRequests === 0 || $n < $maxRequests; $n++) {
    $keepRunning = frankenphp_handle_request(callback: $handler);
    gc_collect_cycles();
    if (! $keepRunning) {
        break;
    }
}
