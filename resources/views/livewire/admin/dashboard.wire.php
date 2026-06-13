<?php

use Livewire\Volt\Component;
use App\Models\Poli;
use App\Models\Kunjungan;
use App\Models\Dokter;
use App\Models\Pasien;

new class extends Component {
    public function with()
    {
        $totalKunjungan = Kunjungan::count();

        $trends = Poli::withCount('kunjungans')->get()->map(function ($poli) use ($totalKunjungan) {
            return [
                'name' => $poli->nama_poli,
                'kode' => $poli->kode_poli,
                'count' => $poli->kunjungans_count,
                'percentage' => $totalKunjungan > 0
                    ? round(($poli->kunjungans_count / $totalKunjungan) * 100)
                    : 0,
            ];
        })->sortByDesc('count')->values();

        $perDokter = Dokter::withCount('kunjungans')
            ->orderByDesc('kunjungans_count')
            ->take(8)
            ->get()
            ->map(fn($d) => [
                'name' => $d->nama_dokter,
                'count' => $d->kunjungans_count,
            ]);

        $stats = [
            'total_kunjungan' => $totalKunjungan,
            'total_pasien' => Pasien::count(),
            'total_dokter' => Dokter::count(),
            'top_poli' => Poli::withCount('kunjungans')->orderBy('kunjungans_count', 'desc')->take(3)->get(),
        ];

        return [
            'stats' => $stats,
            'trends' => $trends,
            'perDokter' => $perDokter,
            'totalKunjungan' => $totalKunjungan,
            'chartPoliLabels' => $trends->pluck('name')->toJson(),
            'chartPoliData' => $trends->pluck('count')->toJson(),
            'chartDokterLabels' => $perDokter->pluck('name')->toJson(),
            'chartDokterData' => $perDokter->pluck('count')->toJson(),
        ];
    }
}; ?>

<div class="space-y-8 animate-[fadeIn_0.5s_ease-out]">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Overview KlinikQ</h1>
            <p class="text-slate-500 mt-2 font-medium">Statistik dan performa klinik terintegrasi</p>
        </div>
        <div
            class="inline-flex items-center gap-2 bg-white/60 backdrop-blur-md px-4 py-2 rounded-xl border border-white/80 shadow-sm text-sm font-bold text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-healing-teal-500" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div
            class="bg-white/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-24 h-24 bg-healing-teal-50 rounded-full blur-2xl group-hover:bg-healing-teal-100 transition-colors">
            </div>
            <p class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10">Total Kunjungan
            </p>
            <div class="flex items-baseline gap-3 mt-3 relative z-10">
                <span class="text-4xl font-black text-slate-800">{{ $stats['total_kunjungan'] }}</span>
                <span
                    class="text-[0.65rem] text-white font-bold bg-healing-mint-500 px-2 py-1 rounded-md shadow-sm">+12%</span>
            </div>
        </div>
        <div
            class="bg-white/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full blur-2xl group-hover:bg-blue-100 transition-colors">
            </div>
            <p class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10">Total Pasien</p>
            <div class="flex items-baseline gap-3 mt-3 relative z-10">
                <span class="text-4xl font-black text-slate-800">{{ $stats['total_pasien'] }}</span>
            </div>
        </div>
        <div
            class="bg-white/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors">
            </div>
            <p class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10">Tim Medis</p>
            <div class="flex items-baseline gap-3 mt-3 relative z-10">
                <span class="text-4xl font-black text-slate-800">{{ $stats['total_dokter'] }}</span>
                <span class="text-xs text-slate-400 font-semibold">Tersedia</span>
            </div>
        </div>
        <div
            class="bg-white/80 backdrop-blur-xl p-6 rounded-3xl border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
            <div
                class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full blur-2xl group-hover:bg-amber-100 transition-colors">
            </div>
            <p class="text-slate-400 text-[0.7rem] font-bold uppercase tracking-widest relative z-10">Poli Klinik</p>
            <div class="flex items-baseline gap-3 mt-3 relative z-10">
                <span class="text-4xl font-black text-slate-800">{{ count(App\Models\Poli::all()) }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 pt-4">
        <!-- Visual Tren Grafik (Tailwind Only) -->
        <div
            class="lg:col-span-3 bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <h3 class="text-xl font-extrabold text-slate-800 mb-8 flex items-center gap-2">
                <div class="w-2 h-6 bg-healing-teal-500 rounded-full"></div>
                Tren Kunjungan per Poli
            </h3>
            <div class="space-y-8">
                @foreach($trends as $trend)
                <div class="group">
                    <div class="flex justify-between text-sm mb-3">
                        <span class="font-bold text-slate-700 group-hover:text-healing-teal-700 transition-colors">{{
                            $trend['name'] }}</span>
                        <span class="text-slate-500 font-medium bg-slate-100 px-2 py-0.5 rounded-md">{{ $trend['count']
                            }} Pasien</span>
                    </div>
                    <div class="w-full bg-slate-100/80 h-4 rounded-full overflow-hidden p-0.5">
                        <div class="bg-gradient-to-r from-healing-mint-400 to-healing-teal-500 h-full rounded-full transition-all duration-1000 ease-out shadow-sm"
                            style="width: {{ max(5, $trend['percentage']) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Doctors / Recent Activity -->
        <div
            class="lg:col-span-2 bg-gradient-to-b from-slate-800 to-slate-900 p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.1)] relative overflow-hidden text-white">
            <div
                class="absolute top-0 right-0 w-64 h-64 bg-healing-teal-500/10 rounded-full blur-3xl mix-blend-screen pointer-events-none">
            </div>

            <h3 class="text-xl font-extrabold mb-8 flex items-center gap-2">
                Poli Terfavorit
            </h3>
            <div class="space-y-4 relative z-10">
                @foreach($stats['top_poli'] as $index => $poli)
                <div
                    class="p-4 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-between hover:bg-white/10 transition-colors">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-br from-healing-teal-400 to-healing-mint-500 flex items-center justify-center font-black text-slate-900 shadow-inner">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-100">{{ $poli->nama_poli }}</h4>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">{{ $poli->kode_poli }}</p>
                        </div>
                    </div>
                    <div class="text-healing-mint-400 font-black text-2xl drop-shadow-[0_0_8px_rgba(48,183,126,0.3)]">
                        {{ $poli->kunjungans_count }}
                    </div>
                </div>
                @endforeach
            </div>

            <div
                class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-400 font-medium text-center bg-white/5 rounded-xl p-3">
                Update Visualisasi: {{ now()->translatedFormat('H:i') }}
            </div>
        </div>
    </div>
</div>