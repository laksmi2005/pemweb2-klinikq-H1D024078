<?php
echo "Starting migration and seeding...\n";
$output = shell_exec('php artisan migrate:fresh --seed 2>&1');
echo $output;
echo "\nDone.\n";
