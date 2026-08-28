<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" class="font-black uppercase tracking-tighter">Kendaraan</flux:heading>
        <flux:button wire:click="$set('showModal', true)" icon="plus" variant="primary">Tambah Kendaraan</flux:button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <flux:input wire:model.live="search" placeholder="Cari plat nomor, merek, atau pemilik..." icon="magnifying-glass" />

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Plat Nomor</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Pemilik</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Merek</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tipe</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Tahun</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Warna</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($vehicles as $vehicle)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $vehicle->plate_number }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->customer->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->brand }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->type }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->year }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $vehicle->color ?? '-' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <flux:button wire:click="edit({{ $vehicle->id }})" size="xs" variant="ghost">Edit</flux:button>
                        <flux:button wire:click="delete({{ $vehicle->id }})" size="xs" variant="ghost" class="text-red-500" wire:confirm="Yakin hapus kendaraan ini?">Hapus</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="p-12 text-center text-zinc-400">Belum ada data kendaraan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $vehicles->links() }}

    <flux:modal wire:model.live="showModal">
        <form wire:submit="save" class="space-y-4">
            <flux:heading size="lg">{{ $vehicleId ? 'Edit' : 'Tambah' }} Kendaraan</flux:heading>
            <flux:select wire:model="customer_id" label="Pemilik" required>
                <flux:select.option value="">Pilih Pelanggan</flux:select.option>
                @foreach($customers as $customer)
                    <flux:select.option value="{{ $customer->id }}">{{ $customer->name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input wire:model="plate_number" label="Plat Nomor" required />
            <flux:input wire:model="brand" label="Merek" required />
            <flux:input wire:model="type" label="Tipe" />
            <flux:input wire:model="year" label="Tahun" type="number" />
            <flux:input wire:model="color" label="Warna" />
            <flux:textarea wire:model="notes" label="Catatan" />
            <div class="flex justify-end gap-2">
                <flux:button wire:click="resetForm" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
