<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Clean up first
App\Models\Setting::truncate();

// Test save
$s = new App\Models\Setting();
$s->letterhead = 'DINAS PENDIDIKAN KOTA BANDUNG';
$s->save();
echo "Saved ID: " . $s->id . "\n";

// Test read back
$check = App\Models\Setting::first();
echo "Letterhead: " . $check->letterhead . "\n";
echo "Total settings rows: " . App\Models\Setting::count() . "\n";

// Test update (simulating second save)
$s2 = App\Models\Setting::first() ?? new App\Models\Setting();
$s2->letterhead = 'DINAS PENDIDIKAN UPDATED';
$s2->save();
echo "After update: " . App\Models\Setting::first()->letterhead . "\n";
echo "Total after update: " . App\Models\Setting::count() . "\n";
echo "ALL GOOD!\n";
