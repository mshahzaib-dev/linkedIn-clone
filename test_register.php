<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Services\AuthService;

// Test data
$data = [
    'name'     => 'Test',
    'last_name' => 'User',
    'username' => 'testuser' . rand(100, 999),
    'email'    => 'testuser' . rand(100, 999) . '@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
];

try {
    $service = new AuthService();
    $user = $service->register($data);
    echo "SUCCESS! User ID: {$user->id}, Email: {$user->email}, Username: {$user->username}\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Line: " . $e->getLine() . " File: " . $e->getFile() . "\n";
}
