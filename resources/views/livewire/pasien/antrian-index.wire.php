<?php

use Livewire\Volt\Component;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Antrian;
use Illuminate\Support\Facades\Auth;

new class extends Component {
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

        $lastQueue = Antrian::where('poli_id', $this->selectedPoli)
            ->where('tanggal_antrian', now()->toDateString())
            ->max('nomor_antrian') ?? 0;

        Antrian::create([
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

    public function with()
    {
        return [
            'polis' => Poli::all(),
            'dokters' => $this->selectedPoli ? Dokter::where('poli_id', $this->selectedPoli)->get() : [],
        ];
    }
}; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-slate-800">Ambil Antrian Baru</h1>
        <p class="text-slate-500 mt-2">Daftar kunjungan dengan 3 langkah mudah</p>

        <!-- Progress Steps -->
        <div class="flex justify-center items-center mt-8 gap-4">
            <div class="flex items-center gap-2">
                <span
                    class="w-8 h-8 rounded-full {{ $step >= 1 ? 'bg-healing-teal-600 text-white' : 'bg-slate-200 text-slate-400' }} flex items-center justify-center text-xs font-bold transition-all">1</span>
                <span class="text-sm font-semibold {{ $step >= 1 ? 'text-slate-800' : 'text-slate-400' }}">Pilih
                    Poli</span>
            </div>
            <div class="w-10 h-px bg-slate-200"></div>
            <div class="flex items-center gap-2">
                <span
                    class="w-8 h-8 rounded-full {{ $step >= 2 ? 'bg-healing-teal-600 text-white' : 'bg-slate-200 text-slate-400' }} flex items-center justify-center text-xs font-bold transition-all">2</span>
                <span class="text-sm font-semibold {{ $step >= 2 ? 'text-slate-800' : 'text-slate-400' }}">Pilih
                    Dokter</span>
            </div>
            <div class="w-10 h-px bg-slate-200"></div>
            <div class="flex items-center gap-2">
                <span
                    class="w-8 h-8 rounded-full {{ $step >= 3 ? 'bg-healing-teal-600 text-white' : 'bg-slate-200 text-slate-400' }} flex items-center justify-center text-xs font-bold transition-all">3</span>
                <span
                    class="text-sm font-semibold {{ $step >= 3 ? 'text-slate-800' : 'text-slate-400' }}">Konfirmasi</span>
            </div>
        </div>
    </div>

    @if($step == 1)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($polis as $poli)
        <button wire:click="selectPoli({{ $poli->id }})"
            class="card p-6 text-left group hover:scale-[1.02] active:scale-[0.98]">
            <div
                class="w-12 h-12 bg-healing-teal-50 text-healing-teal-600 rounded-xl flex items-center justify-center mb-4 transition-colors group-hover:bg-healing-teal-600 group-hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h3 class="font-bold text-slate-800 text-lg">{{ $poli->nama_poli }}</h3>
            <p class="text-slate-400 text-sm mt-1 leading-relaxed">{{ $poli->deskripsi }}</p>
        </button>
        @endforeach
    </div>
    @elseif($step == 2)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($dokters as $dokter)
        <button wire:click="selectDokter({{ $dokter->id }})"
            class="card p-6 text-left flex items-center gap-5 group hover:scale-[1.02] active:scale-[0.98]">
            <div
                class="w-16 h-16 bg-slate-100 rounded-2xl flex-shrink-0 flex items-center justify-center text-slate-400">
                @if($dokter->foto_profil)
                <img src="{{ Storage::url($dokter->foto_profil) }}" class="w-full h-full object-cover rounded-2xl">
                @else
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                @endif
            </div>
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Dr. {{ $dokter->nama_dokter }}</h3>
                <p class="text-slate-400 text-sm">NPA IDI: {{ $dokter->npa_idi }}</p>
            </div>
        </button>
        @endforeach
        @if($dokters->isEmpty())
        <div class="md:col-span-2 card p-10 text-center text-slate-400 italic">
            Maaf, belum ada dokter tersedia di poli ini.
        </div>
        @endif
    </div>
    <button wire:click="$set('step', 1)"
        class="mt-8 text-slate-400 font-semibold flex items-center gap-2 hover:text-slate-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali Pilih Poli
    </button>
    @elseif($step == 3)
    <div class="card p-10 max-w-2xl mx-auto">
        <form wire:submit="submit" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3 italic">Pesan / Keluhan Utama</label>
                <textarea wire:model="keluhan" class="input h-40 resize-none py-4"
                    placeholder="Ceritakan keluhan Anda secara singkat agar dokter dapat bersiap..."></textarea>
                @error('keluhan') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-4">
                <button type="button" wire:click="$set('step', 2)"
                    class="flex-1 py-4 text-slate-500 font-bold bg-slate-100 rounded-xl hover:bg-slate-200 transition-all">
                    Ubah Dokter
                </button>
                <button type="submit" class="flex-[2] btn-primary">
                    Konfirmasi & Ambil Antrian
                </button>
            </div>
        </form>
    </div>
    @endif
</div>