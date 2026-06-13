<?php
$targetDir = __DIR__ . '/resources/views/livewire';

if (!is_dir($targetDir)) {
    echo "Target directory not found.\n";
    exit;
}

$dir = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($targetDir));

foreach ($dir as $file) {
    if ($file->isFile()) {
        $name = $file->getFilename();
        if (str_ends_with($name, '.wire.php')) {
            $base = substr($name, 0, -9);
            $oldBlade = dirname($file->getPathname()) . '/' . $base . '.blade.php';

            if (file_exists($oldBlade)) {
                unlink($oldBlade);
                echo "Deleted legacy: " . basename($oldBlade) . "\n";
            }

            rename($file->getPathname(), $oldBlade);
            echo "Renamed: " . $name . " to " . basename($oldBlade) . "\n";
        }
    }
}

$pagesDir = __DIR__ . '/resources/views/pages';
if (is_dir($pagesDir)) {
    // Windows command to remove directory structure safely over PHP exec
    $cmd = 'rmdir /s /q "' . str_replace('/', '\\', $pagesDir) . '"';
    exec($cmd);
    echo "Deleted legacy Folio pages folder.\n";
}

echo "All layout fixes completed.\n";
