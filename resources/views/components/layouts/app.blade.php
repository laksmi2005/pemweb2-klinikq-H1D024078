<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'KlinikQ' }} - Sistem Antrian Klinik</title>

    <!-- Fonts: Outfit untuk display, Inter untuk body -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>


</head>

<body
    class="bg-healing-teal-50/50 text-slate-800 antialiased selection:bg-healing-teal-500 selection:text-white relative min-h-screen">

    {{-- Ambient background blobs --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none print-hidden">
        <div class="absolute -top-1/4 -left-1/4 w-1/2 h-1/2 bg-healing-teal-100/50 rounded-full blur-[140px]"></div>
        <div class="absolute top-1/2 -right-1/4 w-2/5 h-2/3 bg-healing-mint-100/40 rounded-full blur-[120px]"></div>
    </div>

    <div class="min-h-screen flex flex-col max-w-[1440px] mx-auto relative z-10">

        {{-- ===== NAVBAR ===== --}}
        <nav class="print-hidden sticky top-0 z-50 bg-white shadow-sm border-b border-slate-100 transition-all">
            <div
                class="absolute inset-x-0 bottom-0 h-[1px] bg-gradient-to-r from-transparent via-healing-teal-500/20 to-transparent">
            </div>
            <div class="px-6 lg:px-12">
                <div class="flex items-center justify-between h-16">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0 relative mr-6">
                        <img src="{{ asset('images/logo.png') }}" class="h-10 w-auto object-contain" alt="KlinikQ Logo">
                        <span class="font-display text-3xl font-black text-slate-800 tracking-tighter">
                            Klinik<span class="text-teal-600">Q</span>
                        </span>
                    </a>

                    {{-- Nav Links (visible md+) --}}
                    @auth
                        <div class="hidden md:flex items-center gap-2 text-sm font-bold text-slate-500">
                            @if(Auth::user()->role === 'Admin')
                                <a href="{{ route('admin.dashboard') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Dashboard</a>
                                <a href="{{ route('admin.poli.index') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('admin.poli.index') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Manajemen
                                    Poli</a>
                                <a href="{{ route('admin.dokter.index') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('admin.dokter.index') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Manajemen
                                    Dokter</a>
                                <a href="{{ route('admin.pasien.index') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('admin.pasien.index') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Manajemen
                                    Pasien</a>
                            @elseif(Auth::user()->role === 'Dokter')
                                <a href="{{ route('dokter.dashboard') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('dokter.dashboard') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Antrian
                                    Saya</a>
                            @elseif(Auth::user()->role === 'Pasien')
                                <a href="{{ route('pasien.dashboard') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('pasien.dashboard') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Dashboard</a>
                                <a href="{{ route('pasien.antrian.index') }}"
                                    class="px-4 py-2 rounded-xl {{ request()->routeIs('pasien.antrian.index') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Ambil
                                    Antrian</a>
                            @endif
                            <a href="{{ route('queue.public') }}"
                                class="px-4 py-2 rounded-xl {{ request()->routeIs('queue.public') ? 'bg-healing-teal-50 text-healing-teal-700' : 'hover:bg-slate-100/80 hover:text-slate-800' }} transition-colors">Papan
                                Publik</a>
                        </div>
                    @endauth

                    {{-- Right side --}}
                    <div class="flex items-center gap-4">
                        @auth
                            <div
                                class="hidden sm:flex items-center gap-3 bg-white/60 p-1.5 pr-4 rounded-full border border-white/80 shadow-[0_2px_10px_rgba(0,0,0,0.02)]">
                                <div
                                    class="w-8 h-8 rounded-full bg-gradient-to-br from-healing-teal-400 to-healing-mint-500 flex items-center justify-center text-white text-xs font-black shadow-sm ring-2 ring-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="flex flex-col text-right leading-tight justify-center">
                                    <p class="text-[0.8rem] font-bold text-slate-700">{{ Auth::user()->name }}</p>
                                    <span
                                        class="text-[0.55rem] font-black uppercase tracking-widest text-healing-teal-600">{{ Auth::user()->role }}</span>
                                </div>
                            </div>
                            <div class="h-6 w-px bg-slate-200 hidden sm:block mx-1"></div>
                            <livewire:auth.logout />
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm font-bold text-slate-500 hover:text-healing-teal-600 transition-colors px-3">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="relative overflow-hidden group btn-primary px-5 py-2 inline-flex">
                                <span
                                    class="absolute w-0 h-0 transition-all duration-300 ease-out bg-white rounded-full group-hover:w-32 group-hover:h-32 opacity-10"></span>
                                <span class="relative">Daftar Sekarang</span>
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
        </nav>

        {{-- ===== MAIN CONTENT ===== --}}
        <main class="flex-grow">
            <div class="px-4 py-8 sm:px-6 lg:px-12 print:p-0">
                {{ $slot }}
            </div>
        </main>

        {{-- ===== TOAST NOTIFICATIONS ===== --}}
        <div x-data="{
                notifications: [],
                add(msg, type = 'success') {
                    const id = Date.now();
                    this.notifications.push({ id, msg, type });
                    setTimeout(() => this.notifications = this.notifications.filter(n => n.id !== id), 4200);
                },
                remove(id) { this.notifications = this.notifications.filter(n => n.id !== id); }
            }" @toast.window="add($event.detail.message, $event.detail.type ?? 'success')"
            class="print-hidden fixed bottom-6 right-6 z-[200] flex flex-col gap-2 pointer-events-none">
            <template x-for="n in notifications" :key="n.id">
                <div class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-[0_8px_32px_rgba(0,0,0,0.15)] border pointer-events-auto cursor-pointer"
                    :class="{
                        'bg-slate-900 border-slate-800 text-white': n.type !== 'error',
                        'bg-red-600 border-red-700 text-white': n.type === 'error'
                    }" @click="remove(n.id)" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-2">
                    <div class="w-5 h-5 rounded-full flex items-center justify-center shrink-0"
                        :class="n.type === 'error' ? 'bg-white/20' : 'bg-teal-500'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-white" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="n.type !== 'error'" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="3" d="M5 13l4 4L19 7" />
                            <path x-show="n.type === 'error'" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold" x-text="n.msg"></span>
                </div>
            </template>
        </div>

        {{-- ===== FOOTER ===== --}}
        <footer class="print-hidden mt-auto bg-white/50 border-t border-slate-100 py-2">
            <div
                class="px-6 lg:px-12 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <span class="font-display font-semibold text-slate-500">Klinik<span
                        class="text-teal-600">Q</span></span>
                <span>&copy; {{ date('Y') }} KlinikQ &mdash; The Healing Palette</span>
                <a href="{{ route('queue.public') }}" class="hover:text-teal-600 transition-colors">Papan Antrian Publik
                    &rarr;</a>
            </div>
        </footer>

    </div>

    @livewireScripts
</body>

</html>