<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Route Access:\n";
echo "====================\n";

// Test if we can create a request to the approve route
try {
    // Mock a PATCH request to approve route
    $request = \Illuminate\Http\Request::create('/loans/2/approve', 'PATCH', [
        'durasi_hari' => 7,
        '_token' => csrf_token()
    ]);
    
    echo "Request created successfully\n";
    echo "Request URI: " . $request->uri() . "\n";
    echo "Request method: " . $request->method() . "\n";
    
    // Test if route exists
    $route = $app->router->getRoutes()->match($request);
    if ($route) {
        echo "Route found: " . $route->getAction('uses') . "\n";
        echo "Route name: " . $route->getName() . "\n";
    } else {
        echo "Route not found!\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting CSRF Token:\n";
echo "===================\n";
echo "CSRF token: " . csrf_token() . "\n";

echo "\nTesting Session:\n";
echo "===============\n";
if (session()->isStarted()) {
    echo "Session started\n";
} else {
    echo "Session not started\n";
}

echo "\nTesting Auth:\n";
echo "============\n";
if (auth()->check()) {
    echo "User authenticated: " . auth()->user()->name . "\n";
    echo "User role: " . auth()->user()->role . "\n";
} else {
    echo "User not authenticated\n";
}
