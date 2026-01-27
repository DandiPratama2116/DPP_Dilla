<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Tempat;
use App\Models\TempatGambar;
use Illuminate\Support\Facades\Storage;

// Get the latest place created
$place = Tempat::orderBy('id', 'desc')->first();

if (!$place) {
    echo "No places found.\n";
    exit;
}

echo "Latest Place: {$place->nama} (ID: {$place->id})\n";

// Check images in DB
$images = TempatGambar::where('tempat_id', $place->id)->get();
echo "Images in DB: " . $images->count() . "\n";

foreach($images as $img) {
    echo " - [{$img->jenis}] {$img->path}";
    
    // Check file existence
    if (Storage::disk('public')->exists($img->path)) {
       echo " (File EXISTS)\n";
    } else {
       echo " (File MISSING)\n";
       echo "   Full path checked: " . Storage::disk('public')->path($img->path) . "\n";
    }
}

// Check if public/storage exists
if (file_exists(public_path('storage'))) {
    echo "Symlink public/storage EXISTS.\n";
} else {
    echo "Symlink public/storage MISSING.\n";
}
