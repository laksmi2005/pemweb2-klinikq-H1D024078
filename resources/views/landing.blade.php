<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KlinikQ — Sistem Antrian Klinik Digital</title>
    <meta name="description"
        content="Platform antrian dan manajemen klinik digital. Daftar antrian dari mana saja, pantau status real-time, dan kelola klinik dengan mudah.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-12px)
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .animate-float {
            animation: float 5s ease-in-out infinite;
        }

        .animate-fadeup {
            animation: fadeUp 0.6s ease-out both;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased overflow-x-hidden">

    {{-- ===== NAVBAR ===== --}}
    <header class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-xl border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 flex items-center justify-between h-16">
            <a href="/" class="flex items-center gap-2 group transition-all">
                <img src="{{ asset('images/logo.png') }}" alt="KlinikQ" class="h-12 w-auto object-contain">
                <span class="font-display text-3xl font-black text-slate-900 tracking-tighter">Klinik<span
                        class="text-teal-600">Q</span></span>
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-500">
                <a href="#fitur" class="hover:text-teal-600 transition-colors">Fitur</a>
                <a href="#cara-kerja" class="hover:text-teal-600 transition-colors">Cara Kerja</a>
                <a href="#antrian-publik" class="hover:text-teal-600 transition-colors">Papan Antrian</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}"
                    class="text-sm font-semibold text-slate-600 hover:text-teal-600 transition-colors px-4 py-2 rounded-xl hover:bg-teal-50">Masuk</a>
                <a href="{{ route('register') }}"
                    class="text-sm font-semibold text-white bg-teal-600 px-5 py-2.5 rounded-xl hover:bg-teal-700 transition-all shadow-md hover:shadow-lg">Daftar
                    Gratis</a>
            </div>
        </div>
    </header>

    {{-- ===== HERO ===== --}}
    <section class="relative min-h-screen flex items-center pt-16 overflow-hidden">
        {{-- Background --}}
        <div class="absolute inset-0 -z-10">
            <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-teal-100/60 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-emerald-100/50 rounded-full blur-[100px]">
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-6 lg:px-8 py-24 grid lg:grid-cols-2 gap-16 items-center">
            {{-- Text --}}
            <div>
                <span
                    class="inline-flex items-center gap-2 bg-teal-50 text-teal-700 text-xs font-bold px-3 py-1.5 rounded-full border border-teal-200 mb-6 animate-fadeup">
                    <span class="w-2 h-2 bg-teal-500 rounded-full animate-pulse"></span>
                    Sistem Antrian Digital
                </span>
                <h1
                    class="font-display text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.1] tracking-tight mb-6 animate-fadeup delay-100">
                    Antrian Klinik<br>
                    <span class="text-teal-600">Lebih
                        Cerdas.</span>
                </h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10 max-w-lg animate-fadeup delay-200">
                    KlinikQ mendigitalisasi sistem antrian klinik Anda. Pasien daftar online, dokter kelola kunjungan
                    dengan efisien, dan admin pantau semua dari satu dashboard.
                </p>
                <div class="flex flex-wrap items-center gap-4 animate-fadeup delay-300">
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 bg-teal-600 text-white font-bold px-8 py-4 rounded-2xl hover:bg-teal-700 transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-sm">
                        Mulai Sekarang — Gratis
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                    <a href="{{ route('queue.public') }}"
                        class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 font-bold px-7 py-4 rounded-2xl hover:border-teal-300 hover:text-teal-700 transition-all shadow-sm text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-teal-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Lihat Papan Antrian
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-8 mt-12 pt-8 border-t border-slate-100 animate-fadeup delay-300">
                    <div>
                        <p class="font-display text-3xl font-extrabold text-slate-900">5+</p>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">Poliklinik</p>
                    </div>
                    <div class="w-px h-10 bg-slate-200"></div>
                    <div>
                        <p class="font-display text-3xl font-extrabold text-slate-900">3</p>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">Jenis Pengguna</p>
                    </div>
                    <div class="w-px h-10 bg-slate-200"></div>
                    <div>
                        <p class="font-display text-3xl font-extrabold text-slate-900">Real-time</p>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">Update Antrian</p>
                    </div>
                </div>
            </div>

            {{-- Hero Visual --}}
            <div class="relative hidden lg:flex justify-center animate-float">
                <div class="relative w-full max-w-sm">
                    {{-- Main Card --}}
                    <div class="bg-white rounded-3xl p-6 shadow-2xl border border-slate-100">
                        <div class="flex items-center justify-between mb-5">
                            <div>
                                <p class="text-xs font-bold text-teal-600 uppercase tracking-widest">Antrian Aktif</p>
                                <p class="font-display text-3xl font-extrabold text-slate-900 mt-1">A - 042</p>
                            </div>
                            <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-teal-600" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="space-y-3">
                            @foreach([['Keisha Amanda', 'Poli Umum', 'Menunggu', 'amber'], ['Muhammad Fathan', 'Poli Gigi', 'Dipanggil', 'teal'], ['Nadhira Ayundya', 'Poli Anak', 'Selesai', 'slate']] as $item)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-{{ $item[3] }}-100 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-{{ $item[3] }}-600"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $item[0] }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $item[1] }}</p>
                                    </div>
                                    <span
                                        class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                                                    {{ $item[2] === 'Menunggu' ? 'bg-amber-100 text-amber-700' : ($item[2] === 'Dipanggil' ? 'bg-teal-100 text-teal-700' : 'bg-slate-200 text-slate-500') }}">
                                        {{ $item[2] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    {{-- Floating badge --}}
                    <div
                        class="absolute -top-5 -right-5 bg-teal-600 text-white px-4 py-2 rounded-2xl shadow-lg text-xs font-bold">
                        ✓ Live Update
                    </div>
                    <div
                        class="absolute -bottom-5 -left-5 bg-white border border-slate-100 shadow-xl px-4 py-3 rounded-2xl text-xs">
                        <p class="font-bold text-slate-800">Estimasi Tunggu</p>
                        <p class="text-teal-600 font-extrabold text-lg font-display">~12 menit</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURES ===== --}}
    <section id="fitur" class="py-24 bg-slate-50">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-xs font-bold text-teal-600 uppercase tracking-widest">Mengapa KlinikQ?</span>
                <h2 class="font-display text-4xl font-extrabold text-slate-900 mt-3 mb-4">Semua yang Klinik Butuhkan
                </h2>
                <p class="text-slate-500 max-w-xl mx-auto">Satu platform untuk pasien, dokter, dan admin — terintegrasi
                    penuh, real-time, dan mudah digunakan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'teal', 'title' => 'Antrian Digital', 'desc' => 'Pasien daftar antrian online tanpa harus antre fisik panjang. Nomor antrian otomatis berurutan per poliklinik.'],
                        ['icon' => 'M15 10l4.553-2.069A1 1 0 0121 8.87v6.131a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'color' => 'teal', 'title' => 'Papan Publik Real-time', 'desc' => 'Layar antrian publik bisa ditampilkan di ruang tunggu klinik. Update otomatis tanpa refresh manual.'],
                        ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'color' => 'teal', 'title' => 'Dashboard Admin', 'desc' => 'Kelola data pasien, dokter, dan poliklinik dari satu dashboard. Laporan distribusi kunjungan tersedia langsung.'],
                        ['icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'teal', 'title' => 'Multi-Role', 'desc' => 'Tiga peran pengguna terpisah: Admin, Dokter, dan Pasien — masing-masing dengan tampilan dan akses yang sesuai.'],
                        ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'teal', 'title' => 'Cetak Tiket Antrian', 'desc' => 'Tiket antrian bisa langsung dicetak fisik untuk pasien. Format rapi siap print dari browser.'],
                        ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'color' => 'teal', 'title' => 'Aman & Terenkripsi', 'desc' => 'Data pasien dilindungi dengan autentikasi ketat. Setiap pengguna hanya mengakses data miliknya.'],
                    ];
                @endphp

                @foreach($features as $f)
                    <div
                        class="bg-white rounded-2xl p-6 border border-slate-100 hover:border-teal-100 hover:shadow-lg transition-all group">
                        <div
                            class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center mb-4 group-hover:bg-teal-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-teal-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                    d="{{ $f['icon'] }}" />
                            </svg>
                        </div>
                        <h3 class="font-display font-bold text-slate-900 text-lg mb-2">{{ $f['title'] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== HOW IT WORKS ===== --}}
    <section id="cara-kerja" class="py-24 bg-white">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-xs font-bold text-teal-600 uppercase tracking-widest">Cara Kerja</span>
                <h2 class="font-display text-4xl font-extrabold text-slate-900 mt-3 mb-4">Mudah untuk Semua Pihak</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                {{-- Pasien --}}
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-xl transform group-hover:rotate-6 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;" class="text-white"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Pasien</h3>
                    <div class="space-y-3 text-left">
                        @foreach(['Daftar akun & login ke sistem', 'Ambil nomor antrian sesuai poliklinik', 'Pantau status antrian secara real-time', 'Cetak tiket & tunggu dipanggil dokter'] as $i => $step)
                            <div class="flex items-start gap-3">
                                <span
                                    class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">{{ $i + 1 }}</span>
                                <p class="text-sm text-slate-600">{{ $step }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Dokter --}}
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-xl transform group-hover:-rotate-6 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;" class="text-white"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Dokter</h3>
                    <div class="space-y-3 text-left">
                        @foreach(['Login ke dashboard dokter', 'Lihat daftar antrian pasien hari ini', 'Panggil pasien berikutnya satu per satu', 'Rekam kunjungan & selesaikan antrian'] as $i => $step)
                            <div class="flex items-start gap-3">
                                <span
                                    class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">{{ $i + 1 }}</span>
                                <p class="text-sm text-slate-600">{{ $step }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Admin --}}
                <div class="text-center group">
                    <div
                        class="w-20 h-20 bg-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-xl transform group-hover:rotate-6 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 40px; height: 40px;" class="text-white"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-xl text-slate-900 mb-3">Admin</h3>
                    <div class="space-y-3 text-left">
                        @foreach(['Kelola data poliklinik & dokter', 'Daftarkan & manage data pasien', 'Generate antrian untuk pasien walk-in', 'Monitor distribusi kunjungan per poli'] as $i => $step)
                            <div class="flex items-start gap-3">
                                <span
                                    class="w-6 h-6 bg-teal-100 text-teal-800 rounded-full flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">{{ $i + 1 }}</span>
                                <p class="text-sm text-slate-600">{{ $step }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section id="antrian-publik" class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="font-display text-3xl font-extrabold text-slate-900 mb-4">Siap Mulai Tanpa Repot?</h2>
            <p class="text-slate-500 text-lg mb-10">Daftar akun pasien gratis dalam 30 detik, atau pantau papan antrian
                publik klinik kami sekarang.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}"
                    class="bg-teal-600 text-white font-bold px-10 py-4 rounded-xl hover:bg-teal-700 transition-all shadow-lg hover:shadow-xl">
                    Daftar Sebagai Pasien
                </a>
                <a href="{{ route('queue.public') }}"
                    class="bg-white text-teal-600 border border-teal-200 font-bold px-10 py-4 rounded-xl hover:bg-teal-50 transition-all shadow-sm">
                    Papan Antrian Publik
                </a>
            </div>
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-slate-900 text-slate-400 py-4">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="KlinikQ"
                        style="height: 48px; width: auto; object-fit: contain;">
                    <span class="font-display text-2xl font-black text-white tracking-tighter leading-none">Klinik<span
                            class="text-teal-400">Q</span></span>
                </div>
                <p class="text-sm text-center">© {{ date('Y') }} KlinikQ — Platform Antrian & Manajemen Klinik Digital
                </p>
                <div class="flex items-center gap-6 text-sm">
                    <a href="{{ route('login') }}" class="hover:text-teal-400 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="hover:text-teal-400 transition-colors">Daftar</a>
                    <a href="{{ route('queue.public') }}" class="hover:text-teal-400 transition-colors">Papan Publik</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>