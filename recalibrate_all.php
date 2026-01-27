<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Tempat;

$places = Tempat::all();
$client = new \GuzzleHttp\Client();

echo "Recalibrating ALL " . $places->count() . " places...\n";

foreach ($places as $place) {
    echo "Processing: {$place->nama}\n";
    echo "  Address: {$place->alamat}\n";

    // Strategies to try, in order of specificity
    $queries = [];
    
    // 1. Exact Address (Cleaned)
    $queries[] = $place->alamat;
    
    // 2. Name + City (Good for famous places)
    $queries[] = $place->nama . ", Pekanbaru";
    
    // 3. Street Name extracted + Pekanbaru (Fall back to street center)
    // Simple regex to grab "Jl. Xxxxxx"
    if (preg_match('/(Jl\.|Jalan)\s+[^,]+/', $place->alamat, $matches)) {
        $queries[] = $matches[0] . ", Pekanbaru";
    }

    $found = false;
    foreach ($queries as $q) {
        echo "  -> Trying: '$q' ... ";
        try {
            $response = $client->request('GET', "https://nominatim.openstreetmap.org/search", [
                'query' => [
                    'q' => $q,
                    'format' => 'json',
                    'limit' => 1
                ],
                'headers' => ['User-Agent' => 'HangSpot-App/1.0']
            ]);

            $data = json_decode($response->getBody(), true);

            if (!empty($data)) {
                $lat = $data[0]['lat'];
                $lon = $data[0]['lon'];
                
                $place->update([
                    'latitude' => $lat,
                    'longitude' => $lon
                ]);
                
                echo "SUCCESS ($lat, $lon)\n";
                $found = true;
                break; // Stop trying queries for this place
            } else {
                echo "FAIL\n";
            }
        } catch (\Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
        }
        
        // Respect Nominatim Rate Limit
        sleep(1);
    }
    
    if (!$found) {
        echo "  !! COORDS NOT UPDATED (All strategies failed) !!\n";
    }
    echo "---------------------------------------------------\n";
}

echo "Recalibration Complete.\n";
