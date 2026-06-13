<?php
echo "=== GIT LOG ===\n";
echo shell_exec("git log -n 12 --oneline 2>&1");
echo "\n=== DATABASE ===\n";
echo shell_exec("dir database\\database.sqlite 2>&1");
echo "\n=== REMOTES ===\n";
echo shell_exec("git remote -v 2>&1");
echo "\n=== USERS COUNT ===\n";
echo shell_exec("php artisan tinker --execute=\"echo App\Models\User::count();\" 2>&1");
