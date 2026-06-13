<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Poli;
use App\Models\Kunjungan;
use App\Models\Dokter;
use App\Models\Pasien;

class Dashboard extends Component
{
    public $stats = [];
    public $colorMap = [];
    public $topPoli = [];
    public $totalKunjungan = 0;
    public $labelsPoli = [];
    public $dataPoli = [];
    public $labelsDokter = [];
    public $dataDokter = [];

    public function mount()
    {
        $this->totalKunjungan = Kunjungan::count();
        $antriHari = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();

        $trends = Poli::withCount('kunjungans')->get()->map(function ($poli) {
            $total = Kunjungan::count();
            return [
                'name' => $poli->nama_poli,
                'kode' => $poli->kode_poli,
                'count' => $poli->kunjungans_count,
                'percentage' => $total > 0 ? round(($poli->kunjungans_count / $total) * 100) : 0,
            ];
        })->sortByDesc('count')->values();

        $perDokterRaw = Dokter::withCount('kunjungans')->orderByDesc('kunjungans_count')->take(8)->get();

        $this->labelsPoli = $trends->pluck('name')->toArray();
        $this->dataPoli = $trends->pluck('count')->toArray();
        $this->labelsDokter = $perDokterRaw->pluck('nama_dokter')->toArray();
        $this->dataDokter = $perDokterRaw->pluck('kunjungans_count')->toArray();

        $this->stats = [
            ['label' => 'Total Kunjungan', 'value' => $this->totalKunjungan, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'teal', 'sub' => 'Semua waktu'],
            ['label' => 'Hari Ini', 'value' => $antriHari, 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0', 'color' => 'blue', 'sub' => 'Kunjungan aktif'],
            ['label' => 'Total Pasien', 'value' => $totalPasien, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0', 'color' => 'indigo', 'sub' => 'Terdaftar'],
            ['label' => 'Tenaga Medis', 'value' => $totalDokter, 'icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0M19 9a7 7 0 11-14 0 7 7 0 0114 0', 'color' => 'emerald', 'sub' => 'Dokter aktif'],
        ];

        $this->colorMap = [
            'teal' => 'bg-teal-50 text-teal-600',
            'blue' => 'bg-blue-50 text-blue-600',
            'indigo' => 'bg-indigo-50 text-indigo-600',
            'emerald' => 'bg-emerald-50 text-emerald-600',
        ];

        $this->topPoli = Poli::withCount('kunjungans')->orderByDesc('kunjungans_count')->take(4)->get();
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
