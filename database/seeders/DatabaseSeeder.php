<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Kunjungan;
use App\Models\Antrian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');
        $passwordHash = Hash::make('password');
        $adminPasswordHash = Hash::make('admin123');

        // 1. Comprehensive Medical Departments (17 Polises)
        $polisData = [
            ['nama_poli' => 'Poli Umum', 'kode_poli' => 'UMM', 'title' => 'dr. ', 'spec' => ''],
            ['nama_poli' => 'Poli Gigi', 'kode_poli' => 'GGI', 'title' => 'drg. ', 'spec' => ''],
            ['nama_poli' => 'Poli Anak', 'kode_poli' => 'ANK', 'title' => 'dr. ', 'spec' => ', Sp.A'],
            ['nama_poli' => 'Poli Penyakit Dalam', 'kode_poli' => 'INT', 'title' => 'dr. ', 'spec' => ', Sp.PD'],
            ['nama_poli' => 'Poli Mata', 'kode_poli' => 'MAT', 'title' => 'dr. ', 'spec' => ', Sp.M'],
            ['nama_poli' => 'Poli Jantung & Pembuluh Darah', 'kode_poli' => 'JNT', 'title' => 'dr. ', 'spec' => ', Sp.JP'],
            ['nama_poli' => 'Poli Saraf / Neurologi', 'kode_poli' => 'SRF', 'title' => 'dr. ', 'spec' => ', Sp.S'],
            ['nama_poli' => 'Poli Kandungan & Kebidanan (OBGYN)', 'kode_poli' => 'KND', 'title' => 'dr. ', 'spec' => ', Sp.OG'],
            ['nama_poli' => 'Poli THT-KL', 'kode_poli' => 'THT', 'title' => 'dr. ', 'spec' => ', Sp.THT'],
            ['nama_poli' => 'Poli Kulit & Kelamin', 'kode_poli' => 'KLT', 'title' => 'dr. ', 'spec' => ', Sp.KK'],
            ['nama_poli' => 'Poli Kedokteran Jiwa (Psikiatri)', 'kode_poli' => 'JWA', 'title' => 'dr. ', 'spec' => ', Sp.KJ'],
            ['nama_poli' => 'Poli Bedah Orthopedi', 'kode_poli' => 'ORT', 'title' => 'dr. ', 'spec' => ', Sp.OT'],
            ['nama_poli' => 'Poli Paru & Pernapasan', 'kode_poli' => 'PRU', 'title' => 'dr. ', 'spec' => ', Sp.P'],
            ['nama_poli' => 'Poli Bedah Umum', 'kode_poli' => 'BDH', 'title' => 'dr. ', 'spec' => ', Sp.B'],
            ['nama_poli' => 'Poli Radiologi', 'kode_poli' => 'RAD', 'title' => 'dr. ', 'spec' => ', Sp.Rad'],
            ['nama_poli' => 'Poli Rehabilitasi Medik', 'kode_poli' => 'REH', 'title' => 'dr. ', 'spec' => ', Sp.KFR'],
            ['nama_poli' => 'Poli Urologi', 'kode_poli' => 'URL', 'title' => 'dr. ', 'spec' => ', Sp.U'],
        ];

        foreach ($polisData as $p) {
            Poli::create([
                'nama_poli' => $p['nama_poli'],
                'kode_poli' => $p['kode_poli'],
                'deskripsi' => "Layanan khusus {$p['nama_poli']}.",
            ]);
        }

        // 2. Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@klinikq.com',
            'password' => $adminPasswordHash,
            'role' => 'Admin',
        ]);

        // 3. Create Dokters (2 per Poli = 34 Doctors)
        $poliEntities = Poli::all();
        foreach ($polisData as $pData) {
            $poliModel = $poliEntities->where('kode_poli', $pData['kode_poli'])->first();

            for ($i = 1; $i <= 2; $i++) {
                $name = $faker->name();
                $fullName = $pData['title'] . $name . $pData['spec'];
                $cleanName = strtolower(str_replace([' ', '.'], '', $name));
                $email = "{$cleanName}@klinikq.com";

                $user = User::create([
                    'name' => $fullName,
                    'email' => $email,
                    'password' => $passwordHash,
                    'role' => 'Dokter',
                ]);

                Dokter::create([
                    'user_id' => $user->id,
                    'poli_id' => $poliModel->id,
                    'nama_dokter' => $fullName,
                    'npa_idi' => 'IDI-' . $faker->unique()->numerify('#####'),
                ]);
            }
        }

        // 4. Create Pasiens (200 Patients)
        for ($i = 1; $i <= 200; $i++) {
            $name = $faker->name();
            $cleanName = strtolower(str_replace([' ', '.'], '', $name));
            $email = "{$cleanName}{$i}@gmail.com";

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash,
                'role' => 'Pasien',
            ]);

            Pasien::create([
                'user_id' => $user->id,
                'nomor_rekam_medis' => 'RM-' . date('Ymd') . str_pad($i, 5, '0', STR_PAD_LEFT),
                'nama_pasien' => $name,
                'tanggal_lahir' => $faker->dateTimeBetween('-70 years', '-1 years')->format('Y-m-d'),
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
            ]);
        }

        // 5. Create Volume Historical Kunjungans (Last 90 days - 2000 records)
        $allPasiens = Pasien::all();
        $allDokters = Dokter::all();
        $complaints = [
            'Nyeri dada tajam menjalar ke pundak',
            'Sesak napas saat beraktivitas',
            'Sakit kepala hebat bagian belakang',
            'Kontrol kehamilan bulanan',
            'Anak demam dan nafsu makan turun',
            'Nyeri pinggang kronis',
            'Mata sering berair dan merah',
            'Pemeriksaan rutin pasca operasi',
            'Gatal-gatal alergi makanan',
            'Demam tinggi 4 hari tipes',
            'Kelelahan ekstrem dan pucat',
            'Nyeri sendi lutut saat berjalan',
            'Sakit gigi berlubang',
            'Telinga berdenging sebelah kanan',
            'Batuk darah berulang',
            'Benjolan di leher tidak nyeri',
            'Luka sulit sembuh pada kaki',
            'Sulit tidur dan cemas berlebihan'
        ];

        // 5. Create Realistic Historical Volume (Last 30-40 days)
        // We want about 15-20 visits per day to make charts look "busy"
        for ($i = 0; $i < 650; $i++) {
            $pasien = $allPasiens->random();
            $dokter = $allDokters->random();
            // Random date in the last 40 days, but more weight on the last 14 days
            $daysAgo = rand(0, 40);
            if (rand(1, 10) > 7)
                $daysAgo = rand(0, 7); // Weight towards recent days

            $date = Carbon::now()->subDays($daysAgo);

            Kunjungan::create([
                'pasien_id' => $pasien->id,
                'dokter_id' => $dokter->id,
                'poli_id' => $dokter->poli_id,
                'keluhan' => $faker->randomElement($complaints),
                'diagnosis_singkat' => $faker->optional(0.8)->sentence(rand(3, 8)),
                'tanggal_kunjungan' => $date->toDateString(),
            ]);
        }

        // 6. Current Queue (Today)
        // 6. Current Queue (Today's Simulation)
        // Simulate a busy morning with 45 active/waiting queues
        foreach ($allPasiens->shuffle()->take(45) as $index => $pasien) {
            $dokter = $allDokters->random();

            Antrian::create([
                'pasien_id' => $pasien->id,
                'poli_id' => $dokter->poli_id,
                'nomor_rekam_medis' => $pasien->nomor_rekam_medis,
                'nomor_antrian' => $index + 1,
                // First 5 are 'Selesai', next 2 are 'Dipanggil', rest are 'Menunggu'
                'status_antrian' => $index < 5 ? 'Selesai' : ($index < 7 ? 'Sedang Dilayani' : 'Menunggu'),
                'tanggal_antrian' => now()->toDateString(),
            ]);

            // For finished/serving ones, create the Kunjungan record
            if ($index < 7) {
                Kunjungan::create([
                    'pasien_id' => $pasien->id,
                    'dokter_id' => $dokter->id,
                    'poli_id' => $dokter->poli_id,
                    'keluhan' => $faker->randomElement($complaints),
                    'diagnosis_singkat' => $index < 5 ? $faker->sentence(5) : null,
                    'tanggal_kunjungan' => now()->toDateString(),
                ]);
            }
        }
    }
}
