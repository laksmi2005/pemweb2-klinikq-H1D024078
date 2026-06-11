<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Pasien;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'Pasien';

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
                'tanggal_lahir' => now()->subYears(20)->toDateString(),
                'jenis_kelamin' => 'L',
            ]);
        }

        Auth::login($user);

        return redirect()->route('pasien.dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('layouts.auth.simple');
    }
}
