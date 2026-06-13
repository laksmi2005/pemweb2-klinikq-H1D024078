<?php
$files = [
    'admin/dashboard',
    'admin/dokter-index',
    'admin/pasien-index',
    'admin/poli-index',
    'auth/login',
    'auth/register',
    'auth/logout',
    'dokter/dashboard',
    'dokter/kunjungan-index',
    'pasien/dashboard',
    'pasien/antrian-index',
    'queue/public-board'
];

foreach ($files as $f) {
    $w = __DIR__ . '/resources/views/livewire/' . $f . '.wire.php';
    $b = __DIR__ . '/resources/views/livewire/' . $f . '.blade.php';

    if (file_exists($w)) {
        echo "Processing $f...\n";
        $content = file_get_contents($w);

        // Force overwrite
        if (file_put_contents($b, $content) !== false) {
            echo "  -> Success: Wrote to .blade.php (" . filesize($b) . " bytes)\n";
            unlink($w);
            echo "  -> Deleted .wire.php\n";
        } else {
            echo "  -> Error: Could not write to $b\n";
        }
    } else {
        echo "Skip $f (wire not found)\n";
    }
}
