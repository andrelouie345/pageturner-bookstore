<?php

use Database\Seeders\MassBookSeeder;
use Illuminate\Support\Facades\DB;

file_put_contents(__DIR__ . '/temp_seed_log.txt', "started\n");

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $seeder = new MassBookSeeder();
    $seeder->run();
    $count = DB::table('books')->count();
    file_put_contents(__DIR__ . '/temp_seed_result.txt', "count={$count}\n");
    file_put_contents(__DIR__ . '/temp_seed_log.txt', "finished\n", FILE_APPEND);
} catch (Throwable $exception) {
    file_put_contents(__DIR__ . '/temp_seed_log.txt', "error: " . $exception->getMessage() . "\n", FILE_APPEND);
}
