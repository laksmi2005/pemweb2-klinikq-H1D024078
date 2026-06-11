<?php
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    }
}; ?>
<button wire:click="logout" class="text-sm font-bold text-red-500 hover:text-red-700 transition-colors">
    Keluar
</button>