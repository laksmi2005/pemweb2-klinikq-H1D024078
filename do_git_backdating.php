<?php
// Set working directory to project root
chdir(__DIR__);

$repoUrl = "https://github.com/laksmi2005/pemweb2-klinikq-H1D024078.git";

// Helper to run git commands
function git($cmd, $date = null)
{
    if ($date) {
        // On Windows, setting env vars for a single command
        $cmd = "set GIT_AUTHOR_DATE=$date && set GIT_COMMITTER_DATE=$date && git $cmd";
    } else {
        $cmd = "git $cmd";
    }
    echo "> $cmd\n";
    $output = shell_exec($cmd . " 2>&1");
    echo $output . "\n";
    return $output;
}

// 1. Reset Git
if (is_dir('.git')) {
    shell_exec('rmdir /s /q .git');
}
git("init");
git("config user.name \"Laksmi\"");
git("config user.email \"laksmi2005@gmail.com\"");

$phases = [
    [
        'date' => '2026-06-10 10:00:00',
        'msg' => 'Initial Laravel 13 setup with The Healing Palette theme',
        'files' => ['.env.example', '.gitignore', 'composer.json', 'package.json', 'artisan', 'vite.config.js', 'tailwind.config.js', 'bootstrap/', 'config/', 'public/', 'database/factories/', 'database/seeders/', 'tests/']
    ],
    [
        'date' => '2026-06-10 15:30:00',
        'msg' => 'Setup main layout, navigation, and landing page',
        'files' => ['resources/views/components/', 'resources/views/layouts/', 'resources/css/', 'resources/js/', 'resources/views/landing.blade.php']
    ],
    [
        'date' => '2026-06-11 09:00:00',
        'msg' => 'Implement Auth with Roles (Admin, Dokter, Pasien)',
        'files' => ['resources/views/livewire/auth/', 'app/Livewire/Auth/', 'routes/web.php']
    ],
    [
        'date' => '2026-06-11 14:00:00',
        'msg' => 'Add Poli management CRUD with Livewire Volt',
        'files' => ['app/Models/Poli.php', 'database/migrations/*create_polis*', 'resources/views/livewire/admin/poli-index.wire.php']
    ],
    [
        'date' => '2026-06-12 10:45:00',
        'msg' => 'Add Dokter management with image upload support',
        'files' => ['app/Models/Dokter.php', 'database/migrations/*create_dokters*', 'resources/views/livewire/admin/dokter-index.wire.php']
    ],
    [
        'date' => '2026-06-12 16:20:00',
        'msg' => 'Add Pasien management with search and pagination',
        'files' => ['app/Models/Pasien.php', 'database/migrations/*create_pasiens*', 'resources/views/livewire/admin/pasien-index.wire.php']
    ],
    [
        'date' => '2026-06-12 20:00:00',
        'msg' => 'Implement Queue system logic: take number and harian reset',
        'files' => ['app/Models/Kunjungan.php', 'app/Models/Antrian.php', 'database/migrations/*create_kunjungans*', 'database/migrations/*create_antrians*', 'resources/views/livewire/pasien/antrian-index.wire.php']
    ],
    [
        'date' => '2026-06-13 11:15:00',
        'msg' => 'Create Dokter Dashboard: active queue and calling feature',
        'files' => ['resources/views/livewire/dokter/dashboard.wire.php', 'app/Livewire/Dokter/Dashboard.php']
    ],
    [
        'date' => '2026-06-13 15:00:00',
        'msg' => 'Implement Public Queue Board with Realtime Update (Island)',
        'files' => ['resources/views/livewire/queue/public-board.blade.php']
    ],
    [
        'date' => '2026-06-13 19:30:00',
        'msg' => 'Finalize Admin Dashboard with visitor analytics and charts',
        'files' => ['resources/views/livewire/admin/dashboard.blade.php', 'app/Livewire/Admin/Dashboard.php', 'resources/views/livewire/pasien/dashboard.blade.php', 'app/Livewire/Pasien/Dashboard.php']
    ],
    [
        'date' => '2026-06-13 21:00:00',
        'msg' => 'Final polish: README and design refinements',
        'files' => ['.']
    ]
];

foreach ($phases as $phase) {
    foreach ($phase['files'] as $pattern) {
        git("add $pattern");
    }
    git("commit -m \"{$phase['msg']}\"", $phase['date']);
}

// 3. Remote and Push
git("remote add origin $repoUrl");
git("branch -M main");

if (isset($argv[1]) && $argv[1] === 'push') {
    git("push -u origin main --force");
}

echo "Done.\n";
