<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Avoid handling HTTP request; just get router
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$router = $app['router'];

foreach ($router->getRoutes() as $route) {
    $action = $route->getAction();
    echo $route->uri() . "\n";
    if (isset($action['controller'])) {
        echo "  controller: ";
        var_export($action['controller']);
        echo "\n";
    } else {
        echo "  action: ";
        var_export($action['uses'] ?? $action);
        echo "\n";
    }
}
