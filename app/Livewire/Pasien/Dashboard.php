<?php

namespace App\Livewire\Pasien;

use Livewire\Component;
use App\Models\Kunjungan;
use App\Models\Poli;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $pasien = $user->pasien;

        $myQueue = \App\Models\Antrian::where('pasien_id', $pasien->id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', '!=', 'Selesai')
            ->first();

        $myKunjungan = null;
        if ($myQueue) {
            $myKunjungan = Kunjungan::where('pasien_id', $pasien->id)
                ->where('tanggal_kunjungan', now()->toDateString())
                ->first();
        }

        $estimation = 0;
        $waitingCount = 0;

        if ($myQueue) {
            $waitingCount = \App\Models\Antrian::where('poli_id', $myQueue->poli_id)
                ->where('tanggal_antrian', now()->toDateString())
                ->where('status_antrian', 'Menunggu')
                ->where('nomor_antrian', '<', $myQueue->nomor_antrian)
                ->count();

            $estimation = $waitingCount * 15;
        }

        $history = Kunjungan::with(['dokter'])
            ->where('pasien_id', $pasien->id)
            ->whereNotNull('diagnosis_singkat')
            ->latest('tanggal_kunjungan')
            ->take(5)
            ->get();

        return view('livewire.pasien.dashboard', [
            'pasien' => $pasien,
            'myQueue' => $myQueue,
            'waitingBefore' => $waitingCount,
            'estimation' => $estimation,
            'history' => $history,
        ]);
    }
}
