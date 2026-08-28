<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" class="font-black uppercase tracking-tighter">Teknisi</flux:heading>
        <flux:button wire:click="$set('showModal', true)" icon="plus" variant="primary">Tambah Teknisi</flux:button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <flux:input wire:model.live="search" placeholder="Cari teknisi..." icon="magnifying-glass" />

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Nama</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Telepon</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Spesialisasi</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($technicians as $technician)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $technician->name }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $technician->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $technician->specialization ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $technician->is_active ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' }}">
                            {{ $technician->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <flux:button wire:click="edit({{ $technician->id }})" size="xs" variant="ghost">Edit</flux:button>
                        <flux:button wire:click="delete({{ $technician->id }})" size="xs" variant="ghost" class="text-red-500" wire:confirm="Yakin hapus teknisi ini?">Hapus</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-12 text-center text-zinc-400">Belum ada data teknisi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $technicians->links() }}

    <flux:modal wire:model.live="showModal">
        <form wire:submit="save" class="space-y-4">
            <flux:heading size="lg">{{ $technicianId ? 'Edit' : 'Tambah' }} Teknisi</flux:heading>
            <flux:input wire:model="name" label="Nama Lengkap" required />
            <flux:input wire:model="phone" label="Telepon" />
            <flux:input wire:model="specialization" label="Spesialisasi" />
            <flux:input wire:model="commissionRate" label="Komisi (%)" type="number" min="0" max="100" step="0.1" />
            <flux:select wire:model="isActive" label="Status">
                <flux:select.option value="1">Aktif</flux:select.option>
                <flux:select.option value="0">Nonaktif</flux:select.option>
            </flux:select>
            <div class="flex justify-end gap-2">
                <flux:button wire:click="resetForm" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
