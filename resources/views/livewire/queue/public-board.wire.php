<?php

use Livewire\Volt\Component;
use App\Models\Poli;
use App\Models\Antrian;

new class extends Component {
    public $search = '';
    public $selectedPoli = '';

    public function with()
    {
        $query = Antrian::with(['pasien', 'poli'])
            ->where('tanggal_antrian', now()->toDateString())
            ->latest();

        if ($this->selectedPoli) {
            $query->where('poli_id', $this->selectedPoli);
        }

        if ($this->search) {
            $query->whereHas('pasien', function ($q) {
                $q->where('nama_pasien', 'like', '%' . $this->search . '%');
            });
        }

        return [
            'antrians' => $query->get(),
            'polis' => Poli::all(),
            'stats' => [
                'menunggu' => Antrian::where('status_antrian', 'Menunggu')->where('tanggal_antrian', now()->toDateString())->count(),
                'dilayani' => Antrian::where('status_antrian', 'Sedang Dilayani')->where('tanggal_antrian', now()->toDateString())->count(),
                'selesai' => Antrian::where('status_antrian', 'Selesai')->where('tanggal_antrian', now()->toDateString())->count(),
            ]
        ];
    }

    #[\Livewire\Attributes\On('queue-updated')]
    public function refreshQueue()
    {
        // Automatically refreshed by Livewire on event
    }
}; ?>

<div wire:poll.3s class="space-y-10 animate-[fadeIn_0.5s_ease-out]">
    <div class="text-center md:text-left mb-6">
        <h2 class="text-4xl font-extrabold text-slate-800 tracking-tight">Papan Antrian Live</h2>
        <p class="text-slate-500 mt-2 font-medium">Status kunjungan real-time terpusat KlinikQ</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div
            class="bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-32 h-32 bg-amber-100/50 rounded-full blur-3xl group-hover:bg-amber-200/50 transition-colors">
            </div>
            <h3
                class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span> Menunggu
            </h3>
            <p class="text-6xl font-black text-slate-800 mt-4 relative z-10 tracking-tight">{{ $stats['menunggu'] }}</p>
        </div>
        <div
            class="bg-gradient-to-br from-healing-teal-500 to-healing-teal-700 p-8 rounded-[2rem] shadow-[0_8px_30px_rgba(63,156,156,0.3)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300 text-white">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-3xl mix-blend-screen"></div>
            <h3
                class="text-healing-teal-100 text-[0.7rem] font-bold uppercase tracking-widest relative z-10 flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                </span>
                Sedang Dilayani
            </h3>
            <p class="text-6xl font-black text-white mt-4 relative z-10 tracking-tight drop-shadow-md">{{
                $stats['dilayani'] }}</p>
        </div>
        <div
            class="bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-32 h-32 bg-healing-mint-100/50 rounded-full blur-3xl group-hover:bg-healing-mint-200/50 transition-colors">
            </div>
            <h3
                class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-healing-mint-500"></span> Selesai
            </h3>
            <p class="text-6xl font-black text-slate-800 mt-4 relative z-10 tracking-tight">{{ $stats['selesai'] }}</p>
        </div>
    </div>

    <div
        class="bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
            <div class="flex flex-wrap gap-2 w-full lg:w-1/3">
                <select wire:model.live="selectedPoli"
                    class="w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 outline-none text-slate-700 font-bold shadow-sm transition-all appearance-none cursor-pointer">
                    <option value="">Semua Poli</option>
                    @foreach($polis as $poli)
                    <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-auto mt-4 md:mt-0">
                <input type="text" wire:model.live="search"
                    class="w-full md:w-64 px-5 py-3 bg-white border border-slate-200 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium shadow-sm"
                    placeholder="Cari nama pasien...">
            </div>
        </div>

        <div class="overflow-x-auto rounded-3xl border border-slate-100/60 bg-white/40">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 backdrop-blur-sm border-b border-slate-100/80">
                        <th class="px-8 py-5 font-bold text-slate-400 text-xs uppercase tracking-widest w-24">Urutan
                        </th>
                        <th class="px-8 py-5 font-bold text-slate-400 text-xs uppercase tracking-widest">Informasi
                            Pasien</th>
                        <th class="px-8 py-5 font-bold text-slate-400 text-xs uppercase tracking-widest">Ruang & Dokter
                        </th>
                        <th class="px-8 py-5 font-bold text-slate-400 text-xs uppercase tracking-widest text-right">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/50">
                    @forelse($antrians as $antrian)
                    <tr
                        class="group hover:bg-white/60 transition-colors {{ $antrian->status_antrian == 'Sedang Dilayani' ? 'bg-healing-teal-50/30' : '' }}">
                        <td class="px-8 py-6">
                            <span
                                class="inline-flex items-center justify-center w-14 h-14 rounded-2xl font-black text-xl transition-all shadow-sm
                                {{ $antrian->status_antrian == 'Sedang Dilayani' ? 'bg-healing-teal-500 text-white shadow-healing-teal-500/40' : 'bg-white text-slate-700 border border-slate-100 group-hover:border-slate-300' }}">
                                {{ str_pad($antrian->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div
                                class="font-extrabold text-slate-800 text-lg group-hover:text-healing-teal-700 transition-colors">
                                {{ $antrian->pasien->nama_pasien }}
                            </div>
                            <div class="text-slate-400 text-xs font-bold tracking-widest mt-1">{{
                                $antrian->pasien->nomor_rekam_medis }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="inline-flex items-center gap-2 mb-1">
                                <span
                                    class="w-2 h-2 rounded-full bg-slate-300 group-hover:bg-healing-teal-400 transition-colors"></span>
                                <span class="font-bold text-slate-700">{{ $antrian->poli->nama_poli }}</span>
                            </div>
                            @php
                            $kd = $antrian->pasien->kunjungans->where('tanggal_kunjungan',
                            $antrian->tanggal_antrian)->first();
                            @endphp
                            <div class="text-slate-500 text-sm font-medium pl-4">Dr. {{ $kd ? $kd->dokter->nama_dokter :
                                '-' }}</div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            @php
                            $statusClass = [
                            'Menunggu' => 'bg-amber-50 text-amber-600 border-amber-200/50',
                            'Sedang Dilayani' => 'bg-healing-teal-500 text-white border-healing-teal-500 shadow-md
                            shadow-healing-teal-500/20 animate-pulse',
                            'Selesai' => 'bg-slate-100 text-slate-500 border-slate-200',
                            ][$antrian->status_antrian];
                            @endphp
                            <span
                                class="inline-flex px-4 py-2 rounded-xl text-xs font-black border uppercase tracking-wider {{ $statusClass }}">
                                {{ $antrian->status_antrian }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-16 text-center">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 border border-slate-100 text-slate-300 mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                            </div>
                            <p class="text-slate-500 font-bold text-lg">Tidak ada antrian</p>
                            <p class="text-slate-400 mt-1 text-sm font-medium">Belum ada data antrian untuk filter yang
                                dipilih hari ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>