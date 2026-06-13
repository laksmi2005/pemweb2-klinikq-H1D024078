# KlinikQ — Sistem Antrian & Kunjungan Klinik Modern

> Platform tata kelola antrian pasien digital berbasis **Laravel 13** + **Livewire 4 (Volt)** + **TailwindCSS**.  
> Desain: *The Healing Palette* — Teal, Mint, Slate Gray.

---

## 🚀 Fitur Utama

| Fitur | Keterangan |
|-------|-----------|
| **Auth Berbasis Role** | Login/Register pasien, dokter, admin. Middleware proteksi halaman. |
| **CRUD Reaktif** | Kelola Poli, Dokter, Pasien via Livewire Volt (tanpa reload). |
| **Papan Antrian Live** | Livewire Island + Event Dispatch (`queue-updated`) — update realtime. |
| **Ambil Antrian** | Auto-increment harian per poli. Pasien ambil nomor dari dashboard. |
| **Pemanggilan Antrian** | Dokter ubah status → event dispatch → papan publik update otomatis. |
| **Upload Foto Dokter** | `WithFileUploads`, validasi tipe `image`, maks 2 MB. |
| **Estimasi Waktu Tunggu** | Hitung antrian sebelum pasien × 15 menit, tampilkan progress bar. |
| **Cetak Nomor Antrian** | Print-friendly dengan `@media print` — sidebar & nav hilang. |
| **Grafik Tren Kunjungan** | Bar chart Tailwind-only di dashboard admin. |
| **Toast Notification** | AlpineJS toast animasi untuk setiap operasi CRUD. |
| **Pencarian & Pagination** | Filter realtime + pagination 10 per halaman di semua daftar. |

---

## 🗄️ Skema Database

```
users        — id, name, email, password, role (Admin|Dokter|Pasien)
polis        — id, nama_poli, kode_poli, deskripsi
dokters      — id, user_id, poli_id, nama_dokter, npa_idi, foto_profil
pasiens      — id, user_id, nomor_rekam_medis, nama_pasien, tanggal_lahir, jenis_kelamin
kunjungans   — id, pasien_id, dokter_id, poli_id, nomor_antrian, status_antrian,
               keluhan, diagnosis_singkat, tanggal_kunjungan
```

**Relasi:**  
`Dokter` → `BelongsTo Poli`, `BelongsTo User`  
`Pasien` → `BelongsTo User`  
`Kunjungan` → `BelongsTo Pasien`, `BelongsTo Dokter`, `BelongsTo Poli`

---

## ⚙️ Kebutuhan Sistem

- PHP ≥ 8.2
- Composer ≥ 2
- Node.js ≥ 18 + npm
- MySQL/MariaDB
- Laravel 13 + Livewire 4 (Volt)

---

## 📦 Panduan Instalasi

```bash
# 1. Clone repo
git clone <repo-url> klinikq
cd klinikq

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JS
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Sesuaikan konfigurasi DB di .env
# DB_DATABASE=klinikq
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Buat storage link untuk upload foto
php artisan storage:link

# 8. Jalankan migration & seed data dummy
php artisan migrate:fresh --seed

# 9. Compile assets
npm run dev

# 10. Jalankan server
php artisan serve
# atau akses via Laragon/Herd: http://klinikq.test
```

---

## 🔐 Akun Demo (Setelah Seeding)

| Role    | Email                    | Password   |
|---------|--------------------------|------------|
| Admin   | admin@klinikq.com        | `admin123` |
| Dokter  | dokter1@klinikq.com      | `password` |
| Dokter  | dokter2@klinikq.com      | `password` |
| Pasien  | pasien1@gmail.com        | `password` |
| Pasien  | pasien2@gmail.com        | `password` |

---

## 🔑 Hak Akses Per Role

| Halaman | Admin | Dokter | Pasien |
|---------|-------|--------|--------|
| Dashboard Admin (statistik, grafik) | ✅ | ❌ | ❌ |
| CRUD Poli / Dokter / Pasien | ✅ | ❌ | ❌ |
| Dashboard Dokter (antrian, status) | ❌ | ✅ | ❌ |
| Dashboard Pasien (antrian aktif, estimasi) | ❌ | ❌ | ✅ |
| Ambil Nomor Antrian | ❌ | ❌ | ✅ |
| Papan Antrian Publik (`/antrian-publik`) | ✅ | ✅ | ✅ |

---

## 📂 Struktur Komponen Livewire Volt

```
resources/views/livewire/
├── auth/
│   ├── login.blade.php         — Form login (single-file Volt)
│   ├── register.blade.php      — Form register
│   └── logout.blade.php        — Tombol logout
├── admin/
│   ├── dashboard.blade.php     — Statistik + grafik tren
│   ├── poli-index.wire.php     — CRUD Poli
│   ├── dokter-index.wire.php   — CRUD Dokter + upload foto
│   └── pasien-index.wire.php   — CRUD Pasien + search + paginasi
├── dokter/
│   └── dashboard.wire.php      — Antrian aktif + ubah status (dispatch)
├── pasien/
│   ├── dashboard.blade.php     — Nomor antrian + estimasi + cetak
│   └── antrian-index.wire.php  — Ambil nomor antrian
└── queue/
    └── public-board.blade.php  — Papan publik Island + filter poli
```

---

## 🌟 Fitur Livewire 4 yang Digunakan

- **Single-file component (.wire.php / .blade.php)** — semua komponen utama
- **Island** — `queue/public-board` ter-update independen tanpa reload halaman
- **wire:model.live** — validasi realtime di semua form CRUD
- **Event Dispatch** — dokter dispatch `queue-updated` → papan antrian refresh
- **WithFileUploads** — upload foto profil dokter

---

## 🎨 Design System — The Healing Palette

```
Teal-600   #0d9488  — Aksen utama, tombol, badge
Teal-50    #f0fdfa  — Background kartu tipis
Emerald-500 #10b981 — Indikator selesai / progress bar
Slate-800  #1e293b  — Teks utama, navbar dark card
Slate-50   #f8fafc  — Background halaman
White      #ffffff  — Card surface
```

Font: **Outfit** (display / heading) + **Inter** (body)

---

*© 2025 KlinikQ. Tugas Pemrograman Web 2 — Paket 8.*
