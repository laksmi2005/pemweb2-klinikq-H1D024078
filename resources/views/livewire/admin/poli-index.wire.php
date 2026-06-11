<?php

use Livewire\Volt\Component;
use App\Models\Poli;

new class extends Component {
    public $nama_poli, $kode_poli, $deskripsi;
    public $isEditing = false;
    public $activeId = null;

    public function with()
    {
        return [
            'polis' => Poli::latest()->get()
        ];
    }

    public function save()
    {
        $this->validate([
            'nama_poli' => 'required',
            'kode_poli' => 'required|unique:polis,kode_poli,' . $this->activeId,
        ]);

        if ($this->isEditing) {
            Poli::find($this->activeId)->update([
                'nama_poli' => $this->nama_poli,
                'kode_poli' => $this->kode_poli,
                'deskripsi' => $this->deskripsi,
            ]);
            $this->dispatch('toast', message: 'Poli berhasil diperbarui!');
        } else {
            Poli::create([
                'nama_poli' => $this->nama_poli,
                'kode_poli' => $this->kode_poli,
                'deskripsi' => $this->deskripsi,
            ]);
            $this->dispatch('toast', message: 'Poli baru ditambahkan!');
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $poli = Poli::find($id);
        $this->activeId = $id;
        $this->nama_poli = $poli->nama_poli;
        $this->kode_poli = $poli->kode_poli;
        $this->deskripsi = $poli->deskripsi;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        Poli::destroy($id);
        $this->dispatch('toast', message: 'Poli berhasil dihapus!');
    }

    public function resetForm()
    {
        $this->reset(['nama_poli', 'kode_poli', 'deskripsi', 'isEditing', 'activeId']);
    }
}; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Form Section -->
    <div class="lg:col-span-1">
        <div class="card p-8 sticky top-28">
            <h2 class="text-xl font-bold text-slate-800 mb-6">{{ $isEditing ? 'Edit Poli' : 'Tambah Poli Baru' }}</h2>
            <form wire:submit="save" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Poli</label>
                    <input type="text" wire:model="nama_poli" class="input" placeholder="e.g. Poli Mata">
                    @error('nama_poli') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kode Poli</label>
                    <input type="text" wire:model="kode_poli" class="input" placeholder="e.g. MAT">
                    @error('kode_poli') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi</label>
                    <textarea wire:model="deskripsi" class="input h-28 resize-none"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    @if($isEditing)
                    <button type="button" wire:click="resetForm"
                        class="flex-1 bg-slate-100 py-3 rounded-xl font-bold text-slate-500">Batal</button>
                    @endif
                    <button type="submit" class="flex-[2] btn-primary">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Daftarkan Poli' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="lg:col-span-2">
        <div class="card p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-8">Daftar Poli Terdaftar</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="pb-4 font-bold text-slate-400 text-xs uppercase tracking-widest">Kode</th>
                            <th class="pb-4 font-bold text-slate-400 text-xs uppercase tracking-widest">Nama Poli</th>
                            <th class="pb-4 font-bold text-slate-400 text-xs uppercase tracking-widest text-right">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($polis as $poli)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-5">
                                <span class="px-3 py-1 bg-slate-100 text-slate-700 font-bold rounded-lg text-xs">{{
                                    $poli->kode_poli }}</span>
                            </td>
                            <td class="py-5 font-bold text-slate-800">{{ $poli->nama_poli }}</td>
                            <td class="py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="edit({{ $poli->id }})"
                                        class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button onclick="confirm('Hapus poli ini?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $poli->id }})"
                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>