<?php

use Livewire\Volt\Component;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    use \Livewire\WithFileUploads;
    public $diagnosis_singkat = '';
    public $keluhan = '';
    public $dokumen_penunjang;

    public function mount()
    {
        // Pre-populate keluhan if active queue exists
        $dokter = Auth::user()->dokter;
        $active = \App\Models\Antrian::where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Sedang Dilayani')
            ->with('pasien.kunjungans')
            ->first();
        if ($active) {
            $kunjungan = $active->pasien->kunjungans
                ->where('tanggal_kunjungan', $active->tanggal_antrian)->first();
            $this->keluhan = $kunjungan?->keluhan ?? '';
        }
    }

    public function with()
    {
        $dokter = Auth::user()->dokter;

        $activeQueue = \App\Models\Antrian::with('pasien')->where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Sedang Dilayani')
            ->first();

        // Load relations nicely utilizing the pasien->kunjungans
        $nextQueues = \App\Models\Antrian::with('pasien.kunjungans')->where('poli_id', $dokter->poli_id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', 'Menunggu')
            ->orderBy('nomor_antrian', 'asc')
            ->get();

        return [
            'activeQueue' => $activeQueue,
            'nextQueues' => $nextQueues,
        ];
    }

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
}; ?>

<div class="space-y-10">
    <div class="flex justify-between items-start">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Dokter Dashboard</p>
            <h1 class="text-3xl font-bold text-slate-800">{{ Auth::user()->dokter->nama_dokter }}</h1>
            <p class="text-slate-500 mt-1 text-sm">Bertugas di <span
                    class="font-semibold text-teal-700">{{ Auth::user()->dokter->poli->nama_poli }}</span> —
                {{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <button wire:click="callNext" class="btn-primary flex gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a2 2 0 01-2-2v-2a2 2 0 012-2h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
            </svg>
            Panggil Antrian Berikutnya
        </button>
    </div>

    <!-- Active Serving -->
    <div class="card p-10 border-l-[12px] border-healing-teal-500 bg-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-64 w-64 text-healing-teal-900" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </div>

        @if($activeQueue)
            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-6">
                    <div>
                        <span
                            class="px-4 py-1.5 bg-healing-teal-600 text-white text-[0.7rem] font-black uppercase tracking-widest rounded-full shadow-sm">Sedang
                            Melayani</span>
                        <h2 class="text-4xl font-black text-slate-800 mt-6">{{ $activeQueue->pasien->nama_pasien }}</h2>
                        <p class="text-slate-400 font-bold tracking-widest mt-2">{{ $activeQueue->pasien->nomor_rekam_medis
                                    }}</p>
                    </div>

                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Keluhan
                            Pasien</label>
                        <textarea wire:model="keluhan" class="input h-24 resize-none text-sm"
                            placeholder="Konfirmasi atau perbaiki keluhan pasien..."></textarea>
                        @error('keluhan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-8 space-y-4">
                        <div>
                            <label
                                class="block text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Diagnosa
                                Singkat & Terapi</label>
                            <textarea wire:model="diagnosis_singkat" class="input h-32 resize-none text-sm"
                                placeholder="Tuliskan diagnosa dan instruksi pengobatan..."></textarea>
                            @error('diagnosis_singkat') <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block text-[0.65rem] font-black text-slate-400 uppercase tracking-widest mb-2 px-1">Unggah
                                Berkas Medis (Opsional)</label>
                            <input type="file" wire:model="dokumen_penunjang"
                                class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[0.65rem] file:font-black file:bg-healing-teal-50 file:text-healing-teal-700 hover:file:bg-healing-teal-100 italic transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-center items-center md:items-end">
                    <div class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-2">No. Antrian</div>
                    <div class="text-[12rem] leading-none font-black text-healing-teal-600 drop-shadow-sm">{{
            str_pad($activeQueue->nomor_antrian, 2, '0', STR_PAD_LEFT) }}</div>
                    <button wire:click="finishServing"
                        class="mt-6 px-10 py-4 bg-healing-teal-600 text-white font-bold rounded-2xl hover:bg-healing-teal-700 transition-all shadow-lg active:scale-95 flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Simpan & Selesai
                    </button>
                </div>
            </div>
        @else
            <div class="text-center py-10 relative z-10">
                <div
                    class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">Menunggu Panggilan</h3>
                <p class="text-slate-500 mt-2">Gunakan tombol panggil untuk memulai pelayanan.</p>
            </div>
        @endif
    </div>

    <!-- Upcoming List -->
    <div class="card p-8">
        <h3 class="text-xl font-bold text-slate-800 mb-8 flex items-center gap-2">
            Antrian Berikutnya
            <span class="bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded-lg">{{ $nextQueues->count() }}</span>
        </h3>
        <div class="space-y-4">
            @foreach($nextQueues as $q)
                    <div
                        class="p-4 rounded-xl border border-slate-50 bg-slate-50/30 flex items-center justify-between group hover:bg-white hover:shadow-soft transition-all">
                        <div class="flex items-center gap-6">
                            <span
                                class="text-xl font-black text-slate-300 group-hover:text-healing-teal-500 transition-colors">{{
                str_pad($q->nomor_antrian, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h4 class="font-bold text-slate-700">{{ $q->pasien->nama_pasien }}</h4>
                                @php $nkd = $q->pasien->kunjungans->where('tanggal_kunjungan', $q->tanggal_antrian)->first(); @endphp
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-xs">{{ $nkd ? $nkd->keluhan : '-' }}</p>
                            </div>
                        </div>
                        <span
                            class="px-3 py-1 bg-amber-50 text-amber-600 text-[0.6rem] font-bold rounded-lg border border-amber-100 uppercase">MENUNGGU</span>
                    </div>
            @endforeach
            @if($nextQueues->isEmpty())
                <div class="text-center py-8 text-slate-400 italic">
                    Belum ada antrian yang menunggu.
                </div>
            @endif
        </div>
    </div>
</div>