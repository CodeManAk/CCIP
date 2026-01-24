<?php

require __DIR__ . '/../bootstrap/app.php';

use Illuminate\Http\Request;
use Illuminate\Routing\Router;

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Get registered routes
$routes = app('router')->getRoutes();

$testRoutes = [
    // Public Routes
    ['method' => 'GET', 'uri' => '/public', 'name' => 'public.index'],
    ['method' => 'GET', 'uri' => '/search', 'name' => 'public.search', 'query' => 'q=CASE0001'],
    ['method' => 'GET', 'uri' => '/judgments', 'name' => 'public.judgments'],
    ['method' => 'GET', 'uri' => '/cases/1', 'name' => 'public.case.show'],
    
    // Admin Auth Routes
    ['method' => 'GET', 'uri' => '/admin/login', 'name' => 'loginPage'],
    
    // Client Routes (should redirect - 302)
    ['method' => 'GET', 'uri' => '/client/dashboard', 'name' => 'client.dashboard'],
    ['method' => 'GET', 'uri' => '/client/cases', 'name' => 'client.cases'],
    ['method' => 'GET', 'uri' => '/client/messages', 'name' => 'client.messages.index'],
    ['method' => 'GET', 'uri' => '/client/account', 'name' => 'client.account'],
    
    // Admin Routes (should redirect - 302)
    ['method' => 'GET', 'uri' => '/admin/dashboard', 'name' => 'admin.dashboard'],
    ['method' => 'GET', 'uri' => '/admin/cases', 'name' => 'admin.cases.index'],
    ['method' => 'GET', 'uri' => '/admin/inbox', 'name' => 'admin.messages.index'],
    ['method' => 'GET', 'uri' => '/admin/judgments', 'name' => 'admin.judgments.index'],
];

echo "\n";
echo "================================================================================\n";
echo "COMPREHENSIVE ROUTE TESTING\n";
echo "================================================================================\n";
echo sprintf("%-50s %s\n", "Route", "Status");
echo "================================================================================\n";

$passed = 0;
$failed = 0;

foreach ($testRoutes as $test) {
    $uri = $test['uri'];
    if (isset($test['query'])) {
        $uri .= '?' . $test['query'];
    }
    
    try {
        $request = Request::create($uri, $test['method']);
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        
        // Determine if test passed (200 OK or 302 Redirect for protected routes)
        $isProtected = strpos($test['uri'], '/admin/') === 0 || strpos($test['uri'], '/client/') === 0;
        $isPassed = ($status == 200) || ($isProtected && $status == 302);
        
        if ($isPassed) {
            echo sprintf("✓ %-50s %d\n", $test['name'], $status);
            $passed++;
        } else {
            echo sprintf("✗ %-50s %d\n", $test['name'], $status);
            $failed++;
        }
    } catch (\Exception $e) {
        echo sprintf("✗ %-50s ERROR: %s\n", $test['name'], $e->getMessage());
        $failed++;
    }
}

echo "================================================================================\n";
echo sprintf("Results: %d passed, %d failed\n", $passed, $failed);
echo "================================================================================\n";
echo "\nNotes:\n";
echo "  • Public routes (200): Should be publicly accessible\n";
echo "  • Protected routes (302): Should redirect to login when not authenticated\n";
echo "  • Admin routes: Require admin.auth middleware\n";
echo "  • Client routes: Require client.auth middleware\n";
echo "\n";
