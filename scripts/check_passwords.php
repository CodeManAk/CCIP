<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Admin;
use App\Models\Client;

$users = User::select('id','email','password')->get();
echo "Total users: " . $users->count() . PHP_EOL;
foreach ($users as $u) {
    echo $u->id . ' | ' . $u->email . ' | ' . $u->password . PHP_EOL;
}

$admins = Admin::select('id','email','password')->get();
echo "Total admins: " . $admins->count() . PHP_EOL;
foreach ($admins as $a) {
    echo $a->id . ' | ' . $a->email . ' | ' . $a->password . PHP_EOL;
}

$clients = Client::select('id','email','password')->get();
echo "Total clients: " . $clients->count() . PHP_EOL;
foreach ($clients as $c) {
    echo $c->id . ' | ' . $c->email . ' | ' . $c->password . PHP_EOL;
}
