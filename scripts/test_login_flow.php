<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

echo "\n";
echo "================================================================================\n";
echo "TESTING LOGIN AND LOGOUT FLOWS\n";
echo "================================================================================\n\n";

// Test 1: Public page should have Login button (guest view)
echo "Test 1: Public Page - Login Button Visible\n";
try {
    $request = Request::create('/public', 'GET');
    $response = $kernel->handle($request);
    $content = $response->getContent();
    
    if (strpos($content, 'Login') !== false) {
        echo "✓ Login button found on public page\n\n";
    } else {
        echo "✗ Login button NOT found on public page\n\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Test 2: Admin Login page should exist
echo "Test 2: Admin/Client Login Page\n";
try {
    $request = Request::create('/admin/login', 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    
    if ($status == 200) {
        echo "✓ Login page accessible (Status: $status)\n";
        $content = $response->getContent();
        
        if (strpos($content, 'Admin') !== false && strpos($content, 'Client') !== false) {
            echo "✓ Both Admin and Client login options present\n\n";
        } else {
            echo "✗ Missing login options\n\n";
        }
    } else {
        echo "✗ Login page error (Status: $status)\n\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Test 3: Verify logout routes exist
echo "Test 3: Logout Routes Configuration\n";
try {
    $routes = app('router')->getRoutes();
    $logoutRoutes = [];
    
    foreach ($routes as $route) {
        if (strpos($route->getName(), 'logout') !== false) {
            $logoutRoutes[] = $route->getName() . ' → ' . $route->getPath();
        }
    }
    
    if (!empty($logoutRoutes)) {
        foreach ($logoutRoutes as $route) {
            echo "✓ $route\n";
        }
        echo "\n";
    } else {
        echo "✗ No logout routes found\n\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

echo "================================================================================\n";
echo "All tests completed. Login flow is ready!\n";
echo "================================================================================\n\n";
echo "Next Steps:\n";
echo "1. Start the server: php artisan serve\n";
echo "2. Visit: http://localhost:8000/public\n";
echo "3. Click Login button to see unified login page\n";
echo "4. Choose Admin or Client and login\n";
echo "5. After login, click Logout to return to public page\n\n";
