#!/usr/bin/env php
<?php

$routes = [
    // Public Routes
    ['method' => 'GET', 'uri' => '/public', 'name' => 'public.index', 'expected' => 200],
    ['method' => 'GET', 'uri' => '/search?q=CASE0001', 'name' => 'public.search', 'expected' => 200],
    ['method' => 'GET', 'uri' => '/judgments', 'name' => 'public.judgments', 'expected' => 200],
    ['method' => 'GET', 'uri' => '/cases/1', 'name' => 'public.case.show', 'expected' => 200],
    
    // Auth Routes
    ['method' => 'GET', 'uri' => '/admin/login', 'name' => 'loginPage', 'expected' => 200],
    ['method' => 'GET', 'uri' => '/client/login', 'name' => 'client.login', 'expected' => 200],
    
    // Client Routes (redirect when not logged in)
    ['method' => 'GET', 'uri' => '/client/dashboard', 'name' => 'client.dashboard', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/client/cases', 'name' => 'client.cases', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/client/messages', 'name' => 'client.messages.index', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/client/account', 'name' => 'client.account', 'expected' => 302],
    
    // Admin Routes (redirect when not logged in)
    ['method' => 'GET', 'uri' => '/admin/dashboard', 'name' => 'admin.dashboard', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/admin/cases', 'name' => 'admin.cases.index', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/admin/inbox', 'name' => 'admin.messages.index', 'expected' => 302],
    ['method' => 'GET', 'uri' => '/admin/judgments', 'name' => 'admin.judgments.index', 'expected' => 302],
];

echo "\n";
echo "================================================================================\n";
echo "COMPREHENSIVE ROUTE TESTING (via curl)\n";
echo "================================================================================\n";
echo sprintf("%-50s %s\n", "Route", "Status");
echo "================================================================================\n";

$passed = 0;
$failed = 0;
$baseUrl = 'http://localhost:8000';

foreach ($routes as $test) {
    $url = $baseUrl . $test['uri'];
    $cmd = sprintf('curl -s -o /dev/null -w "%%{http_code}" -X %s "%s"', $test['method'], $url);
    $status = intval(trim(shell_exec($cmd)));
    
    if ($status === $test['expected']) {
        echo sprintf("✓ %-50s %d\n", $test['name'], $status);
        $passed++;
    } else {
        echo sprintf("✗ %-50s %d (expected %d)\n", $test['name'], $status, $test['expected']);
        $failed++;
    }
}

echo "================================================================================\n";
echo sprintf("Results: %d passed, %d failed\n", $passed, $failed);
echo "================================================================================\n\n";
