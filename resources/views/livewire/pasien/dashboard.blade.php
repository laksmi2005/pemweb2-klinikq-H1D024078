<?php

use Livewire\Volt\Component;
use App\Models\Kunjungan;
use App\Models\Poli;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public function with()
    {
        $user = Auth::user();
        $pasien = $user->pasien;

        $myQueue = \App\Models\Antrian::with('poli')
            ->where('pasien_id', $pasien->id)
            ->whereDate('tanggal_antrian', today())
            ->where('status_antrian', '!=', 'Selesai')
            ->first();

        $waitingBefore = 0;
        $estimation = 0;

        if ($myQueue) {
            $waitingBefore = \App\Models\Antrian::where('poli_id', $myQueue->poli_id)
                ->whereDate('tanggal_antrian', today())
                ->where('status_antrian', 'Menunggu')
                ->where('nomor_antrian', '<', $myQueue->nomor_antrian)
                ->count();
            $estimation = $waitingBefore * 15;
        }

        $history = Kunjungan::with(['dokter'])
            ->where('pasien_id', $pasien->id)
            ->whereNotNull('diagnosis_singkat')
            ->latest('tanggal_kunjungan')
            ->take(5)
            ->get();

        return [
            'pasien' => $pasien,
            'myQueue' => $myQueue,
            'waitingBefore' => $waitingBefore,
            'estimation' => $estimation,
            'history' => $history,
        ];
    }
}; ?>

