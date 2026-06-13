<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;

class AntrianIndex extends Component
{
    public $step = 1;
    public $selectedPoli = null;
    public $selectedDokter = null;
    public $keluhan = '';

    public function selectPoli($id)
    {
        $this->selectedPoli = $id;
        $this->step = 2;
    }

    public function selectDokter($id)
    {
        $this->selectedDokter = $id;
        $this->step = 3;
    }

    public function submit()
    {
        $this->validate([
            'keluhan' => 'required|min:10',
        ]);

        $lastQueue = \App\Models\Antrian::where('poli_id', $this->selectedPoli)
            ->where('tanggal_antrian', now()->toDateString())
            ->max('nomor_antrian') ?? 0;

        \App\Models\Antrian::create([
            'pasien_id' => Auth::user()->pasien->id,
            'poli_id' => $this->selectedPoli,
            'nomor_antrian' => $lastQueue + 1,
            'status_antrian' => 'Menunggu',
            'tanggal_antrian' => now()->toDateString(),
        ]);

        Kunjungan::create([
            'pasien_id' => Auth::user()->pasien->id,
            'dokter_id' => $this->selectedDokter,
            'keluhan' => $this->keluhan,
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        return redirect()->route('pasien.dashboard');
    }

    public function render()
    {
        return view('livewire.pasien.antrian-index', [
            'polis' => Poli::all(),
            'dokters' => $this->selectedPoli ? Dokter::where('poli_id', $this->selectedPoli)->get() : [],
        ]);
    }
}
