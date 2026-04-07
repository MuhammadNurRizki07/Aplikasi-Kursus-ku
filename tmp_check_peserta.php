<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$rows = App\Models\Peserta::orderBy('id')->take(10)->get();
foreach ($rows as $row) {
    echo $row->id . ' | ' . $row->nama . "\n";
}
