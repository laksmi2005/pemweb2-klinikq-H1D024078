<?php

use Livewire\Volt\Component;
use App\Models\Antrian;
use App\Models\Kunjungan;
use App\Models\Poli;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public function with()
    {
        $user = Auth::user();
        $pasien = $user->pasien;

        $myQueue = Antrian::where('pasien_id', $pasien->id)
            ->where('tanggal_antrian', now()->toDateString())
            ->where('status_antrian', '!=', 'Selesai')
            ->first();

        // Also fetch the current Kunjungan (untuk info dokter)
        $myKunjungan = null;
        if ($myQueue) {
            $myKunjungan = Kunjungan::where('pasien_id', $pasien->id)
                ->where('tanggal_kunjungan', now()->toDateString())
                ->first();
        }

        $estimation = 0;
        $waitingCount = 0;

        if ($myQueue) {
            $waitingCount = Antrian::where('poli_id', $myQueue->poli_id)
                ->where('tanggal_antrian', now()->toDateString())
                ->where('status_antrian', 'Menunggu')
                ->where('nomor_antrian', '<', $myQueue->nomor_antrian)
                ->count();

            $estimation = $waitingCount * 15; // 15 minutes per patient
        }

        $lastFinished = Kunjungan::where('pasien_id', $pasien->id)
            ->whereNotNull('diagnosis_singkat')
            ->latest('tanggal_kunjungan')
            ->first();

        return [
            'myQueue' => $myQueue,
            'myKunjungan' => $myKunjungan,
            'waitingCount' => $waitingCount,
            'estimation' => $estimation,
            'lastFinished' => $lastFinished,
        ];
    }
}; ?>

