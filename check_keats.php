<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Tempat;

$t = Tempat::where('nama', 'like', '%K-EATS%')->first();
if ($t) {
    echo "Nama: " . $t->nama . "\n";
    echo "Alamat: " . $t->alamat . "\n";
    echo "Coords: " . $t->latitude . ", " . $t->longitude . "\n";
} else {
    echo "K-EATS not found.\n";
}
