<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

// Simulate a PUT request to update Program 41
$request = Illuminate\Http\Request::create(
    '/admin/program/41',
    'PUT',
    [
        '_token' => csrf_token(),
        'title' => 'Misss TEST UPDATE',
        'harga' => '240000',
        'content' => '<p>Misss</p>',
        'image' => null,
        'rundown' => null,
        'link' => 'https://www.youtube.com/watch?v=5YY1BuPoO78',
        'status' => 'active',
        'harga_dp' => '200000',
        'meta_title' => null,
        'meta_description' => null,
        'meta_keywords' => null,
        'schedule_event_start' => ['2025-12-20'],
        'schedule_registration_start' => ['2025-12-15'],
        'schedule_registration_end' => ['2025-12-18'],
        'schedule_event_end' => ['2025-12-21'],
        'schedule_quota' => ['30'],
        'schedule_status' => ['open'],
        'schedule_id' => [],
    ],
    [],
    [],
    ['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest'],
    null
);

$response = $kernel->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Body: " . $response->getContent() . "\n";

// Check if update happened
$updated = \App\Models\Program::find(41);
echo "\nProgram after update:\n";
var_dump($updated->title);
