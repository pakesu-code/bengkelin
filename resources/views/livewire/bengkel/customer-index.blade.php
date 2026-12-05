<div class="space-y-6 animate-in fade-in duration-500">
    <div class="flex items-center justify-between">
        <flux:heading size="xl" class="font-black uppercase tracking-tighter">Pelanggan</flux:heading>
        <flux:button wire:click="$set('showModal', true)" icon="plus" variant="primary">Tambah Pelanggan</flux:button>
    </div>

    @if (session('success'))
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 rounded-2xl">
            <p class="text-sm font-bold text-green-600">{{ session('success') }}</p>
        </div>
    @endif

    <flux:input wire:model.live="search" placeholder="Cari pelanggan..." icon="magnifying-glass" />

    <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-zinc-200 dark:border-zinc-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-100 dark:border-zinc-800">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Nama</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Telepon</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Email</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest">Type</th>
                    <th class="px-6 py-4 text-[10px] font-black uppercase text-zinc-400 tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($customers as $customer)
                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4 font-bold">{{ $customer->name }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $customer->phone ?? '-' }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $customer->email ?? '-' }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $customer->customer_type ?? '-' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <flux:button wire:click="edit({{ $customer->id }})" size="xs" variant="ghost">Edit</flux:button>
                        <flux:button wire:click="delete({{ $customer->id }})" size="xs" variant="ghost" class="text-red-500" wire:confirm="Yakin hapus?">Hapus</flux:button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-12 text-center text-zinc-400">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $customers->links() }}

    <flux:modal wire:model.live="showModal">
        <form wire:submit="save" class="space-y-4">
            <flux:heading size="lg">{{ $customerId ? 'Edit' : 'Tambah' }} Pelanggan</flux:heading>
            <flux:input wire:model="name" label="Nama Lengkap" required />
            <flux:input wire:model="phone" label="Telepon" />
            <flux:input wire:model="email" label="Email" type="email" />
            <flux:select wire:model="customerType" label="Tipe Pelanggan">
            <flux:select.option value="retail" :selected="$customerType === 'retail'">Retail (Umum)</flux:select.option>
            <flux:select.option value="reseller" :selected="$customerType === 'reseller'">Reseller (Grosir)</flux:select.option>
            </flux:select>
            <flux:textarea wire:model="address" label="Alamat" />
            <div class="flex justify-end gap-2">
                <flux:button wire:click="resetForm" variant="ghost">Batal</flux:button>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
