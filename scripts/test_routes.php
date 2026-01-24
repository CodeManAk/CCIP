<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Testing\Fluent\AssertableJson;

$tests = [
    'public.index' => ['GET', '/public'],
    'public.search' => ['GET', '/search?q=CASE0001'],
    'public.judgments' => ['GET', '/judgments'],
    'client.messages.index' => ['GET', '/client/messages'],
    'client.account' => ['GET', '/client/account'],
    'admin.messages.index' => ['GET', '/admin/inbox'],
];

echo "Testing Routes...\n";
echo str_repeat("=", 80) . "\n";

$passed = 0;
$failed = 0;

foreach ($tests as $name => $test) {
    [$method, $path] = $test;
    
    try {
        $response = $app->make('router')->dispatch(
            Request::create($path, $method)
        );
        
        $statusCode = $response->getStatusCode();
        if (in_array($statusCode, [200, 302, 404, 401])) {
            echo "✓ $name ($method $path) — Status: $statusCode\n";
            $passed++;
        } else {
            echo "✗ $name ($method $path) — Status: $statusCode (unexpected)\n";
            $failed++;
        }
    } catch (Exception $e) {
        echo "✗ $name ($method $path) — Error: " . substr($e->getMessage(), 0, 50) . "\n";
        $failed++;
    }
}

echo str_repeat("=", 80) . "\n";
echo "Results: $passed passed, $failed failed\n";
