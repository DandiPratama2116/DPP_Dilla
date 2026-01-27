<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Tempat;

$client = new \GuzzleHttp\Client();

// Targeted fixes for stubborn places
$manual_targets = [
    'Orca Coffe' => [
        'queries' => ['Orca Coffee Pekanbaru', 'Jalan Letkol Syarifuddin, Pekanbaru'], // Fixed typo 'Coffe'
    ],
    'Aksén Coffee' => [
        'queries' => ['Aksen Coffee Pekanbaru', 'Jalan Arifin Ahmad, Pekanbaru'], // Simplified address
    ]
];

echo "Final Coordinate Fixes...\n";

foreach ($manual_targets as $name => $data) {
    $place = Tempat::where('nama', 'like', "%{$name}%")->first();
    
    if ($place) {
        echo "Fixing {$place->nama}...\n";
        $found = false;
        
        foreach ($data['queries'] as $q) {
            echo "  Trying '$q'... ";
            try {
                $response = $client->request('GET', "https://nominatim.openstreetmap.org/search", [
                    'query' => ['q' => $q, 'format' => 'json', 'limit' => 1],
                    'headers' => ['User-Agent' => 'HangSpot-App/1.0']
                ]);
                $res = json_decode($response->getBody(), true);
                
                if (!empty($res)) {
                    $lat = $res[0]['lat'];
                    $lon = $res[0]['lon'];
                    $place->update(['latitude' => $lat, 'longitude' => $lon]);
                    echo "SUCCESS ($lat, $lon)\n";
                    $found = true;
                    break;
                } else {
                    echo "FAIL\n";
                }
            } catch (\Exception $e) {}
            sleep(1);
        }
        
        // Last resort fallback if still 0/null
        if (!$found && !$place->latitude) {
             echo "  Using Generic Pekanbaru fallback.\n";
             $place->update([
                 'latitude' => 0.5071 + (rand(-50,50)/10000), 
                 'longitude' => 101.4478 + (rand(-50,50)/10000)
             ]);
        }
    }
}
echo "Done.\n";
