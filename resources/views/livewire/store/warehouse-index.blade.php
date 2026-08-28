<div class="space-y-8 animate-in fade-in duration-500">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 bg-white dark:bg-zinc-900 p-8 rounded-[2.5rem] border shadow-sm">
        <div>
            <flux:heading size="xl" class="font-black uppercase tracking-tighter">Daftar Gudang Bengkel</flux:heading>
            <flux:subheading>Kelola gudang onderdil bengkel per lokasi – stok tercatat per gudang (PRD).</flux:subheading>
        </div>
        <flux:button wire:click="create" variant="primary" icon="plus" class="font-bold bg-zinc-900 dark:bg-white dark:text-zinc-900">Tambah Gudang</flux:button>
    </div>
    <div class="flex justify-between items-center gap-4">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari kode/nama gudang..." icon="magnifying-glass" class="w-full md:w-96 bg-white dark:bg-zinc-900 rounded-2xl"/>
        <span class="text-[10px] font-black uppercase text-zinc-400">Total: {{ $warehouses->total() }}</span>
    </div>
    <div class="bg-white dark:bg-zinc-900 rounded-[2rem] border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800/50 text-[10px] uppercase font-black tracking-widest border-b">
                    <tr><th class="px-6 py-5">Kode</th><th class="px-6 py-5">Nama Gudang</th><th class="px-6 py-5">Alamat</th><th class="px-6 py-5 text-center">Status</th><th class="px-6 py-5 text-center">Aksi</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($warehouses as $w)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-6 py-5 font-mono font-bold">{{ $w->code }} @if($w->is_default)<span class="ml-2 px-2 py-0.5 bg-blue-600 text-white rounded text-[8px]">DEFAULT</span>@endif</td>
                            <td class="px-6 py-5 font-black uppercase">{{ $w->name }}</td>
                            <td class="px-6 py-5 text-xs max-w-xs truncate">{{ $w->address ?? '-' }}</td>
                            <td class="px-6 py-5 text-center">@if($w->is_active)<span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-[9px] font-black uppercase">Aktif</span>@else<span class="px-3 py-1 bg-zinc-100 text-zinc-400 rounded-full text-[9px]">Non-Aktif</span>@endif</td>
                            <td class="px-6 py-5 text-center">
                                <flux:button wire:click="edit({{ $w->id }})" size="xs" icon="pencil-square" variant="ghost"/>
                                <flux:button wire:click="delete({{ $w->id }})" wire:confirm="Hapus gudang?" size="xs" icon="trash" variant="ghost" class="text-red-500"/>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-24 text-center opacity-20">Belum ada gudang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $warehouses->links() }}</div>
    <flux:modal name="warehouse-modal" class="max-w-lg">
        <div class="space-y-6 p-4">
            <flux:heading size="xl" class="font-black uppercase">{{ $isEditMode ? 'Edit Gudang' : 'Gudang Baru' }}</flux:heading>
            <form wire:submit.prevent="save" class="space-y-4">
                <flux:input wire:model="name" label="Nama Gudang" placeholder="Gudang Utama" class="font-bold"/>
                <flux:textarea wire:model="address" label="Alamat" rows="2"/>
                <flux:input wire:model="phone" label="Telepon" placeholder="08..."/>
                <div class="flex gap-4">
                    <flux:checkbox wire:model="is_active" label="Aktif"/>
                    <flux:checkbox wire:model="is_default" label="Jadikan Default"/>
                </div>
                <div class="flex gap-3 pt-4 border-t">
                    <flux:modal.close>
                        <flux:button variant="ghost" class="flex-1 w-full">Batal</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary" class="flex-[2] bg-zinc-900 dark:bg-white dark:text-zinc-900">{{ $isEditMode ? 'Simpan' : 'Buat' }}</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
