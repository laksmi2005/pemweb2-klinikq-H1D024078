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

    public function resetForm()
    {
        $this->reset(['nama_dokter', 'email', 'poli_id', 'npa_idi', 'foto_profil', 'isEditing', 'activeId']);
    }
}; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-1">
        <div class="card p-8 sticky top-28">
            <h2 class="text-xl font-bold text-slate-800 mb-6">{{ $isEditing ? 'Edit Dokter' : 'Registrasi Dokter' }}
            </h2>
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Poli
                        Spesialis</label>
                    <select wire:model="poli_id" class="input">
                        <option value="">Pilih Poli</option>
                        @foreach($polis as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_poli }}</option>
                        @endforeach
                    </select>
                    @error('poli_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama
                        Lengkap</label>
                    <input type="text" wire:model="nama_dokter" class="input">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" wire:model="email" class="input">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">NPA IDI</label>
                    <input type="text" wire:model="npa_idi" class="input">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Foto Profil
                        (Opsional)</label>
                    <input type="file" wire:model="foto_profil"
                        class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-healing-teal-50 file:text-healing-teal-700 hover:file:bg-healing-teal-100">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="btn-primary flex-1">Simpan Data</button>
                    @if($isEditing)
                    <button type="button" wire:click="resetForm"
                        class="bg-slate-100 px-4 rounded-xl font-bold text-slate-500">X</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="card p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-8">Tim Dokter KlinikQ</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($dokters as $d)
                <div
                    class="p-6 border border-slate-50 bg-slate-50/50 rounded-2xl flex items-center gap-4 group hover:bg-white hover:shadow-soft transition-all">
                    <div class="w-14 h-14 bg-white rounded-xl shadow-sm overflow-hidden flex-shrink-0">
                        @if($d->foto_profil)
                        <img src="{{ Storage::url($d->foto_profil) }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-slate-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        @endif
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-bold text-slate-800">{{ $d->nama_dokter }}</h4>
                        <p class="text-xs text-healing-teal-600 font-bold uppercase tracking-widest">{{
                            $d->poli->nama_poli }}</p>
                    </div>
                    <button wire:click="edit({{ $d->id }})"
                        class="p-2 text-slate-300 hover:text-healing-teal-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>