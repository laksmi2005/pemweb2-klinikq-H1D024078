<?php
$d = __DIR__ . '/resources/views/livewire/';
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d)) as $f) {
    if (str_ends_with($f->getFilename(), '.php')) {
        $c = file_get_contents($f->getPathname());
        $c = preg_replace('/(?<!healing-)teal-(\d{2,3})/', 'healing-teal-$1', $c);
        $c = preg_replace('/(?<!healing-)emerald-(\d{2,3})/', 'healing-mint-$1', $c);
        $c = preg_replace('/(?<!healing-)mint-(\d{2,3})/', 'healing-mint-$1', $c);
        file_put_contents($f->getPathname(), $c);
        echo "Updated: " . $f->getFilename() . "\n";
    }
}
echo "Done!\n";
