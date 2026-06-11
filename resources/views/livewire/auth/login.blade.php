<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

new class extends Component {
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            return redirect()->intended(route('home'));
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);
    }
}; ?>

<div class="min-h-[85vh] flex items-center justify-center relative p-6 animate-[fadeIn_0.5s_ease-out]">
    {{-- Ambient Background Orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-healing-teal-100/60 rounded-full blur-[80px] opacity-100">
        </div>
        <div
            class="absolute -bottom-32 -right-32 w-96 h-96 bg-healing-mint-100/60 rounded-full blur-[80px] opacity-100">
        </div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-4xl bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-white/40 via-white/0 to-transparent">
        </div>
    </div>

    <div class="w-full max-w-[400px] relative z-10">
        {{-- Logo + Heading Side by Side --}}
        <div class="flex items-center gap-6 mb-12">
            <div class="relative shrink-0">
                <div
                    class="absolute inset-x-0 bottom-0 h-1/2 bg-healing-teal-500/20 blur-xl rounded-full translate-y-2">
                </div>
                <img src="{{ asset('images/logo.png') }}" alt="KlinikQ Logo"
                    class="w-24 h-24 object-contain relative z-10 drop-shadow-[0_8px_16px_rgba(13,148,136,0.3)]">
            </div>
            <div>
                <h1 class="font-display text-3xl font-black text-slate-900 tracking-tighter leading-none mb-1">
                    Klinik<span class="text-teal-600">Q</span></h1>
                <p class="text-slate-500 text-[0.8rem] font-bold uppercase tracking-wider">Sistem Antrian Digital</p>
            </div>
        </div>

        {{-- Glassmorphism Card --}}
        <div
            class="bg-white/80 backdrop-blur-2xl p-8 rounded-[2rem] border border-white shadow-[0_8px_40px_rgba(0,0,0,0.06)] relative overflow-hidden group/card">
            {{-- Decorative accent --}}
            <div
                class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-healing-mint-400 via-healing-teal-500 to-healing-teal-600 opacity-80">
            </div>

            <form wire:submit.prevent="login" class="space-y-6 mt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Alamat
                        Email</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" wire:model.defer="email"
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50/50 border border-slate-200/80 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/10 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium text-sm"
                            placeholder="nama@contoh.com" autocomplete="email">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1.5 animate-[fadeIn_0.2s]">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Kata
                        Sandi</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" wire:model.defer="password"
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50/50 border border-slate-200/80 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/10 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium text-sm tracking-widest"
                            placeholder="••••••••" autocomplete="current-password">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1.5 animate-[fadeIn_0.2s]">
                            <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center">
                            <input type="checkbox" wire:model.defer="remember"
                                class="peer appearance-none w-5 h-5 border-2 border-slate-300 rounded focus:ring-2 focus:ring-offset-1 focus:ring-healing-teal-500 checked:bg-healing-teal-600 checked:border-healing-teal-600 transition-all cursor-pointer">
                            <svg class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3.5 h-3.5 text-white pointer-events-none opacity-0 peer-checked:opacity-100 transition-opacity"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <span
                            class="text-sm font-semibold text-slate-500 group-hover:text-slate-800 transition-colors">Ingat
                            kredensial saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full relative overflow-hidden bg-slate-900 text-white py-4 rounded-xl font-bold text-sm shadow-[0_8px_20px_rgba(0,0,0,0.12)] hover:bg-slate-800 hover:shadow-[0_12px_24px_rgba(0,0,0,0.18)] active:scale-[0.98] transition-all group"
                    wire:loading.attr="disabled">
                    <span
                        class="absolute inset-0 w-full h-full bg-gradient-to-r from-healing-mint-500 to-healing-teal-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></span>
                    <span wire:loading.remove wire:target="login" class="relative z-10 block tracking-wide">Masuk ke
                        Sistem &rarr;</span>
                    <span wire:loading wire:target="login" class="relative z-10 flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Otentikasi...
                    </span>
                </button>
            </form>
        </div>

        <p class="text-center text-sm font-medium text-slate-500 mt-8">
            Belum tergabung?
            <a href="{{ route('register') }}"
                class="text-healing-teal-600 font-extrabold hover:text-healing-teal-800 transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-healing-teal-600 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:origin-left">Daftar
                sebagai Pasien baru</a>
        </p>

        {{-- Hint Demo Accounts (Elegant) --}}
        <div
            class="mt-8 p-5 bg-white/40 backdrop-blur-sm rounded-2xl border border-white/60 shadow-sm transition-all hover:bg-white/60 cursor-default group">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div>
                <p class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest leading-none">Akses Demo
                    Cepat</p>
            </div>
            <div class="grid grid-cols-1 gap-2 text-[11px] text-slate-500 font-mono">
                <div class="flex items-center justify-between py-1 border-b border-slate-200/50">
                    <span class="font-bold text-slate-600">Admin</span>
                    <span class="bg-white/60 px-2 py-0.5 rounded text-amber-600">admin@klinikq.com / admin123</span>
                </div>
                <div class="flex items-center justify-between py-1 border-b border-slate-200/50">
                    <span class="font-bold text-slate-600">Dokter</span>
                    <span class="bg-white/60 px-2 py-0.5 rounded text-healing-teal-600">raditya.dokter@klinikq.com /
                        password</span>
                </div>
                <div class="flex items-center justify-between py-1">
                    <span class="font-bold text-slate-600">Pasien</span>
                    <span class="bg-white/60 px-2 py-0.5 rounded text-slate-600">nadhira0@gmail.com / password</span>
                </div>
            </div>
        </div>

    </div>
</div>