<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Program;
use App\Models\Category;
use App\Models\User;

echo "========== SEEDING VERIFICATION ==========\n\n";

echo "📊 DATABASE STATISTICS:\n";
echo "✓ Total Programs: " . Program::count() . "\n";
echo "✓ Total Categories (with parent): " . Category::whereNotNull('parent_id')->count() . "\n";
echo "✓ Total Users: " . User::count() . "\n";

echo "\n📁 PROGRAMS BY CATEGORY:\n";
Category::whereNotNull('parent_id')->with('programs')->get(['id', 'name'])->each(function($cat) {
    $count = $cat->programs->count();
    echo "  • " . $cat->name . ": $count programs\n";
});

echo "\n💰 PRICE VERIFICATION (Sample):\n";
Program::limit(5)->get(['id', 'title', 'harga', 'harga_dp'])->each(function($prog) {
    echo "  • " . $prog->title . ": Rp " . number_format($prog->harga, 0, ',', '.') . " (DP: Rp " . number_format($prog->harga_dp, 0, ',', '.') . ")\n";
});

echo "\n👥 USER ACCOUNTS:\n";
User::with('roles')->get(['id', 'name', 'email'])->each(function($user) {
    $roles = $user->roles->pluck('name')->implode(', ');
    echo "  • " . $user->name . " (" . $user->email . ") - Roles: $roles\n";
});

echo "\n✅ SEEDING COMPLETE!\n";
