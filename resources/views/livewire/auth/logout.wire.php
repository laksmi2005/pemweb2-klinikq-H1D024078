<?php

use Livewire\Volt\Component;

new class extends Component {
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    }
}; ?>

<div>
    <button wire:click="logout" class="text-sm font-medium text-red-500 hover:text-red-600 transition-colors">
        Keluar
    </button>
</div>