<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

new class extends Component {
    use WithPagination;

    public $nama_pasien, $email, $nomor_rekam_medis, $tanggal_lahir, $jenis_kelamin;
    public $isEditing = false;
    public $activeId   = null;
    public $search     = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function with()
    {
        $query = Pasien::with('user')
            ->when($this->search, fn($q) =>
                $q->where('nama_pasien', 'like', '%'.$this->search.'%')
                  ->orWhere('nomor_rekam_medis', 'like', '%'.$this->search.'%')
            )
            ->latest();

        return [
            'pasiens' => $query->paginate(10),
            'total'   => Pasien::count(),
        ];
    }

    public function save()
    {
        $this->validate([
            'nama_pasien'       => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,'.($this->activeId ? Pasien::find($this->activeId)->user_id : ''),
            'nomor_rekam_medis' => 'required|unique:pasiens,nomor_rekam_medis,'.$this->activeId,
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|in:L,P',
        ]);

        if ($this->isEditing) {
            $pasien = Pasien::find($this->activeId);
            $pasien->user->update(['name' => $this->nama_pasien, 'email' => $this->email]);
            $pasien->update([
                'nama_pasien'       => $this->nama_pasien,
                'nomor_rekam_medis' => $this->nomor_rekam_medis,
                'tanggal_lahir'     => $this->tanggal_lahir,
                'jenis_kelamin'     => $this->jenis_kelamin,
            ]);
            $this->dispatch('toast', message: 'Data pasien berhasil diperbarui!');
        } else {
            $user = User::create([
                'name'     => $this->nama_pasien,
                'email'    => $this->email,
                'password' => Hash::make('password'),
                'role'     => 'Pasien',
            ]);
            Pasien::create([
                'user_id'           => $user->id,
                'nama_pasien'       => $this->nama_pasien,
                'nomor_rekam_medis' => $this->nomor_rekam_medis,
                'tanggal_lahir'     => $this->tanggal_lahir,
                'jenis_kelamin'     => $this->jenis_kelamin,
            ]);
            $this->dispatch('toast', message: 'Pasien baru berhasil didaftarkan!');
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $pasien = Pasien::find($id);
        $this->activeId         = $id;
        $this->nama_pasien      = $pasien->nama_pasien;
        $this->email            = $pasien->user->email;
        $this->nomor_rekam_medis = $pasien->nomor_rekam_medis;
        $this->tanggal_lahir    = $pasien->tanggal_lahir;
        $this->jenis_kelamin    = $pasien->jenis_kelamin;
        $this->isEditing        = true;
    }

    public function delete($id)
    {
        $pasien = Pasien::find($id);
        $user   = $pasien->user;
        $pasien->delete();
        $user->delete();
        $this->dispatch('toast', message: 'Data pasien dan akun dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['nama_pasien','email','nomor_rekam_medis','tanggal_lahir','jenis_kelamin','isEditing','activeId']);
        $this->resetValidation();
    }
}; ?>

<div class="space-y-6 animate-page">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Manajemen Data</p>
            <h1 class="font-display text-2xl font-extrabold text-slate-900">Data Pasien</h1>
        </div>
        <span class="badge badge-slate text-xs">{{ $total }} pasien terdaftar</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- ===== FORM PANEL ===== --}}
        <div class="lg:col-span-4">
            <div class="card p-6 sticky top-24 border-t-4 border-teal-500">
                <h2 class="font-display font-bold text-slate-800 mb-5 flex items-center gap-2">
                    @if($isEditing)
                        <span class="w-2 h-2 bg-amber-400 rounded-full"></span> Edit Pasien
                    @else
                        <span class="w-2 h-2 bg-teal-500 rounded-full"></span> Registrasi Pasien Baru
                    @endif
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" wire:model.live="nama_pasien" class="input" placeholder="Nama pasien">
                        @error('nama_pasien') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <input type="email" wire:model.live="email" class="input" placeholder="email@contoh.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">No. Rekam Medis <span class="text-red-400">*</span></label>
                        <input type="text" wire:model.live="nomor_rekam_medis" class="input" placeholder="RM-XXXXXXXX">
                        @error('nomor_rekam_medis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1.5">Tgl Lahir <span class="text-red-400">*</span></label>
                            <input type="date" wire:model.live="tanggal_lahir" class="input text-sm">
                            @error('tanggal_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1.5">Jenis Kelamin <span class="text-red-400">*</span></label>
                            <select wire:model.live="jenis_kelamin" class="input text-sm">
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="btn-primary flex-1">
                            <span wire:loading.remove wire:target="save">
                                {{ $isEditing ? 'Simpan Perubahan' : 'Daftarkan Pasien' }}
                            </span>
                            <span wire:loading wire:target="save" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Menyimpan...
                            </span>
                        </button>
                        @if($isEditing)
                            <button type="button" wire:click="resetForm" class="btn-secondary px-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- ===== TABLE PANEL ===== --}}
        <div class="lg:col-span-8">
            <div class="card overflow-hidden">

                {{-- Search bar --}}
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
                        </svg>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="input pl-10 text-sm h-10"
                            placeholder="Cari nama atau no. rekam medis...">
                    </div>
                    @if($search)
                        <button wire:click="$set('search', '')" class="text-xs text-slate-400 hover:text-slate-600 whitespace-nowrap">Hapus filter</button>
                    @endif
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/50">
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Pasien</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">No. RM</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Email</th>
                                <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($pasiens as $p)
                            <tr class="hover:bg-slate-50/70 transition-colors" wire:key="pasien-{{ $p->id }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shrink-0
                                            {{ $p->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-600' : 'bg-pink-50 text-pink-600' }}">
                                            {{ strtoupper(substr($p->nama_pasien, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $p->nama_pasien }}</p>
                                            <p class="text-xs text-slate-400">
                                                {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &middot; {{ \Carbon\Carbon::parse($p->tanggal_lahir)->age }} thn
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="badge badge-slate font-mono text-[11px]">{{ $p->nomor_rekam_medis }}</span>
                                </td>
                                <td class="px-4 py-4 text-slate-500 hidden md:table-cell text-xs">{{ $p->user->email }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-1.5">
                                        <button wire:click="edit({{ $p->id }})"
                                            class="p-2 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition-all"
                                            title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button
                                            onclick="confirm('Hapus pasien {{ $p->nama_pasien }}? Akun login akan ikut dihapus.') || event.stopImmediatePropagation()"
                                            wire:click="delete({{ $p->id }})"
                                            class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all"
                                            title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <p class="text-slate-400 font-medium text-sm">
                                        @if($search) Tidak ada pasien yang cocok dengan "{{ $search }}"
                                        @else Belum ada pasien terdaftar @endif
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($pasiens->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $pasiens->links() }}
                </div>
                @endif

            </div>
        </div>

    </div>
</div>
