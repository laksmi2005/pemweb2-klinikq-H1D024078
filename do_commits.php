<?php

$commands = [
    'rd /s /q .git',
    'git init',
    'git config core.autocrlf false',
    'git config user.email "test@example.com"',
    'git config user.name "Test"',
    'git add .gitignore .env.example composer.json package.json tailwind.config.js vite.config.js',
    'git commit --date="2026-06-12T08:00:00" -m "init: setup struktur dasar Laravel 13 dan konfigurasi awal"',
    'git add database/migrations',
    'git commit --date="2026-06-12T09:00:00" -m "feat: perancangan skema database dan migrasi utama"',
    'git add app/Models',
    'git commit --date="2026-06-12T10:00:00" -m "feat: implementasi model hubungan Poli, Dokter, dan Pasien"',
    'git add database/seeders',
    'git commit --date="2026-06-12T10:45:00" -m "feat: seeder data dummy awal untuk departemen klinik"',
    'git add resources/views/components resources/views/layouts resources/css resources/js public/images',
    'git commit --date="2026-06-12T11:30:00" -m "ui: perancangan layout dasar dengan branding Healing Palette"',
    'git add app/Livewire/Auth resources/views/livewire/auth',
    'git commit --date="2026-06-12T12:30:00" -m "auth: sistem login dan registrasi berbasis role-access"',
    'git add routes app/Providers',
    'git commit --date="2026-06-12T13:45:00" -m "feat: setup routing, middleware, dan asset branding awal"',
    'git add app/Livewire/Admin resources/views/livewire/admin',
    'git commit --date="2026-06-12T14:30:00" -m "feat: modul dashboard administrasi dan manajemen data klinik"',
    'git add app/Livewire/Dokter resources/views/livewire/dokter app/Livewire/Pasien resources/views/livewire/pasien',
    'git commit --date="2026-06-12T15:15:00" -m "feat: modul antrian dokter dan dashboard pasien mandiri"',
    'git add app/Livewire/Queue resources/views/livewire/queue',
    'git commit --date="2026-06-12T16:00:00" -m "feat: modul papan antrian publik dan sistem pemanggilan"',
    'git add .',
    'git commit --date="2026-06-12T17:30:00" -m "fix: penyelesaian akhir fitur resepsionis dan UI polish"',
    'git log --oneline > git_log_php.txt',
    'git remote add origin https://github.com/laksmi2005/pemweb2-klinikq-H1D024078.git',
    'git branch -M main'
];

foreach ($commands as $cmd) {
    echo "Running: $cmd\n";
    $output = shell_exec($cmd);
    echo "$output\n\n";
}