<div class="space-y-10 animate-[fadeIn_0.5s_ease-out]">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Dashboard Pasien</h1>
            <p class="text-slate-500 mt-2 font-medium">Pantau status antrian Anda secara real-time</p>
        </div>
    </div>

    @if($myQueue)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div
            class="lg:col-span-2 bg-white/70 backdrop-blur-xl p-8 lg:p-10 rounded-[2.5rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group">
            <div
                class="absolute -top-32 -left-32 w-64 h-64 bg-healing-teal-100/50 rounded-full blur-3xl transition-transform duration-700 group-hover:scale-150">
            </div>

            <div class="flex justify-between items-start mb-12 relative z-10">
                <div>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-healing-teal-50 text-healing-teal-700 text-[0.65rem] font-bold uppercase tracking-widest rounded-lg border border-healing-teal-100 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-healing-teal-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-healing-teal-500"></span>
                        </span>
                        Sedang Berjalan
                    </span>
                    <h2 class="text-3xl font-extrabold text-slate-800 mt-4">{{ $myQueue->poli->nama_poli }}</h2>
                    <p class="text-slate-500 font-medium mt-1">Ditangani oleh Dr. {{ $myKunjungan ?
                        $myKunjungan->dokter->nama_dokter : '-' }}
                    </p>
                </div>
                <div class="flex flex-col items-end">
                    <div class="text-[0.65rem] text-slate-400 uppercase font-bold tracking-widest mb-1">Nomor Anda</div>
                    <div
                        class="text-7xl font-black text-transparent bg-clip-text bg-gradient-to-br from-healing-teal-500 to-slate-800 drop-shadow-sm">
                        {{ str_pad($myQueue->nomor_antrian, 3, '0',
                        STR_PAD_LEFT) }}</div>
                </div>
            </div>

            <div class="space-y-8 relative z-10">
                <div class="bg-slate-50/50 p-6 rounded-3xl border border-white">
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-slate-600 font-medium">Estimasi Waktu Tunggu: <strong
                                class="text-slate-800">{{ $estimation }} Menit</strong></span>
                        <span class="text-healing-teal-600 font-bold bg-healing-teal-50 px-2 py-0.5 rounded-md">{{
                            $waitingCount }} Antrian Lagi</span>
                    </div>
                    <div class="w-full bg-slate-200/50 h-3 rounded-full overflow-hidden p-[1px]">
                        @php
                        $progress = max(5, 100 - ($waitingCount * 10));
                        @endphp
                        <div class="h-full rounded-full transition-all duration-1000 ease-out bg-gradient-to-r from-healing-teal-400 to-healing-mint-500 shadow-[0_0_15px_rgba(63,156,156,0.4)] relative overflow-hidden"
                            style="width: {{ $progress }}%">
                            <div
                                class="absolute inset-0 bg-white/20 blur-[2px] translate-x-[-100%] animate-[shimmer_2s_infinite]">
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="p-5 bg-amber-50/50 rounded-2xl border border-amber-100/50 flex items-start gap-4 backdrop-blur-sm">
                    <div
                        class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm text-amber-500 shrink-0 border border-amber-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium">
                        Mohon bersiap di area tunggu <strong>10 menit sebelum estimasi waktu habis.</strong> Jangan
                        lewatkan giliran Anda untuk pelayanan optimal.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-gradient-to-b from-healing-mint-500 to-healing-teal-700 p-1 rounded-[2.5rem] shadow-[0_8px_30px_rgb(0,0,0,0.1)] relative overflow-hidden group">
            <!-- Digital Card Frame -->
            <div class="w-full h-full bg-slate-900 rounded-[2.4rem] p-8 flex flex-col relative overflow-hidden">
                <div
                    class="absolute top-0 right-0 w-48 h-48 bg-healing-mint-500/20 rounded-full blur-3xl mix-blend-screen">
                </div>

                <h3 class="font-extrabold text-white text-xl tracking-tight relative z-10">Kartu Digital</h3>
                <p class="text-slate-400 text-sm mt-1 mb-8 relative z-10">Kredensial antrian Anda</p>

                <div
                    class="mt-auto bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/20 shadow-inner relative z-10">
                    <div class="text-center">
                        <p class="text-[0.6rem] text-slate-400 font-bold uppercase tracking-[0.2em] mb-2">Pasien
                            Terdaftar</p>
                        <h4 class="font-bold text-white text-lg">{{ $myQueue->pasien->nama_pasien }}</h4>

                        <div class="my-6 pt-6 border-t border-dashed border-white/20">
                            <div class="flex items-center justify-center gap-2 text-healing-mint-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                                <div class="text-xl font-mono tracking-widest">{{ $myQueue->pasien->nomor_rekam_medis }}
                                </div>
                            </div>
                        </div>

                        <button onclick="window.print()"
                            class="w-full py-3.5 bg-white text-slate-900 text-sm font-bold rounded-2xl hover:bg-slate-100 transition-all print:hidden shadow-[0_0_20px_rgba(255,255,255,0.3)] mt-2 active:scale-95">
                            Cetak Kartu Antrian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($lastFinished)
    <div class="bg-white/60 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-sm mt-10">
        <h3 class="font-extrabold text-slate-800 flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-healing-teal-600" viewBox="0 0 20 20"
                    fill="currentColor">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                    <path fill-rule="evenodd"
                        d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z"
                        clip-rule="evenodd" />
                </svg>
            </div>
            Riwayat Kunjungan Terakhir
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pl-1">
            <div class="space-y-2">
                <p class="text-[0.7rem] font-bold text-slate-400 uppercase tracking-widest">Diagnosa Singkat</p>
                <div
                    class="p-5 bg-slate-50/80 rounded-2xl border border-slate-100 italic text-slate-700 text-sm leading-relaxed font-medium">
                    "{{ $lastFinished->diagnosis_singkat }}"
                </div>
            </div>
            <div class="flex flex-col justify-between items-start space-y-4">
                <div>
                    <p class="text-[0.7rem] font-bold text-slate-400 uppercase tracking-widest mb-2">Pemberi Layanan</p>
                    <p class="font-bold text-slate-800 text-lg">Dr. {{ $lastFinished->dokter->nama_dokter }}</p>
                    <div class="flex items-center gap-2 mt-1 text-sm font-medium text-slate-500">
                        <span class="bg-slate-200/50 px-2.5 py-0.5 rounded-md">{{ $lastFinished->dokter->poli->nama_poli
                            }}</span>
                        <span>•</span>
                        <span>{{ \Carbon\Carbon::parse($lastFinished->tanggal_kunjungan)->translatedFormat('d M Y')
                            }}</span>
                    </div>
                </div>

                @if($lastFinished->dokumen_penunjang)
                <a href="{{ Storage::url($lastFinished->dokumen_penunjang) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-white rounded-xl font-bold text-sm hover:bg-slate-900 transition-colors shadow-soft">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Unduh Resep / Dokumen
                </a>
                @endif
            </div>
        </div>
    </div>
    @endif
    @else
    <div
        class="bg-white/40 backdrop-blur-md p-12 text-center max-w-2xl mx-auto rounded-[3rem] border border-white/60 shadow-[0_8px_30px_rgb(0,0,0,0.02)] mt-8">
        <div
            class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-sm border border-slate-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Belum Ada Kunjungan Aktif</h2>
        <p class="text-slate-500 mt-3 mb-10 font-medium px-6 text-sm">Ambil nomor antrian Anda sekarang untuk terhubung
            dengan dokter spesialis di klinik kami hari ini.</p>
        <a href="{{ route('pasien.antrian.index') }}"
            class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-bold rounded-2xl text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all shadow-xl hover:-translate-y-0.5 w-full sm:w-auto">
            Ambil Nomor Antrian
        </a>
    </div>
    @endif
</div>

<style>
    @keyframes shimmer {
        100% {
            transform: translateX(100%);
        }
    }
</style>