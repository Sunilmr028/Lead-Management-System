<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$apiUrl = env('MORTGAGE_API_URL');
$apiKey = env('MORTGAGE_API_KEY');
$url = $apiUrl . '?api_key=' . $apiKey;

$context = stream_context_create([
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ],
]);

$responseBody = file_get_contents($url, false, $context);
$data = json_decode($responseBody, true);

if (!isset($data['leads'])) {
    echo "No leads found\n";
    exit;
}

$leads = $data['leads'];
echo "Total leads: " . count($leads) . "\n";

$harry = array_filter($leads, function($l) {
    return stripos($l['firstname'], 'Harry') !== false || strpos($l['phone_no'], '6016582271') !== false;
});

echo "Harry: \n";
echo json_encode(array_values($harry), JSON_PRETTY_PRINT);
