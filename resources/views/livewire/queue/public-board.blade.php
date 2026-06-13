<?php

use Livewire\Volt\Component;
use App\Models\Poli;
use App\Models\Kunjungan;

new class extends Component {
    public $search = '';
    public $selectedPoli = null;

    public function with()
    {
        $query = \App\Models\Antrian::with(['pasien', 'poli'])
            ->whereDate('tanggal_antrian', today());

        if ($this->selectedPoli) {
            $query->where('poli_id', $this->selectedPoli);
        }

        if ($this->search) {
            $query->whereHas(
                'pasien',
                fn($q) =>
                $q->where('nama_pasien', 'like', '%' . $this->search . '%')
                    ->orWhere('nomor_rekam_medis', 'like', '%' . $this->search . '%')
            );
        }

        $today = today()->toDateString();

        return [
            'kunjungans' => $query->orderBy('nomor_antrian')->get(),
            'polis' => Poli::all(),
            'stats' => [
                'menunggu' => \App\Models\Antrian::whereDate('tanggal_antrian', $today)->where('status_antrian', 'Menunggu')->count(),
                'dilayani' => \App\Models\Antrian::whereDate('tanggal_antrian', $today)->where('status_antrian', 'Sedang Dilayani')->count(),
                'selesai' => \App\Models\Antrian::whereDate('tanggal_antrian', $today)->where('status_antrian', 'Selesai')->count(),
            ],
        ];
    }

    public function filterPoli($id)
    {
        $this->selectedPoli = $this->selectedPoli == $id ? null : $id;
    }

    #[\Livewire\Attributes\On('queue-updated')]
    public function refreshQueue(): void
    {
        // Livewire will re-render the component
    }
}; ?>

<div class="space-y-8 animate-page">

    {{-- ===== HEADER ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Real-time</p>
            <h1 class="font-display text-3xl font-extrabold text-slate-900 tracking-tight">Papan Antrian</h1>
            <p class="text-slate-500 mt-1.5 text-sm">Status kunjungan hari ini diperbarui otomatis.</p>
        </div>
        <div
            class="flex items-center gap-2 text-xs font-medium text-slate-500 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm w-fit">
            <span class="flex h-2 w-2 relative">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
            </span>
            Live Update
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="card p-5 text-center">
            <div class="font-display text-3xl font-black text-amber-500">{{ $stats['menunggu'] }}</div>
            <p class="text-xs font-semibold text-slate-400 mt-1.5 uppercase tracking-wider">Menunggu</p>
        </div>
        <div class="card p-5 text-center border-teal-200">
            <div class="font-display text-3xl font-black text-teal-600">{{ $stats['dilayani'] }}</div>
            <p class="text-xs font-semibold text-slate-400 mt-1.5 uppercase tracking-wider">Dilayani</p>
        </div>
        <div class="card p-5 text-center">
            <div class="font-display text-3xl font-black text-emerald-500">{{ $stats['selesai'] }}</div>
            <p class="text-xs font-semibold text-slate-400 mt-1.5 uppercase tracking-wider">Selesai</p>
        </div>
    </div>

    {{-- ===== FILTER & SEARCH ===== --}}
    <div class="flex flex-col sm:flex-row gap-3">

        {{-- Search --}}
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
            </svg>
            <input type="text" wire:model.live.debounce.300ms="search" class="input pl-10 h-10 text-sm"
                placeholder="Cari nama pasien atau no. RM...">
        </div>

        {{-- Poli filter badges --}}
        <div class="flex items-center gap-2 flex-wrap">
            <button wire:click="filterPoli(null)"
                class="px-3 py-2 rounded-xl text-xs font-semibold transition-all
                    {{ !$selectedPoli ? 'bg-teal-600 text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-teal-300 hover:text-teal-600' }}">
                Semua Poli
            </button>
            @foreach($polis as $p)
                <button wire:click="filterPoli({{ $p->id }})"
                    class="px-3 py-2 rounded-xl text-xs font-semibold transition-all
                            {{ $selectedPoli == $p->id ? 'bg-teal-600 text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-teal-300 hover:text-teal-600' }}">
                    {{ $p->kode_poli }}
                </button>
            @endforeach
        </div>

    </div>

    {{-- ===== QUEUE TABLE ===== --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60">
                        <th
                            class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider w-20">
                            No.</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            Pasien</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            Poli</th>
                        <th
                            class="px-4 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">
                            Dokter</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($kunjungans as $k)
                        <tr class="hover:bg-slate-50/70 transition-colors
                                {{ $k->status_antrian === 'Sedang Dilayani' ? 'bg-teal-50/40' : '' }}"
                            wire:key="queue-{{ $k->id }}">
                            <td class="px-6 py-4">
                                <span
                                    class="font-display font-black text-xl
                                        {{ $k->status_antrian === 'Sedang Dilayani' ? 'text-teal-600' : 'text-slate-700' }}">
                                    {{ str_pad($k->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-800">{{ $k->pasien->nama_pasien }}</p>
                                <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $k->pasien->nomor_rekam_medis }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="badge badge-teal">{{ $k->poli->nama_poli }}</span>
                            </td>
                            @php
                                $kd = $k->pasien->kunjungans->where('tanggal_kunjungan', $k->tanggal_antrian)->first();
                            @endphp
                            <td class="px-4 py-4 text-slate-500 text-xs hidden md:table-cell">Dr.
                                {{ $kd?->dokter?->nama_dokter ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($k->status_antrian === 'Menunggu')
                                    <span class="badge badge-amber">Menunggu</span>
                                @elseif($k->status_antrian === 'Sedang Dilayani')
                                    <span class="badge bg-teal-100 text-teal-700 animate-pulse">Dilayani</span>
                                @else
                                    <span class="badge badge-green">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <svg class="mx-auto h-10 w-10 text-slate-300 mb-3" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <p class="text-slate-400 text-sm font-medium">
                                    @if($search || $selectedPoli) Tidak ada antrian yang cocok
                                    @else Belum ada antrian hari ini @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-slate-50 text-xs text-slate-400 text-right">
            {{ $kunjungans->count() }} antrian ditampilkan &mdash; {{ now()->format('H:i:s') }}
        </div>
    </div>

</div>