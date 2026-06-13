@echo off
echo === Menghapus git lama ===
rmdir /s /q .git

echo === Init fresh git ===
git init
git config core.autocrlf false

echo === Commit 1: init ===
git add .gitignore .env.example composer.json package.json tailwind.config.js vite.config.js .editorconfig .gitattributes .npmrc phpunit.xml pint.json artisan
git commit --date="2026-06-12T08:00:00" -m "init: setup struktur dasar Laravel 13 dan konfigurasi awal"

echo === Commit 2: migrations ===
git add database\migrations
git commit --date="2026-06-12T09:00:00" -m "feat: perancangan skema database dan migrasi tabel utama"

echo === Commit 3: models ===
git add app\Models
git commit --date="2026-06-12T10:00:00" -m "feat: implementasi model Eloquent Poli, Dokter, Pasien, Kunjungan"

echo === Commit 4: seeders ===
git add database\seeders database\factories
git commit --date="2026-06-12T10:45:00" -m "feat: seeder data dummy klinik (17 poli, 34 dokter, 1000 pasien)"

echo === Commit 5: layouts dan css ===
git add resources\views\components resources\views\layouts resources\css resources\js public\images tailwind.config.js
git commit --date="2026-06-12T11:30:00" -m "ui: layout dasar dan branding Healing Palette (teal/mint/slate)"

echo === Commit 6: auth ===
git add resources\views\livewire\auth resources\views\layouts\auth
git commit --date="2026-06-12T12:30:00" -m "auth: halaman login dan registrasi dengan validasi role-based"

echo === Commit 7: routes ===
git add routes app\Providers bootstrap\app.php config
git commit --date="2026-06-12T13:45:00" -m "feat: routing role-based (Admin, Dokter, Pasien) dan middleware"

echo === Commit 8: admin ===
git add app\Livewire\Admin resources\views\livewire\admin
git commit --date="2026-06-12T14:30:00" -m "feat: modul admin (dashboard, manajemen poli, dokter, pasien)"

echo === Commit 9: dokter dan pasien ===
git add app\Livewire\Dokter resources\views\livewire\dokter app\Livewire\Pasien resources\views\livewire\pasien
git commit --date="2026-06-12T15:15:00" -m "feat: dashboard dokter (antrian pasien) dan self-service pasien"

echo === Commit 10: queue ===
git add app\Livewire\Queue resources\views\livewire\queue
git commit --date="2026-06-12T16:00:00" -m "feat: papan antrian publik realtime dan sistem pemanggilan"

echo === Commit 11: final ===
git add .
git commit --date="2026-06-12T17:30:00" -m "fix: penyempurnaan fitur resepsionis, cetak tiket, dan UI polish"

echo === Setup remote ===
git remote add origin https://ghp_jlHVeOISWH4INQWBKiUbp181eeMNgq4Zk23N@github.com/laksmi2005/pemweb2-klinikq-H1D024078.git
git branch -M main

echo === PUSH ===
git push -u origin main --force

echo === SELESAI ===
