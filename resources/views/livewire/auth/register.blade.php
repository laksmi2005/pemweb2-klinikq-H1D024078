<?php

use Livewire\Volt\Component;
use App\Models\User;
use App\Models\Pasien;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'Pasien'; // Default to Pasien for public registration

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        if ($this->role === 'Pasien') {
            Pasien::create([
                'user_id' => $user->id,
                'nomor_rekam_medis' => 'RM-' . date('Ymd') . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'nama_pasien' => $user->name,
                'tanggal_lahir' => now()->subYears(20)->toDateString(), // Mock birth date
                'jenis_kelamin' => 'L',
            ]);
        }

        Auth::login($user);

        return redirect()->route('pasien.dashboard');
    }
}; ?>

<div class="max-w-md mx-auto relative z-10 animate-[fadeIn_0.5s_ease-out]">
    <div
        class="absolute -top-32 -left-32 w-64 h-64 bg-healing-teal-100/50 rounded-full blur-3xl opacity-50 pointer-events-none">
    </div>
    <div
        class="absolute -bottom-32 -right-32 w-64 h-64 bg-healing-mint-100/50 rounded-full blur-3xl opacity-50 pointer-events-none">
    </div>

    <div class="text-center mb-10 group cursor-default relative z-10">
        <div
            class="w-32 h-32 mx-auto mb-4 group-hover:scale-[1.05] transition-transform duration-500 relative flex items-center justify-center">
            <div
                class="absolute inset-0 bg-healing-teal-500/20 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            </div>
            <img src="{{ asset('images/logo.png') }}" alt="KlinikQ Logo"
                class="w-full h-full object-contain relative z-10 drop-shadow-[0_8px_20px_rgba(13,148,136,0.35)] scale-110">
        </div>
        <h2 class="text-5xl font-black text-slate-800 tracking-tighter leading-none mb-2">Klinik<span
                class="text-teal-600">Q</span></h2>
        <p class="text-slate-500 mt-2 font-bold uppercase tracking-widest text-[0.7rem]">Daftar Akun Baru</p>
    </div>

    <div
        class="bg-white/70 backdrop-blur-xl p-8 rounded-[2rem] border border-white/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative z-10">
        <form wire:submit="register" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" wire:model="name"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium"
                    placeholder="Masukkan nama sesuai KTP" required>
                @error('name') <span class="text-red-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                <input type="email" wire:model="email"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium"
                    placeholder="contoh@gmail.com" required>
                @error('email') <span class="text-red-500 text-xs font-bold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi</label>
                <input type="password" wire:model="password"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium tracking-widest"
                    placeholder="••••••••" required>
                @error('password') <span class="text-red-500 text-xs font-bold mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Konfirmasi Kata Sandi</label>
                <input type="password" wire:model="password_confirmation"
                    class="w-full px-5 py-3.5 bg-slate-50/50 border border-slate-200/60 rounded-xl focus:bg-white focus:ring-4 focus:ring-healing-teal-500/20 focus:border-healing-teal-500 transition-all outline-none text-slate-700 placeholder-slate-400 font-medium tracking-widest"
                    placeholder="••••••••" required>
            </div>

            <button type="submit"
                class="w-full inline-flex items-center justify-center px-6 py-4 mt-6 text-sm font-bold text-white bg-slate-900 border border-transparent rounded-xl hover:bg-slate-800 transition-all shadow-[0_4px_20px_rgba(0,0,0,0.1)] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed group">
                <span wire:loading.remove>Daftar Sekarang</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Membuat Akun...
                </span>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center text-sm font-medium text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}"
                class="text-healing-teal-600 font-extrabold hover:text-healing-teal-700 transition-colors relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-healing-teal-600 after:scale-x-0 hover:after:scale-x-100 after:origin-left after:transition-transform">Masuk
                di sini</a>
        </div>
    </div>
</div>