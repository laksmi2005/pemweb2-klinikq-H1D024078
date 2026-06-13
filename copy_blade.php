<?php

$files = [
    'resources/views/livewire/pasien/antrian-index',
    'resources/views/livewire/dokter/dashboard',
    'resources/views/livewire/pasien/dashboard',
    'resources/views/livewire/queue/public-board',
];

foreach ($files as $file) {
    if (file_exists($file . '.wire.php')) {
        copy($file . '.wire.php', $file . '.blade.php');
        echo "Copied {$file}.wire.php to {$file}.blade.php\n";
    }
}
