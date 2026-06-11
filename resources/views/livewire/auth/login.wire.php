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
            'email' => __('Terdapat kesalahan pada email atau kata sandi Anda.'),
        ]);
    }
}; ?>

<div class="max-w-md mx-auto relative z-10 animate-[fadeIn_0.5s_ease-out]">
    <div
        class="absolute top-10 -right-20 w-64 h-64 bg-healing-teal-100/50 rounded-full blur-3xl opacity-50 pointer-events-none">
    </div>
    <div
        class="absolute bottom-10 -left-20 w-64 h-64 bg-healing-mint-100/50 rounded-full blur-3xl opacity-50 pointer-events-none">
    </div>

    <div class="text-center mb-10 relative z-10 hidden md:block">
        <h2 class="text-4xl font-extrabold text-slate-800 tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-slate-500 mt-3 font-medium">Akses dashboard KlinikQ Anda untuk mengelola antrian dan jadwal
            dengan mudah.</p>
    </div>

    <div
        class="bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative z-10">
        <div class="text-center mb-8 md:hidden">
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Selamat Datang</h2>
        </div>

        <form wire:submit.prevent="login" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                <input type="email" wire:model.defer="email"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium"
                    placeholder="contoh@klinikq.com" required>
                @error('email') <span class="text-red-500 text-xs font-bold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi</label>
                <input type="password" wire:model.defer="password"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium tracking-widest"
                    placeholder="••••••••" required>
                @error('password') <span class="text-red-500 text-xs font-bold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center group cursor-pointer">
                    <input type="checkbox" wire:model.defer="remember"
                        class="w-4 h-4 text-healing-teal-600 border-slate-300 rounded focus:ring-healing-teal-500 cursor-pointer">
                    <span
                        class="ml-2 text-sm font-medium text-slate-500 group-hover:text-slate-700 transition-colors">Ingat
                        saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full inline-flex items-center justify-center px-6 py-4 mt-2 text-sm font-bold text-white bg-slate-900 border border-transparent rounded-xl hover:bg-slate-800 transition-all shadow-[0_4px_20px_rgba(0,0,0,0.1)] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed group">
                <span wire:loading.remove>Masuk ke Sistem</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Memproses...
                </span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-sm font-medium text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}"
                class="text-healing-teal-600 font-extrabold hover:text-healing-teal-700 transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-healing-teal-600 after:scale-x-0 hover:after:scale-x-100 after:origin-left after:transition-transform">Daftar
                sekarang</a>
        </div>
    </div>
</div>