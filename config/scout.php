<?php

return [
    'driver' => env('SCOUT_DRIVER', 'database'),

    'prefix' => env('SCOUT_PREFIX', ''),

    'queue' => env('SCOUT_QUEUE', true),

    'after_commit' => false,

    'soft_delete' => false,

    'chunk' => env('SCOUT_CHUNK', 1000),
];