<div class="space-y-8 animate-page">

    {{-- Page Header --}}
    <div>
        <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Dashboard</p>
        <h1 class="font-display text-2xl font-extrabold text-slate-900">Halo, {{ Auth::user()->name }}! 👋</h1>
        <p class="text-slate-500 mt-1 text-sm">Pantau nomor antrian dan riwayat kunjungan Anda.</p>
    </div>

    @if($myQueue)
        {{-- ===== ACTIVE QUEUE CARD ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Nomor Antrian --}}
            <div class="lg:col-span-2 card overflow-hidden relative">

                {{-- Print-only header --}}
                <div class="print-only p-6 border-b border-slate-200 text-center">
                    <h2 class="font-display text-2xl font-black">KlinikQ</h2>
                    <p class="text-sm text-slate-500">Sistem Antrian Klinik</p>
                    <p class="text-xs text-slate-400 mt-1">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
                </div>

                <div class="p-7 relative">
                    <div
                        class="absolute -top-12 -right-12 w-48 h-48 bg-teal-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 relative z-10">
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex h-2.5 w-2.5 relative">
                                    <span
                                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-teal-500"></span>
                                </span>
                                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Antrian Aktif</span>
                            </div>
                            <h2 class="font-display text-2xl font-extrabold text-slate-800">{{ $myQueue->poli->nama_poli }}
                            </h2>
                            @php $kd = $pasien->kunjungans->where('tanggal_kunjungan', $myQueue->tanggal_antrian)->first(); @endphp
                            <p class="text-sm text-slate-500 mt-1">Dr. {{ $kd ? $kd->dokter->nama_dokter : '-' }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ now()->translatedFormat('d F Y') }}</p>
                        </div>

                        <div class="sm:text-right shrink-0">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-1">Nomor Antrian</p>
                            <div
                                class="font-display text-7xl font-black bg-gradient-to-br from-teal-500 to-slate-700 bg-clip-text text-transparent leading-none">
                                {{ str_pad($myQueue->nomor_antrian, 3, '0', STR_PAD_LEFT) }}
                            </div>
                            <p class="text-xs text-slate-400 mt-2">RM: {{ $pasien->nomor_rekam_medis }}</p>
                        </div>
                    </div>

                    {{-- Estimation Bar --}}
                    <div class="mt-7 pt-7 border-t border-slate-100 relative z-10">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-700">Estimasi Waktu Tunggu</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $waitingBefore }} antrian sebelum Anda</p>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-bold text-teal-600 text-xl">~{{ $estimation }}</span>
                                <span class="text-sm text-slate-400"> menit</span>
                            </div>
                        </div>
                        @php $progress = $waitingBefore === 0 ? 100 : max(5, 100 - ($waitingBefore * 12)); @endphp
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-teal-400 to-emerald-500 transition-all duration-1000 relative overflow-hidden"
                                style="width: {{ $progress }}%">
                                <div class="absolute inset-0 bg-white/30 blur-sm"
                                    style="animation: shimmer 2s infinite; transform: translateX(-100%)"></div>
                            </div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400 mt-1.5">
                            <span>Menunggu</span>
                            <span>Dipanggil</span>
                        </div>
                    </div>

                    {{-- Status badge --}}
                    <div class="mt-5 relative z-10">
                        @if($myQueue->status_antrian === 'Sedang Dilayani')
                            <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-100 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-500 shrink-0" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0" />
                                </svg>
                                <p class="text-sm font-semibold text-emerald-700">Anda sedang dipanggil! Segera menuju ruang
                                    {{ $myQueue->poli->nama_poli }}.</p>
                            </div>
                        @else
                            <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-100 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-500 shrink-0" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0" />
                                </svg>
                                <p class="text-sm font-medium text-amber-700">Harap menunggu dan tetap berada di area klinik.
                                    Anda akan dipanggil segera.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Print button --}}
                    <div class="mt-5 print-hidden">
                        <button onclick="window.print()"
                            class="flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-teal-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Nomor Antrian
                        </button>
                    </div>
                </div>
            </div>

            {{-- Info Pasien --}}
            <div class="space-y-4">
                <div class="card p-6">
                    <h3 class="font-semibold text-slate-700 mb-4 text-sm">Profil Pasien</h3>
                    <div class="space-y-3">
                        @php
                            $info = [
                                ['label' => 'No. Rekam Medis', 'val' => $pasien->nomor_rekam_medis],
                                ['label' => 'Jenis Kelamin', 'val' => $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'],
                                ['label' => 'Tanggal Lahir', 'val' => \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d F Y')],
                                ['label' => 'Usia', 'val' => \Carbon\Carbon::parse($pasien->tanggal_lahir)->age . ' tahun'],
                            ];
                        @endphp
                        @foreach($info as $i)
                            <div class="flex justify-between gap-3">
                                <span class="text-xs text-slate-400">{{ $i['label'] }}</span>
                                <span class="text-xs font-semibold text-slate-700 text-right">{{ $i['val'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('queue.public') }}"
                    class="card p-5 flex items-center gap-3 hover:-translate-y-0.5 hover:shadow-md transition-all group block">
                    <div class="w-10 h-10 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-slate-800">Papan Antrian Live</p>
                        <p class="text-xs text-slate-400">Lihat status semua antrian</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 text-slate-300 ml-auto group-hover:text-teal-500 transition-colors" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

        </div>

    @else
        {{-- NO ACTIVE QUEUE --}}
        <div class="card p-10 text-center max-w-lg mx-auto">
            <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="font-display font-bold text-slate-800 text-lg mb-2">Tidak ada antrian aktif</h3>
            <p class="text-sm text-slate-500 mb-6">Anda belum memiliki nomor antrian untuk hari ini. Ambil antrian untuk
                mulai berkonsultasi.</p>
            <a href="{{ route('pasien.antrian.index') }}" class="btn-primary inline-flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ambil Nomor Antrian
            </a>
        </div>
    @endif

    {{-- ===== RIWAYAT KUNJUNGAN ===== --}}
    @if($history->count())
        <div>
            <h2 class="font-display font-bold text-slate-800 mb-4">Riwayat Kunjungan</h2>
            <div class="card overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/50">
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Poli</th>
                            <th
                                class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">
                                Dokter</th>
                            <th
                                class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider hidden lg:table-cell">
                                Diagnosis</th>
                            <th
                                class="px-4 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($history as $h)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-700">
                                    {{ \Carbon\Carbon::parse($h->tanggal_kunjungan)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="badge badge-teal">{{ $h->dokter->poli->nama_poli ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-4 text-slate-500 hidden md:table-cell text-xs">Dr.
                                    {{ $h->dokter->nama_dokter }}</td>
                                <td class="px-6 py-4 text-slate-500 text-xs hidden lg:table-cell">
                                    {{ $h->diagnosis_singkat ?? '-' }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span class="badge badge-green">Selesai</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>