<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Leads: " . App\Models\Lead::count() . "\n";
echo "Campaigns: " . App\Models\Campaign::count() . "\n";
echo "Personal Access Tokens: " . Illuminate\Support\Facades\DB::table('personal_access_tokens')->count() . "\n";
