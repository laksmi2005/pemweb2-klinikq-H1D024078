<?php

use Livewire\Volt\Component;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public $nama_dokter, $email, $poli_id, $npa_idi, $foto_profil;
    public $isEditing = false;
    public $activeId = null;

    public function with()
    {
        return [
            'dokters' => Dokter::with('poli')->latest()->get(),
            'polis' => Poli::all(),
            'total' => Dokter::count()
        ];
    }

    public function save()
    {
        $this->validate([
            'nama_dokter' => 'required',
            'email' => 'required|email|unique:users,email,' . ($this->activeId ? Dokter::find($this->activeId)->user_id : ''),
            'poli_id' => 'required',
            'npa_idi' => 'required|unique:dokters,npa_idi,' . $this->activeId,
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        if ($this->isEditing) {
            $dokter = Dokter::find($this->activeId);
            $dokter->user->update([
                'name' => $this->nama_dokter,
                'email' => $this->email,
            ]);

            $updateData = [
                'nama_dokter' => $this->nama_dokter,
                'poli_id' => $this->poli_id,
                'npa_idi' => $this->npa_idi,
            ];

            if ($this->foto_profil) {
                $updateData['foto_profil'] = $this->foto_profil->store('dokters', 'public');
            }

            $dokter->update($updateData);
            $this->dispatch('toast', message: 'Data dokter diperbarui!');
        } else {
            $user = User::create([
                'name' => $this->nama_dokter,
                'email' => $this->email,
                'password' => Hash::make('password'), // default password
                'role' => 'Dokter',
            ]);

            $path = $this->foto_profil ? $this->foto_profil->store('dokters', 'public') : null;

            Dokter::create([
                'user_id' => $user->id,
                'poli_id' => $this->poli_id,
                'nama_dokter' => $this->nama_dokter,
                'npa_idi' => $this->npa_idi,
                'foto_profil' => $path,
            ]);
            $this->dispatch('toast', message: 'Dokter berhasil didaftarkan!');
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $dokter = Dokter::find($id);
        $this->activeId = $id;
        $this->nama_dokter = $dokter->nama_dokter;
        $this->email = $dokter->user->email;
        $this->poli_id = $dokter->poli_id;
        $this->npa_idi = $dokter->npa_idi;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        $dokter = Dokter::find($id);
        if ($dokter->user) {
            $dokter->user->delete();
        }
        $dokter->delete();
        $this->dispatch('toast', message: 'Dokter berhasil dihapus!');
    }

    public function resetForm()
    {
        $this->reset(['nama_dokter', 'email', 'poli_id', 'npa_idi', 'foto_profil', 'isEditing', 'activeId']);
        $this->resetValidation();
    }
}; ?>

<div class="space-y-6 animate-page">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-healing-teal-600 mb-1">Manajemen Data</p>
            <h1 class="font-display text-2xl font-extrabold text-slate-900">Staff Dokter</h1>
        </div>
        <span class="badge badge-slate text-xs">{{ $total }} dokter terdaftar</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Form Section -->
        <div class="lg:col-span-4">
            <div class="card p-6 sticky top-24 border-t-4 border-healing-teal-500">
                <h2 class="font-display font-bold text-slate-800 mb-5 flex items-center gap-2">
                    @if($isEditing)
                        <span class="w-2 h-2 bg-amber-400 rounded-full"></span> Edit Profil Dokter
                    @else
                        <span class="w-2 h-2 bg-healing-teal-500 rounded-full"></span> Registrasi Dokter
                    @endif
                </h2>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Poli
                            Spesialis</label>
                        <select wire:model="poli_id" class="input">
                            <option value="">Pilih Layanan Poli</option>
                            @foreach($polis as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_poli }}</option>
                            @endforeach
                        </select>
                        @error('poli_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nama
                            Lengkap</label>
                        <input type="text" wire:model="nama_dokter" class="input" placeholder="e.g. dr. Andi Kusuma">
                        @error('nama_dokter') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Email
                            Akses</label>
                        <input type="email" wire:model="email" class="input" placeholder="dokter@klinikq.test">
                        @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">NPA
                            IDI</label>
                        <input type="text" wire:model="npa_idi" class="input" placeholder="Nomor Pokok Anggota">
                        @error('npa_idi') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Foto
                            Profil (Opsional)</label>
                        <input type="file" wire:model="foto_profil"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-healing-teal-50 file:text-healing-teal-700 hover:file:bg-healing-teal-100 transition-colors">
                        @error('foto_profil') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-2 pt-4">
                        <button type="submit" class="btn-primary flex-[2]">
                            <span wire:loading.remove wire:target="save">
                                {{ $isEditing ? 'Simpan Perubahan' : 'Daftarkan Dokter' }}
                            </span>
                            <span wire:loading wire:target="save" class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                        @if($isEditing)
                            <button type="button" wire:click="resetForm" class="btn-secondary px-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Directory Section -->
        <div class="lg:col-span-8">
            <div class="card overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/30">
                    <h2 class="text-base font-bold text-slate-800">Direktori Dokter Aktif</h2>
                    <p class="text-xs text-slate-500 mt-1">Mengelola {{ $total }} tenaga medis profesional di klinik
                        Anda.</p>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @forelse($dokters as $d)
                            <div
                                class="p-5 border border-slate-100/60 shadow-sm bg-white rounded-2xl flex items-center gap-4 group hover:border-healing-teal-200 hover:shadow-md transition-all relative">
                                <div
                                    class="w-14 h-14 bg-slate-50 rounded-full shadow-inner overflow-hidden flex-shrink-0 border-2 border-white ring-2 ring-slate-100 group-hover:ring-healing-teal-100 transition-all">
                                    @if($d->foto_profil)
                                        <img src="{{ Storage::url($d->foto_profil) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow min-w-0">
                                    <h4 class="font-bold text-slate-800 truncate">{{ $d->nama_dokter }}</h4>
                                    <p
                                        class="text-[0.65rem] text-healing-teal-600 font-extrabold uppercase tracking-widest mt-0.5">
                                        {{ $d->poli->nama_poli }}</p>
                                    <p class="text-xs text-slate-400 mt-1 font-mono">IDI: {{ $d->npa_idi }}</p>
                                </div>

                                <div
                                    class="absolute top-4 right-4 flex opacity-0 group-hover:opacity-100 transition-opacity gap-1">
                                    <button wire:click="edit({{ $d->id }})"
                                        class="p-1.5 text-slate-400 hover:text-healing-teal-600 hover:bg-healing-teal-50 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        onclick="confirm('Hapus dokter ini dan seluruh jadwalnya?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $d->id }})"
                                        class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-12 text-center text-slate-400 text-sm">
                                <svg class="mx-auto h-12 w-12 text-slate-200 mb-3" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Belum ada tim dokter yang terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>