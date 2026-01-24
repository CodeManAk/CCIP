<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Admin;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

// New passwords (change if you want different)
$adminPassword = 'AdminPass123!';
$clientPassword = 'ClientPass123!';

$admin = Admin::first();
if ($admin) {
    $admin->password = Hash::make($adminPassword);
    $admin->save();
    echo "Admin (id={$admin->id}, email={$admin->email}) password reset to: $adminPassword\n";
} else {
    echo "No admin record found.\n";
}

$client = Client::first();
if ($client) {
    $client->password = Hash::make($clientPassword);
    $client->save();
    echo "Client (id={$client->id}, email={$client->email}) password reset to: $clientPassword\n";
} else {
    echo "No client record found.\n";
}
