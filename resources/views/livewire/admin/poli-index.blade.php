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
            'polis' => Poli::withCount('kunjungans')->latest()->get(),
            'total' => Poli::count()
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

<div class="space-y-6 animate-page">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-healing-teal-600 mb-1">Manajemen Data</p>
            <h1 class="font-display text-2xl font-extrabold text-slate-900">Manajemen Poli</h1>
        </div>
        <span class="badge badge-slate text-xs">{{ $total }} poli terdaftar</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Form Section -->
        <div class="lg:col-span-4">
            <div class="card p-6 sticky top-24 border-t-4 border-healing-teal-500">
                <h2 class="font-display font-bold text-slate-800 mb-5 flex items-center gap-2">
                    @if($isEditing)
                        <span class="w-2 h-2 bg-amber-400 rounded-full"></span> Edit Data Poli
                    @else
                        <span class="w-2 h-2 bg-healing-teal-500 rounded-full"></span> Tambah Poli Baru
                    @endif
                </h2>

                <form wire:submit="save" class="space-y-5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Nama Poli <span
                                class="text-red-400">*</span></label>
                        <input type="text" wire:model="nama_poli" class="input" placeholder="e.g. Poli Mata">
                        @error('nama_poli') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Kode Poli <span
                                class="text-red-400">*</span></label>
                        <input type="text" wire:model="kode_poli" class="input" placeholder="e.g. MAT">
                        @error('kode_poli') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Deskripsi</label>
                        <textarea wire:model="deskripsi" class="input h-28 resize-none"></textarea>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="btn-primary flex-[2]">
                            {{ $isEditing ? 'Simpan Perubahan' : 'Daftarkan Poli' }}
                        </button>
                        @if($isEditing)
                            <button type="button" wire:click="resetForm" class="btn-secondary px-3">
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

        <!-- Table Section -->
        <div class="lg:col-span-8">
            <div class="card overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/30">
                    <h2 class="text-base font-bold text-slate-800">Daftar Poli Aktif</h2>
                    <p class="text-xs text-slate-500 mt-1">Mengelola {{ $total }} layanan poli medis klinik Anda.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/50">
                                <th
                                    class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                    Poli</th>
                                <th
                                    class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">
                                    Kode</th>
                                <th
                                    class="px-4 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                    Kunjungan Riwayat</th>
                                <th
                                    class="px-6 py-3.5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($polis as $poli)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-full bg-healing-teal-50 text-healing-teal-600 flex items-center justify-center text-sm font-bold shrink-0">
                                                {{ strtoupper(substr($poli->nama_poli, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-800">{{ $poli->nama_poli }}</p>
                                                <p class="text-xs text-slate-400 truncate max-w-[150px]">
                                                    {{ $poli->deskripsi ?? 'Tanpa deskripsi' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 hidden md:table-cell">
                                        <span class="badge badge-slate font-mono text-[11px]">{{ $poli->kode_poli }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="font-bold text-slate-700">{{ $poli->kunjungans_count }} <span
                                                class="font-normal text-xs text-slate-500">pasien</span></p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-1.5">
                                            <button wire:click="edit({{ $poli->id }})"
                                                class="p-2 rounded-lg text-slate-400 hover:text-healing-teal-600 hover:bg-healing-teal-50 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button onclick="confirm('Hapus poli ini?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $poli->id }})"
                                                class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center text-slate-400 text-sm">Belum ada data
                                        poli.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>