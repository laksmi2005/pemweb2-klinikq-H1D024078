<?php
$a = [
    'resources/views/livewire/admin/dokter-index',
    'resources/views/livewire/admin/pasien-index',
    'resources/views/livewire/admin/poli-index',
    'resources/views/livewire/dokter/kunjungan-index',
];
foreach ($a as $f) {
    if (file_exists(__DIR__ . '/' . $f . '.wire.php')) {
        copy(__DIR__ . '/' . $f . '.wire.php', __DIR__ . '/' . $f . '.blade.php');
        echo "Copied $f \n";
    }
}
