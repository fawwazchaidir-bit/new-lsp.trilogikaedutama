<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

\App\Models\Program::create([
    'title' => 'Testing Update v2',
    'content' => '<p>Test program untuk verifikasi update</p>',
    'image' => '20251211200107_markmap.png',
    'status' => 'active',
    'harga' => 500000,
    'harga_dp' => 250000,
    'link' => 'https://example.com',
    'rundown' => '20251211200107_RD_markmap.png',
    'category' => 'pelatihan_berbasis_kompetensi',
    'setifikasi' => 'pelatihan'
]);

echo "Program berhasil dibuat!\n";
$latest = \App\Models\Program::orderByDesc('id')->first();
echo "ID: " . $latest->id . "\n";
echo "Title: " . $latest->title . "\n";
