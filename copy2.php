<?php
$files = glob(__DIR__ . '/resources/views/livewire/*/*.wire.php');
if (empty($files)) {
    echo "No .wire.php files found.\n";
}
foreach ($files as $w) {
    clearstatcache();
    $b = str_replace('.wire.php', '.blade.php', $w);

    // Attempt to remove Read-Only flag in Windows (if any)
    if (file_exists($b)) {
        chmod($b, 0777);
        @unlink($b);
    }

    // Write new content
    $content = file_get_contents($w);
    $res = file_put_contents($b, $content);

    if ($res !== false) {
        echo "SUCCESS: Wrote $b (" . filesize($b) . " bytes)\n";
    } else {
        echo "FAIL: Could not write $b\n";
    }
}
