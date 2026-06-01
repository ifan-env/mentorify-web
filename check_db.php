<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$tables = [
    'users', 'tutor_profiles', 'bookings', 'transactions', 'schedules', 'roles', 'wallets', 'reviews',
];

$results = [];
foreach ($tables as $table) {
    try {
        $results[$table] = DB::table($table)->count();
    } catch (Exception $e) {
        $results[$table] = 'Error: '.$e->getMessage();
    }
}

echo json_encode($results, JSON_PRETTY_PRINT);
