<?php
$files = glob(__DIR__ . '/resources/views/livewire/*/*.wire.php');
if (empty($files))
    echo "No .wire.php files found.\n";

foreach ($files as $file) {
    $new = str_replace('.wire.php', '.blade.php', $file);
    if (file_exists($new)) {
        unlink($new);
    }
    rename($file, $new);
    echo "Renamed: " . basename($file) . " to " . basename($new) . "\n";
}
echo "Done.\n";
