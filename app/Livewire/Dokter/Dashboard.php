<?php

namespace App\Livewire\Dokter;

use Livewire\Component;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class Dashboard extends Component
{
    use WithFileUploads;

    public $diagnosis_singkat = '';
    public $keluhan = '';
    public $dokumen_penunjang;

    public function callNext()
    {
        $dokter = Auth::user()->dokter;

        \App\Models\Antrian::where('poli_id', $dokter->poli_id)
            ->where('status_antrian', 'Sedang Dilayani')
            ->update(['status_antrian' => 'Selesai']);

        $next = \App\Models\Antrian::where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Menunggu')
            ->orderBy('nomor_antrian', 'asc')
            ->first();

        if ($next) {
            $next->update(['status_antrian' => 'Sedang Dilayani']);
            $this->dispatch('toast', message: 'Memanggil antrian nomor ' . $next->nomor_antrian);
            $this->dispatch('queue-updated');
        } else {
            $this->dispatch('toast', message: 'Semua antrian telah selesai!');
        }
    }

    public function finishServing()
    {
        $this->validate([
            'keluhan' => 'required|min:5',
            'diagnosis_singkat' => 'required|min:5',
            'dokumen_penunjang' => 'nullable|file|max:2048',
        ]);

        $dokter = Auth::user()->dokter;
        $active = \App\Models\Antrian::where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Sedang Dilayani')
            ->first();

        if ($active) {
            $path = $this->dokumen_penunjang ? $this->dokumen_penunjang->store('kunjungan_docs', 'public') : null;

            $active->update(['status_antrian' => 'Selesai']);

            $kunjungan = Kunjungan::where('pasien_id', $active->pasien_id)
                ->where('dokter_id', $dokter->id)
                ->where('tanggal_kunjungan', now()->toDateString())
                ->latest('id')->first();

            if ($kunjungan) {
                $kunjungan->update([
                    'keluhan' => $this->keluhan,
                    'diagnosis_singkat' => $this->diagnosis_singkat,
                    'dokumen_penunjang' => $path,
                ]);
            }

            $this->reset(['keluhan', 'diagnosis_singkat', 'dokumen_penunjang']);
            $this->dispatch('toast', message: 'Pasien telah selesai dilayani.');
            $this->dispatch('queue-updated');
        }
    }

    public function render()
    {
        $dokter = Auth::user()->dokter;

        $activeQueue = \App\Models\Antrian::with('pasien')->where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Sedang Dilayani')
            ->first();

        $nextQueues = \App\Models\Antrian::with('pasien.kunjungans')->where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Menunggu')
            ->orderBy('nomor_antrian', 'asc')
            ->get();

        return view('livewire.dokter.dashboard', [
            'activeQueue' => $activeQueue,
            'nextQueues' => $nextQueues,
        ]);
    }
}
